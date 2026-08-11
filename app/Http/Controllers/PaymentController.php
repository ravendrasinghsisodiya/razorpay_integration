<?php

namespace App\Http\Controllers;

use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\Models\Refund;
use Razorpay\Api\Api;
use Exception;
use App\Models\Payment;
use App\Exports\RefundsExport;


class PaymentController extends Controller
{
    private $api;

    public function __construct()
    {
        $this->api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
    }

    // Display the payment form
    public function index()
    {
        return view('payment');
    }

    // Handle payment request
    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        try {
            $order = $this->api->order->create([
                'receipt' => uniqid(),
                'amount' => $validated['amount'] * 100, // Amount in paise
                'currency' => 'INR',
            ]);

            // Save the order in the database
            Payment::create([
                'razorpay_order_id' => $order['id'],
                'amount' => $validated['amount'],
            ]);

            return response()->json([
                'order_id' => $order['id'],
                'razorpay_key' => env('RAZORPAY_KEY'),
                'amount' => $order['amount'],
                'name' => 'Your Company Name',
                'description' => 'Payment Description',
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // Handle payment success
    public function paymentSuccess(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        try {
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ];

            $this->api->utility->verifyPaymentSignature($attributes);

            // Update payment status in the database
            $payment = Payment::where('razorpay_order_id', $request->razorpay_order_id)->first();
            if ($payment) {
                $payment->update([
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature' => $request->razorpay_signature,
                    'status' => 'success',
                ]);
            }

            return response()->json(['message' => 'Payment successful!'], 200);
        } catch (Exception $e) {
            // Update status to failed in case of an error
            $payment = Payment::where('razorpay_order_id', $request->razorpay_order_id)->first();
            if ($payment) {
                $payment->update([
                    'status' => 'failed',
                ]);
            }

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    // show all payments
    public function showPayments()
    {
        $payments = Payment::all();
        return view('payments.index', compact('payments'));
    }


    // webhooks
    public function handleWebhook(Request $request)
    {
        $payload = $request->all();
        $webhookSecret = env('RAZORPAY_WEBHOOK_SECRET');

        $generatedSignature = hash_hmac('sha256', json_encode($payload), $webhookSecret);

        if ($generatedSignature === $request->header('X-Razorpay-Signature')) {
            if ($payload['event'] === 'payment.captured') {
                $payment = Payment::where('razorpay_order_id', $payload['payload']['payment']['entity']['order_id'])->first();
                if ($payment) {
                    $payment->update([
                        'razorpay_payment_id' => $payload['payload']['payment']['entity']['id'],
                        'status' => 'success',
                    ]);
                }
            }
            return response()->json(['message' => 'Webhook handled'], 200);
        } else {
            return response()->json(['error' => 'Invalid signature'], 400);
        }
    }

    // filter function
    public function filter(Request $request)
    {
        // Start the query
        $query = Payment::query();

        // Add filters based on the request parameters
        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->date_from && $request->date_to) {
            $query->whereBetween('created_at', [$request->date_from, $request->date_to]);
        }

        if ($request->refund_reason) {
            $query->where('refund_reason', 'like', '%' . $request->refund_reason . '%');
        }

        if ($request->refund_min && $request->refund_max) {
            $query->whereBetween('refund_amount', [$request->refund_min, $request->refund_max]);
        }

        // Use paginate to get the results with pagination
        $payments = $query->paginate(10);

        // Return the view with paginated data
        return view('payments.index', compact('payments'));
    }

    // Refund function
    public function createRefund(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|string|in:Pending,Completed',
        ]);

        // Create a new refund record in the database
        $refund = Refund::create([
            'customer_name' => $request->input('customer_name'),
            'amount' => $request->input('amount'),
            'status' => $request->input('status'),
        ]);

        // Return a response, such as a success message or the created refund
        return response()->json([
            'message' => 'Refund created successfully!',
            'refund' => $refund
        ], 201);
    }
    // export function
    public function export(Request $request)
    {
        return Excel::download(new RefundsExport($request->all()), 'refunds.xlsx');
    }
}

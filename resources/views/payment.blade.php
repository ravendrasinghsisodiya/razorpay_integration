<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-center">Payment Page</h1>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form id="paymentForm">
                    <div class="form-group mb-3">
                        <label for="amount">Enter Amount</label>
                        <input type="number" id="amount" name="amount" class="form-control" placeholder="Enter amount" required>
                    </div>
                    <button type="button" id="payButton" class="btn btn-primary w-100">Pay Now</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#payButton').click(function() {
                const amount = $('#amount').val();
                if (!amount || amount <= 0) {
                    alert('Please enter a valid amount');
                    return;
                }

                $.post("{{ route('payment.order') }}", {
                    _token: "{{ csrf_token() }}",
                    amount: amount
                }, function(data) {
                    const options = {
                        key: data.razorpay_key,
                        amount: data.amount,
                        currency: "INR",
                        name: data.name,
                        description: data.description,
                        order_id: data.order_id,
                        handler: function(response) {
                            $.post("{{ route('payment.success') }}", {
                                _token: "{{ csrf_token() }}",
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_signature: response.razorpay_signature
                            }, function(successData) {
                                alert('Payment successful!');
                                console.log(successData);
                            }).fail(function(error) {
                                alert('Payment verification failed.');
                                console.log(error.responseJSON.error);
                            });
                        },
                        theme: {
                            color: "#3399cc",
                        }
                    };
                    const rzp = new Razorpay(options);
                    rzp.open();
                }).fail(function(error) {
                    alert('Order creation failed.');
                    console.log(error.responseJSON.error);
                });
            });
        });
    </script>
</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Payments</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container">
        <form method="GET" action="{{ route('payments.filter') }}" class="mb-3">
            <div class="row">
                <div class="col-md-2">
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="success">Success</option>
                        <option value="failed">Failed</option>
                        <option value="refunded">Refunded</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_from" class="form-control" placeholder="From Date">
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_to" class="form-control" placeholder="To Date">
                </div>
                <div class="col-md-2">
                    <input type="text" name="refund_reason" class="form-control" placeholder="Refund Reason">
                </div>
                <div class="col-md-2">
                    <input type="number" name="refund_min" class="form-control" placeholder="Min Refund Amount">
                </div>
                <div class="col-md-2">
                    <input type="number" name="refund_max" class="form-control" placeholder="Max Refund Amount">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('payments.export', ['type' => 'refunds']) }}" class="btn btn-success">Export
                        Refunds</a>
                </div>
            </div>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Refund Amount</th>
                    <th>Refund Reason</th>
                    <th>Refunded At</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($payments as $payment)
                    <tr>
                        <td>{{ $payment->id }}</td>
                        <td>{{ $payment->amount }}</td>
                        <td>{{ $payment->status }}</td>
                        <td>{{ $payment->refund_amount }}</td>
                        <td>{{ $payment->refund_reason }}</td>
                        <td>{{ $payment->refunded_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $payments->links() }}
    </div>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        $('.refund-btn').click(function () {
            const paymentId = $(this).data('payment-id');
            if (!confirm('Are you sure you want to refund this payment?')) return;

            $.post("{{ route('payment.refund') }}", {
                _token: "{{ csrf_token() }}",
                payment_id: paymentId,
            }).done(function (data) {
                alert(data.message);
                location.reload();
            }).fail(function (xhr) {
                alert('Refund failed: ' + (xhr.responseJSON?.error ?? 'Unknown error'));
            });
        });
    </script>
</body>

</html>
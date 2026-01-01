<!doctype html>
<html>
    <head>
    <meta charset="utf-8">
    <title>Daily Sales Report</title>
    </head>
    <body>
        <h2>Daily Sales Report ({{ $date }})</h2>

        @if(empty($rows))
            <p>No sales today.</p>
        @else
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $r)
                    <tr>
                        <td>{{ $r['name'] }}</td>
                        <td>{{ $r['qty'] }}</td>
                        <td>${{ number_format($r['unit_price'], 2) }}</td>
                        <td>${{ number_format($r['total'], 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <p><strong>Grand Total:</strong> ${{ number_format($grandTotal, 2) }}</p>
        @endif
    </body>
</html>

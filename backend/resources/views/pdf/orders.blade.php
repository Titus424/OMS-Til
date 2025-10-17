<html>
<head>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px; font-size: 12px; }
        th { background: #f3f4f6; }
    </style>
    <meta charset="utf-8" />
    <title>Orders</title>
    </head>
<body>
    <h3>Orders</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Shopify ID</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $o)
                <tr>
                    <td>{{ $o->id }}</td>
                    <td>{{ $o->shopify_order_id }}</td>
                    <td>{{ $o->customer_name }}</td>
                    <td>{{ $o->status }}</td>
                    <td>{{ number_format((float)$o->total_price, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

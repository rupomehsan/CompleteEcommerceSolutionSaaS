<!DOCTYPE html>
<html>

<head>
    <title>New Order Received</title>
</head>

<body style="font-family: sans-serif; color: #222;">
    <h2>New Order Received — {{ $order->order_number }}</h2>

    <p>
        <strong>Customer:</strong> {{ $order->customer_name }}<br>
        <strong>Phone:</strong> {{ $order->customer_phone }}<br>
        @if ($order->customer_email)
            <strong>Email:</strong> {{ $order->customer_email }}<br>
        @endif
        <strong>Delivery Address:</strong> {{ $order->delivery_address }}<br>
        @if ($order->special_notes)
            <strong>Notes:</strong> {{ $order->special_notes }}<br>
        @endif
    </p>

    <table cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">
        <thead>
            <tr style="background: #f5f5f5;">
                <th align="left" style="border: 1px solid #ddd;">Item</th>
                <th align="center" style="border: 1px solid #ddd;">Qty</th>
                <th align="right" style="border: 1px solid #ddd;">Unit Price</th>
                <th align="right" style="border: 1px solid #ddd;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->order_items as $item)
                <tr>
                    <td style="border: 1px solid #ddd;">{{ $item->product_name }}</td>
                    <td align="center" style="border: 1px solid #ddd;">{{ $item->quantity }}</td>
                    <td align="right" style="border: 1px solid #ddd;">৳{{ $item->unit_price }}</td>
                    <td align="right" style="border: 1px solid #ddd;">৳{{ $item->total_price }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>
        <strong>Subtotal:</strong> ৳{{ $order->subtotal }}<br>
        <strong>Delivery Charge:</strong> ৳{{ $order->shipping_charge }}<br>
        @if ($order->discount_amount)
            <strong>Discount:</strong> −৳{{ $order->discount_amount }}
            @if ($order->promo_code_used) ({{ $order->promo_code_used }}) @endif
            <br>
        @endif
        <strong>Total Amount:</strong> ৳{{ $order->total_amount }}
    </p>

    <p style="color: #888; font-size: 12px;">Payment Method: {{ $order->payment_method }} · Placed at {{ $order->created_at }}</p>
</body>

</html>

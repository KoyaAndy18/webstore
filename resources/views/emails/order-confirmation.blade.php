<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Confirmation - #{{ $order->order_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
        }
        .header {
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            padding: 30px;
        }
        .order-details {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .order-item {
            border-bottom: 1px solid #e9ecef;
            padding: 15px 0;
        }
        .order-item:last-child {
            border-bottom: none;
        }
        .total {
            font-size: 18px;
            font-weight: bold;
            color: #ef4444;
            margin-top: 20px;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #6c757d;
            font-size: 14px;
            border-top: 1px solid #e9ecef;
            margin-top: 30px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #ef4444;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            margin: 10px 0;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            margin: 5px 0;
        }
        .status-completed {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Order Confirmed!</h1>
            <p>Thank you for your purchase from WebStore</p>
        </div>
        
        <div class="content">
            <h2>Order #{{ $order->order_number }}</h2>
            <p>Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}</p>
            
            <div class="order-details">
                <h3>Order Summary</h3>
                
                @foreach($order->items as $item)
                <div class="order-item">
                    <strong>{{ $item->motorcycle->brand }} {{ $item->motorcycle->model }}</strong><br>
                    Quantity: {{ $item->quantity }} × ₱{{ number_format($item->unit_price, 2) }}<br>
                    Subtotal: ₱{{ number_format($item->subtotal, 2) }}
                </div>
                @endforeach
                
                <div class="total">
                    Total: ₱{{ number_format($order->total_amount, 2) }}
                </div>
            </div>
            
            <div style="margin: 20px 0;">
                <span class="status-badge status-{{ $order->status }}">
                    Status: {{ ucfirst($order->status) }}
                </span>
            </div>
            
            <div style="margin: 30px 0;">
                <h3>Billing Information</h3>
                @if($order->billing_details)
                    <p><strong>Name:</strong> {{ $order->billing_details['name'] ?? 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ $order->billing_details['email'] ?? 'N/A' }}</p>
                    <p><strong>Address:</strong> {{ $order->billing_details['address'] ?? 'N/A' }}</p>
                @endif
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/orders/' . $order->id) }}" class="button">
                    View Order Details
                </a>
                <p style="margin-top: 10px; font-size: 14px; color: #6c757d;">
                    You can also view your order in your account dashboard.
                </p>
            </div>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} WebStore. All rights reserved.</p>
            <p>This is an automated email, please do not reply.</p>
            <p>Need help? <a href="mailto:support@webstore.com" style="color: #ef4444;">Contact Support</a></p>
        </div>
    </div>
</body>
</html>
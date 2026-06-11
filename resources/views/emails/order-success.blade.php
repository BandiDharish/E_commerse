<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>
        {{ $type == 'admin' ? 'New Order Received' : 'Order Confirmed' }}
    </title>
</head>

<body style="margin:0; padding:0; background:#f3f4f6; font-family:Arial,sans-serif;">

    <table width="100%" cellspacing="0" cellpadding="0" style="padding:40px 20px;">

        <tr>
            <td align="center">

                <table width="680" style="background:#fff;border-radius:18px;overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td align="center" style=" background:#111827; padding:40px; color:#fff;">

                            <img src="{{ asset('frontend/assets/images/logo/logo.svg') }}" width="140" alt="logo"
                                style="margin-bottom:20px;">

                            @if ($type == 'user')
                                <h1 style="margin:0;">
                                    🎉 Order Confirmed
                                </h1>

                                <p style=" margin-top:12px; color:#d1d5db;">
                                    Thank you for shopping with us
                                </p>
                            @else
                                <h1 style="margin:0;">
                                    🛒 New Order Received
                                </h1>

                                <p style=" margin-top:12px; color:#d1d5db;">
                                    A customer placed a new order
                                </p>
                            @endif

                        </td>
                    </tr>

                    <!-- Hero Banner -->
                    <tr>
                        <td>
                            <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=1200"
                                width="100%" style="display:block;">
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:40px;">

                            @if ($type == 'user')
                                <h2>
                                    Hello
                                    {{ $order->address->first_name ?? 'Customer' }},
                                </h2>

                                <p  style="color:#4b5563;line-height:1.8;">
                                    Your order has been placed
                                    successfully.
                                    We are preparing your items.
                                </p>
                            @else
                                <h2>
                                    Admin Alert 🚀
                                </h2>

                                <p
                                    style="
                color:#4b5563;
                line-height:1.8;
            ">
                                    A new order has been placed.
                                    Please process it.
                                </p>
                            @endif


                            <!-- Order Summary -->
                            <div
                                style="
            background:#f9fafb;
            padding:28px;
            border-radius:14px;
            margin-top:30px;
        ">

                                <h3 style="margin-top:0;">
                                    Order Summary
                                </h3>

                                <table width="100%">

                                    <tr>
                                        <td>
                                            Order ID
                                        </td>

                                        <td align="right">
                                            <strong>
                                                #{{ $order->id }}
                                            </strong>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            Products
                                        </td>

                                        <td align="right">
                                            {{ $order->product_summary }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            Quantity
                                        </td>

                                        <td align="right">
                                            {{ $order->quantity }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            Payment
                                        </td>

                                        <td align="right">
                                            {{ ucfirst($order->payment_method) }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            Status
                                        </td>

                                        <td align="right">

                                            <span
                                                style="
                            background:#dcfce7;
                            color:#15803d;
                            padding:6px 12px;
                            border-radius:20px;
                            font-size:12px;
                            font-weight:bold;
                        ">

                                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}

                                            </span>

                                        </td>
                                    </tr>

                                </table>

                            </div>


                            <!-- Price -->
                            <div style="margin-top:30px;">

                                <h3>
                                    Price Details
                                </h3>

                                <table width="100%">

                                    <tr>
                                        <td>Subtotal</td>
                                        <td align="right">
                                            ₹{{ $order->subtotal }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Shipping</td>
                                        <td align="right">
                                            ₹{{ $order->shipping }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Discount</td>
                                        <td align="right">
                                            ₹{{ $order->discount }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="2">
                                            <hr>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <strong>Total</strong>
                                        </td>

                                        <td align="right">
                                            <strong>
                                                ₹{{ $order->total_amount }}
                                            </strong>
                                        </td>
                                    </tr>

                                </table>

                            </div>


                            @if ($type == 'admin')
                                <!-- Customer -->
                                <div
                                    style="
            background:#f9fafb;
            margin-top:30px;
            padding:25px;
            border-radius:14px;
        ">

                                    <h3>
                                        Customer Details
                                    </h3>

                                    <p>
                                        <strong>Name:</strong>
                                        {{ $order->user->name }}
                                    </p>

                                    <p>
                                        <strong>Email:</strong>
                                        {{ $order->user->email }}
                                    </p>

                                </div>
                            @endif


                            <!-- Address -->
                            <div
                                style="
            background:#f9fafb;
            margin-top:30px;
            padding:25px;
            border-radius:14px;
        ">

                                <h3>
                                    Shipping Address
                                </h3>

                                <p style="line-height:1.8;">

                                    {{ $order->address->street }},
                                    {{ $order->address->city }},
                                    {{ $order->address->state }},
                                    {{ $order->address->country }}
                                    -
                                    {{ $order->address->postal_code }}

                                </p>

                            </div>


                            <!-- Button -->
                            <div style="
            text-align:center;
            margin-top:35px;
        ">

                                @if ($type == 'user')
                                    <a href="{{ url('/') }}"
                                        style="
                background:#111827;
                color:#fff;
                text-decoration:none;
                padding:16px 30px;
                border-radius:10px;
                display:inline-block;
                font-weight:bold;
            ">
                                        Continue Shopping
                                    </a>
                                @else
                                    <a href="{{ url('/admin/orders') }}"
                                        style="
                background:#111827;
                color:#fff;
                text-decoration:none;
                padding:16px 30px;
                border-radius:10px;
                display:inline-block;
                font-weight:bold;
            ">
                                        View Orders
                                    </a>
                                @endif

                            </div>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center"
                            style="
            background:#f9fafb;
            padding:30px;
            color:#6b7280;
        ">

                            <p style="margin:0;">
                                Thanks ❤️
                            </p>

                            <p style="margin-top:10px;">
                                © {{ date('Y') }}
                                Your Store
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>

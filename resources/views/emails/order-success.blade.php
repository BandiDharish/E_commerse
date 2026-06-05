<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
</head>

<body style="margin:0; padding:0; background:#f4f4f4; font-family:Arial, sans-serif;">

    <table width="100%" cellspacing="0" cellpadding="0" style="padding:30px 0;">
        <tr>
            <td align="center">

                <table width="650"
                    style="background:#ffffff; border-radius:12px; overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td align="center"
                            style="background:#111827; padding:30px; color:white;">

                            <!-- Logo -->
                            <img src=" {{ asset('frontend/assets/images/logo/logo.svg') }}"
                                alt="Store Logo"
                                width="140"
                                style="margin-bottom:15px;">

                            <h1 style="margin:0;">
                                Order Confirmed 🎉
                            </h1>

                            <p style="margin-top:10px; color:#d1d5db;">
                                Thank you for shopping with us
                            </p>
                        </td>
                    </tr>

                    <!-- Banner Image -->
                    <tr>
                        <td>
                            <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=1200"
                                alt="Shopping"
                                width="100%"
                                style="display:block;">
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding:35px;">

                            <h2 style="margin-top:0;">
                                Hello
                                {{ $order->address->first_name ?? 'Customer' }},
                            </h2>

                            <p style="color:#555; line-height:1.8;">
                                Your order has been placed successfully.
                                We’re preparing your items and will notify
                                you once shipped.
                            </p>

                            <!-- Order Summary Box -->
                            <div
                                style="background:#f9fafb; border-radius:10px; padding:25px; margin-top:25px;">

                                <h3 style="margin-top:0;">
                                    Order Summary
                                </h3>

                                <p>
                                    <strong>Order ID:</strong>
                                    #{{ $order->id }}
                                </p>

                                <p>
                                    <strong>Products:</strong>
                                    {{ $order->product_summary }}
                                </p>

                                <p>
                                    <strong>Quantity:</strong>
                                    {{ $order->quantity }}
                                </p>

                                <p>
                                    <strong>Payment Method:</strong>
                                    {{ ucfirst($order->payment_method) }}
                                </p>

                                <p>
                                    <strong>Status:</strong>
                                    {{ ucfirst($order->status) }}
                                </p>
                            </div>

                            <!-- Price Details -->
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

                            <!-- Shipping Address -->
                            <div
                                style="margin-top:35px; background:#f9fafb; padding:20px; border-radius:10px;">

                                <h3 style="margin-top:0;">
                                    Shipping Address
                                </h3>

                                <p style="margin:0; color:#555;">
                                    {{ $order->address->street ?? '' }},
                                    {{ $order->address->city ?? '' }},
                                    {{ $order->address->state ?? '' }},
                                    {{ $order->address->country ?? '' }}
                                    -
                                    {{ $order->address->postal_code ?? '' }}
                                </p>
                            </div>

                            <!-- Button -->
                            <div style="text-align:center; margin-top:35px;">

                                <a href="{{ url('/') }}"
                                    style="
                                        background:#111827;
                                        color:#fff;
                                        text-decoration:none;
                                        padding:14px 28px;
                                        border-radius:8px;
                                        display:inline-block;
                                        font-weight:bold;
                                    ">
                                    Continue Shopping
                                </a>
                            </div>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center"
                            style="background:#f9fafb; padding:25px; color:#6b7280; font-size:14px;">

                            <p style="margin:0;">
                                Thanks for shopping with us ❤️
                            </p>

                            <p style="margin-top:8px;">
                                © {{ date('Y') }}
                                Your Store. All rights reserved.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
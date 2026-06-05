<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>
        New Product Added
    </title>
</head>

<body
    style="
        margin:0;
        padding:0;
        background:#f4f4f4;
        font-family:Arial,sans-serif;
    ">

    <table
        width="100%"
        cellpadding="0"
        cellspacing="0"
        style="background:#f4f4f4; padding:30px 0;">

        <tr>
            <td align="center">

                <table
                    width="600"
                    cellpadding="0"
                    cellspacing="0"
                    style="
                        background:#ffffff;
                        border-radius:12px;
                        overflow:hidden;
                        box-shadow:0 2px 12px rgba(0,0,0,.08);
                    ">

                    <!-- Header -->
                    <tr>

                        <td
                            align="center"
                            style="
                                background:#111827;
                                padding:25px;
                            ">

                            <h1
                                style="
                                    color:#fff;
                                    margin:0;
                                    font-size:26px;
                                ">

                                🛍 New Arrival Just Dropped

                            </h1>

                            <p
                                style="
                                    color:#d1d5db;
                                    margin-top:8px;
                                    font-size:14px;
                                ">

                                Fresh styles added to our collection

                            </p>

                        </td>

                    </tr>

                    <!-- Product Image -->
                    <tr>

                        <td
                            align="center"
                            style="padding:30px 20px;">


                        </td>

                    </tr>

                    <!-- Product Details -->
                    <tr>

                        <td
                            align="center"
                            style="padding:0 40px;">

                            <h2
                                style="
                                    margin:0;
                                    color:#111827;
                                    font-size:24px;
                                ">

                                {{ $product->name }}

                            </h2>

                            <p
                                style="
                                    color:#6b7280;
                                    margin-top:12px;
                                    line-height:1.8;
                                    font-size:15px;
                                ">

                                A brand new product is now available in our store.
                                Be among the first to explore and shop this latest arrival.

                            </p>

                            <h3
                                style="
                                    color:#e11d48;
                                    margin-top:15px;
                                    font-size:28px;
                                ">

                                ₹{{ number_format($product->sale_price, 2) }}

                            </h3>

                        </td>

                    </tr>

                    <!-- Button -->
                    <tr>

                        <td
                            align="center"
                            style="padding:30px;">

                            <a
                                href="{{ route('products.productdetails', $product->id) }}"
                                style="
                                    background:#111827;
                                    color:#ffffff;
                                    text-decoration:none;
                                    padding:14px 34px;
                                    border-radius:8px;
                                    font-size:16px;
                                    font-weight:600;
                                    display:inline-block;
                                ">

                                View Product

                            </a>

                        </td>

                    </tr>

                    <!-- Footer -->
                    <tr>

                        <td
                            align="center"
                            style="
                                background:#f9fafb;
                                padding:25px;
                                font-size:13px;
                                color:#6b7280;
                            ">

                            Thank you for shopping with us ❤️

                            <br><br>

                            © {{ date('Y') }}
                            Your Store.
                            All rights reserved.

                        </td>

                    </tr>

                </table>

            </td>
        </tr>

    </table>

</body>

</html>
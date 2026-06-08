<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">

    <title>@yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('frontend/assets/images/logo/logo.svg') }}">
    <meta name="author" content="themesflat.com">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link rel="stylesheet" href="{{ asset('frontend/assets/fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/icon/icomoon/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/styles.css') }}">
    <link rel="shortcut icon" href="{{ asset('frontend/assets/images/logo/favicon.svg') }}" type="image/x-icon">
    <link rel="apple-touch-icon-precomposed" href="{{ asset('frontend/assets/images/logo/favicon.svg') }}"
        type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @vite(['resources/js/app.js', 'resources/css/app.css'])

</head>

<body class="counter-scroll">
    <button id="goTop">
        <span class="border-progress"></span>
        <span class="ic-wrap">
            <span class="icon icon-CaretTopThin"></span>
        </span>
    </button>
    <main id="wrapper">
        @include('frontend.partials.header')
        <!--massages-->
        @if (session('success') || session('error'))
            <div id="toast-message" data-message="{{ session('success') ?? session('error') }}"
                data-type="{{ session('success') ? 'success' : 'error' }}">
            </div>
        @endif

        @yield('content')

        @include('frontend.partials.footer')
    </main>
    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content rounded-4 border-0 shadow">

                <div class="modal-header border-0 pb-0">

                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body p-4">

                    <div class="text-center mb-4">

                        <h3 class="fw-bold">
                            Welcome Back 👋
                        </h3>

                        <p class="text-muted">
                            Login to continue shopping
                        </p>

                    </div>

                    <form method="POST" action="{{ route('login') }}">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Email
                            </label>

                            <input type="email" name="email" class="form-control rounded-3"
                                placeholder="Enter email" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Password
                            </label>

                            <input type="password" name="password" class="form-control rounded-3"
                                placeholder="Enter password" required>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 rounded-3 py-2">

                            Login
                        </button>

                        <div class="text-center mt-3">

                            <a href="{{ route('register') }}" class="text-decoration-none">

                                Create Account
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>
    <script src="{{ asset('frontend/assets/js/plugin/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugin/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugin/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugin/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugin/count-down.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/plugin/infinityslide.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/carousel.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<!--- cart---->
    <script>
        $(document).ready(function() {

            // Load totals initially
            updateGrandTotal();

            $(document).on(
                'click',
                '.plus-quantity, .minus-quantity',
                function(e) {

                    e.preventDefault();

                    let row =
                        $(this).closest('.tf-cart_item');

                    let wrapper =
                        $(this).closest('.wg-quantity');

                    let quantityInput =
                        wrapper.find('.quantity-product');

                    let plusButton =
                        wrapper.find('.plus-quantity');

                    let stockMessage =
                        wrapper.siblings('.stock-message');

                    let lowStockMessage =
                        wrapper.siblings('.low-stock-message');

                    let currentQuantity =
                        parseInt(quantityInput.val()) || 1;

                    let stock =
                        parseInt(
                            quantityInput.data('stock')
                        ) || 0;

                    // ======================
                    // PLUS BUTTON
                    // ======================
                    if ($(this).hasClass(
                            'plus-quantity'
                        )) {

                        // Stop at stock limit
                        if (
                            currentQuantity >= stock
                        ) {

                            plusButton.prop(
                                'disabled',
                                true
                            );

                            stockMessage
                                .removeClass(
                                    'd-none'
                                )
                                .text(
                                    'Out Of Stock'
                                );

                            lowStockMessage.hide();

                            return false;
                        }

                        currentQuantity++;

                        quantityInput.val(
                            currentQuantity
                        );

                        // Reached stock limit
                        if (
                            currentQuantity >= stock
                        ) {

                            plusButton.prop(
                                'disabled',
                                true
                            );

                            stockMessage
                                .removeClass(
                                    'd-none'
                                )
                                .text(
                                    'Out Of Stock'
                                );

                            lowStockMessage.hide();
                        }
                    }

                    // ======================
                    // MINUS BUTTON
                    // ======================
                    if ($(this).hasClass(
                            'minus-quantity'
                        )) {

                        if (
                            currentQuantity > 1
                        ) {

                            currentQuantity--;

                            quantityInput.val(
                                currentQuantity
                            );
                        }

                        // Enable plus again
                        if (
                            currentQuantity < stock
                        ) {

                            plusButton.prop(
                                'disabled',
                                false
                            );

                            stockMessage
                                .addClass(
                                    'd-none'
                                )
                                .text('');

                            if (stock <= 5) {
                                lowStockMessage.show();
                            }
                        }
                    }

                    // ======================
                    // CART TOTAL UPDATE
                    // ======================
                    if (row.length) {

                        setTimeout(function() {

                            let currentQty =
                                parseInt(
                                    quantityInput.val()
                                ) || 1;

                            let price =
                                parseFloat(
                                    row.find(
                                        '.cart_price'
                                    )
                                    .text()
                                    .replace('₹', '')
                                    .trim()
                                ) || 0;

                            let itemTotal =
                                price * currentQty;

                            row.find('.item-total')
                                .html(
                                    '₹' +
                                    itemTotal.toFixed(2)
                                );

                            updateGrandTotal();

                            let productId =
                                row.data(
                                    'cart-key'
                                ) ||
                                row.data(
                                    'product-id'
                                );

                            if (!productId) {

                                let removeLink =
                                    row.find(
                                        'a[href*="/cart/remove/"]'
                                    );

                                if (
                                    removeLink.length
                                ) {

                                    let href =
                                        removeLink.attr(
                                            'href'
                                        );

                                    productId =
                                        href.split('/')
                                        .pop();
                                }
                            }

                            if (productId) {

                                let csrfToken =
                                    $(
                                        'meta[name="csrf-token"]'
                                    ).attr(
                                        'content'
                                    );

                                fetch(
                                    '/cart/update/' +
                                    encodeURIComponent(
                                        productId
                                    ), {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': csrfToken,
                                            'X-Requested-With': 'XMLHttpRequest',
                                        },
                                        body: JSON.stringify({
                                            quantity: currentQty,
                                        }),
                                    }
                                ).catch(
                                    function(
                                        error
                                    ) {
                                        console.error(
                                            'Cart update failed:',
                                            error
                                        );
                                    }
                                );
                            }

                        }, 100);
                    }
                }
            );

            // ======================
            // TOTAL FUNCTION
            // ======================
            function updateGrandTotal() {

                let subtotal = 0;

                $('.item-total').each(
                    function() {

                        subtotal +=
                            parseFloat(
                                $(this)
                                .text()
                                .replace(
                                    '₹',
                                    ''
                                )
                                .trim()
                            ) || 0;
                    }
                );

                $('.subtotal-price')
                    .html(
                        '₹' +
                        subtotal.toFixed(2)
                    );

                let discount =
                    parseFloat(
                        $('.discount-price')
                        .text()
                        .replace(
                            '-₹',
                            ''
                        )
                        .trim()
                    ) || 0;

                let shipping = 100;

                let total =
                    subtotal +
                    shipping -
                    discount;

                $('.each-total-price')
                    .html(
                        '₹' +
                        total.toFixed(2)
                    );
            }

        });
    </script>

<!-- razerpay--->
    <script>
        $(document).ready(function() {

            $('#rzp-button1').click(function(e) {

                e.preventDefault();

                let paymentMethod =
                    $('input[name="payment_method"]:checked')
                    .val();

                // ===================
                // CASH ON DELIVERY
                // ===================
                if (
                    paymentMethod ===
                    'cash_on_delivery'
                ) {

                    $('.tf-checkout-cart-main')
                        .submit();

                    return;
                }

                // ===================
                // RAZORPAY PAYMENT
                // ===================
                $.ajax({

                    url: "{{ route('razorpay.order') }}",

                    method: 'POST',

                    data: {
                        _token: "{{ csrf_token() }}"
                    },

                    success: function(
                        response
                    ) {

                        if (
                            !response.success
                        ) {

                            alert(
                                response.message
                            );

                            return;
                        }

                        let options = {

                            key: "{{ config('services.razorpay.key') }}",

                            amount: response.amount,

                            currency: "INR",

                            name: "Your Store",

                            description: "Order Payment",

                            order_id: response
                                .razorpay_order_id,

                            handler: function(
                                razorpayResponse
                            ) {

                                $.ajax({

                                    url: "{{ route('payment.success') }}",

                                    method: 'POST',

                                    data: {

                                        _token: "{{ csrf_token() }}",

                                        payment_id: razorpayResponse
                                            .razorpay_payment_id,

                                        address_id: $('#address_id')
                                            .val()
                                    },

                                    success: function(
                                        res
                                    ) {

                                        if (
                                            res.success
                                        ) {

                                            window
                                                .location
                                                .href =
                                                "{{ route('account.account-orders') }}";

                                        } else {

                                            alert(
                                                res.message
                                            );
                                        }
                                    },

                                    error: function(
                                        xhr
                                    ) {

                                        console
                                            .log(xhr
                                                .responseText);

                                        alert(
                                            'Payment success but order save failed'
                                        );
                                    }
                                });
                            },

                            prefill: {

                                name: $('#first_name')
                                    .val() +
                                    ' ' +
                                    $('#last_name')
                                    .val(),

                                email: $('#email')
                                    .val(),

                                contact: $('#phone')
                                    .val()
                            },

                            theme: {
                                color: "#000"
                            }
                        };

                        let rzp =
                            new Razorpay(
                                options
                            );

                        rzp.open();
                    },

                    error: function(
                        xhr
                    ) {

                        console.log(
                            xhr.responseText
                        );

                        alert(
                            'Unable to create Razorpay order'
                        );
                    }
                });

            });

        });
    </script>

<!-----alert procedu to check out------------->
<script>
$(document).ready(function () {

    $('.action-checkout').click(
        function (e) {

            // Checkbox not checked
            if (
                !$('#checkOutAgree')
                .is(':checked')
            ) {

                // Stop page redirect
                e.preventDefault();

                // Show popup
                alert(
                    'Please agree to the terms and conditions'
                );

                return false;
            }

            // Checkbox checked
            $(this)
                .closest('form')
                .submit();
        }
    );

});
</script>



</body>

</html>

@extends('layouts.frontend.app')
@section('title', 'view cart')
@section('content')
    <!-- Page Title -->
    <section class="section-page-title text-center flat-spacing-2 pb-0">
        <div class="container">
            <div class="main-page-title">
                <div class="breadcrumbs">
                    <a href="{{ route('pages.index') }}" class="text-caption-01 cl-text-3 link">Home</a>
                    <i class="icon icon-CaretRightThin cl-text-3"></i>
                    <P class="text-caption-01">
                        Shopping Cart
                    </P>
                </div>
                <h3>
                    Shopping Cart
                </h3>
                <p class="text-body-1 cl-text-2">
                    Review your selected items, update quantities, and get ready for a smooth and
                    <br class="d-none d-lg-block">
                    easy checkout experience.
                </p>
            </div>
        </div>
    </section>
    <!-- /Page Title -->
    <!-- Shopping Cart -->
    <section class="section-shoping-cart each-list-prd flat-spacing-2 pb-0">
        <div class="flat-spacing-2 pt-0">
            <div class="container">
                <div class="tf-cart-notification">
                    <div class="count-text">
                        <div class="ic">
                            🔥
                        </div>
                        <div class="">
                            Your cart will expire in&nbsp;
                            <div class="js-countdown time-count cd-has-zero cd-no" data-timer="288" data-labels=":,:,:,">
                            </div>
                            &nbsp;minutes! Please checkout now before your items sell out!
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <form class="form-shop-cart">
                        <div class="overflow-auto">
                            <table class="tf-table-page-cart">
                                <thead>
                                    <tr>
                                        <th>
                                            <p class="h6 fw-medium">Products</p>
                                        </th>
                                        <th>
                                            <p class="h6 fw-medium">Price</p>
                                        </th>
                                        <th>
                                            <p class="h6 fw-medium">Quantity</p>
                                        </th>
                                        <th class="text-end">
                                            <p class="h6 fw-medium">Total Price</p>
                                        </th>
                                        <th class="text-center">
                                            <p class="h6 fw-medium">Action</p>
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse ($cartItems as $item)
                                        <tr class="tf-cart_item">

                                            <!-- Product -->
                                            <td class="cart_product">

                                                <a href="{{ route('products.productdetails', $item->product->id) }}"
                                                    class="img-prd">

                                                    <img width="100"
                                                        src="{{ asset('storage/' . $item->product->thumbnail) }}"
                                                        alt="Image">

                                                </a>

                                                <div class="infor-prd">

                                                    <h6 class="mb-1">
                                                        {{ $item->product->name }}
                                                    </h6>

                                                    @if ($item->product->stock <= 0)
                                                        <small class="text-danger">
                                                            Out Of Stock
                                                        </small>
                                                    @endif

                                                </div>

                                            </td>

                                            <!-- Price -->
                                            <td class="cart_price fw-semibold text-primary align-middle">

                                                ₹{{ number_format($item->product->sale_price, 2) }}

                                            </td>

                                            <!-- Quantity -->
                                            <td class="cart_quantity align-middle">

                                                <div class="d-flex flex-column align-items-start">

                                                    @include('frontend.partials.quantity-buttons', [
                                                        'quantity' => $item->quantity,
                                                    
                                                        'stock' => $item->product->stock,
                                                    ])

                                                </div>

                                            </td>

                                            <!-- Total -->
                                            <td class="fw-semibold text-primary item-total align-middle">

                                                ₹{{ number_format($item->product->sale_price * $item->quantity, 2) }}

                                            </td>

                                            <!-- Remove -->
                                            <td class="text-center align-middle">

                                                <a href="{{ route('cart.remove', $item->id) }}"
                                                    onclick="return confirm('Remove this product?')"
                                                    class="text-danger fs-4">

                                                    <i class="icon icon-X"></i>

                                                </a>

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="5" class="text-center py-4">

                                                Your cart is empty

                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>


                            </table>
                        </div>
                    </form>
                </div>
                <div class="col-lg-4">
                    @php
                        $subtotal = 0;
                        $discount = 0;
                        $shipping = 100;

                        foreach ($cartItems as $item) {
                            $salePrice = $item->product->sale_price;

                            $originalPrice = $item->product->price ?? $salePrice;

                            $quantity = $item->quantity;

                            $subtotal += $salePrice * $quantity;

                            $discount += ($originalPrice - $salePrice) * $quantity;
                        }

                        $grandTotal = $subtotal + $shipping;
                    @endphp

                    <div class="fl-sidebar-cart mt-lg-0 sticky-top">

                        <div class="box-order-summary">

                            <h5 class="title mb-20">
                                Order Summary
                            </h5>

                            <!-- Subtotal -->
                            <div class="subtotal d-flex justify-content-between align-items-center">

                                <p class="fw-medium lh-24">
                                    Subtotal
                                </p>

                                <span class="total fw-medium lh-24 subtotal-price">

                                    ₹{{ number_format($subtotal, 2) }}

                                </span>

                            </div>

                            <!-- Discount -->
                            <div class="discount d-flex justify-content-between align-items-center">

                                <p class="fw-medium lh-24">
                                    Discounts
                                </p>
                                <span class="total fw-medium lh-24 discount-price text-danger">

                                    -₹{{ number_format($discount, 2) }}

                                </span>

                            </div>

                            <!-- Shipping -->
                            <div class="ship">

                                <p class="fw-medium lh-24">
                                    Shipping
                                </p>

                                <div class="d-flex justify-content-between">

                                    <span>
                                        Flat Shipping
                                    </span>

                                    <span class="price">
                                        ₹{{ number_format($shipping, 2) }}
                                    </span>

                                </div>

                            </div>

                            <!-- Grand Total -->
                            <h5 class="total-order d-flex justify-content-between align-items-center">

                                <span>Total</span>

                                <span class="total each-total-price">

                                    ₹{{ number_format($grandTotal, 2) }}

                                </span>

                            </h5>

                            <!-- Terms -->
                            <fieldset class="checkbox-wrap check-agree">

                                <input type="checkbox" name="agree" class="tf-check-rounded" id="checkOutAgree">

                                <label for="checkOutAgree">

                                    I agree with the

                                    <a href="{{ route('info.terms-and-conditions') }}"
                                        class="fw-medium text-decoration-underline link">

                                        terms and conditions

                                    </a>

                                </label>

                            </fieldset>

                            <!-- Buttons -->
                            <div class="list-ver text-center">

                                @auth
                                    <form action="{{ route('cart.checkout') }}" method="GET">

                                        <button type="submit" id="checkout-btn"
                                            class="action-checkout tf-btn w-100 animate-btn"
                                            @foreach ($cartItems as $item)
                    @if (!$item->product || $item->product->stock <= 0 || $item->quantity > $item->product->stock)
                        disabled
                    @endif @endforeach>

                                            <span class="fw-semibold">
                                                Process To Checkout
                                            </span>

                                        </button>

                                    </form>
                                @else
                                    <button type="button" class="action-checkout tf-btn w-100 animate-btn"
                                        data-bs-toggle="modal" data-bs-target="#loginModal">

                                        <span class="fw-semibold">
                                            Login To Checkout
                                        </span>

                                    </button>
                                @endauth

                                <a href="{{ route('products.collection') }}" class="link-underline link">

                                    <span class="fw-semibold">
                                        Continue Shopping
                                    </span>

                                </a>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Shopping Cart -->
 

@endsection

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
    <!-- May Be -->
    <section class="flat-spacing">
        <div class="container">
            <div class="sect-heading">
                <h4>You may be interested in…</h4>
            </div>
            <div dir="ltr" class="swiper tf-swiper wrap-sw-over" data-preview="4" data-tablet="3" data-mobile-sm="2"
                data-mobile="2" data-space-lg="30" data-space-md="20" data-space="10" data-pagination="2"
                data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
                <div class="swiper-wrapper">
                    <!-- slide 1 -->
                    <div class="swiper-slide">
                        <div class="card-product">
                            <div class="card-product_wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="img-product" loading="lazy" width="330" height="440"
                                        src="{{ asset('frontend/assets/images/product/product-1.jpg') }}" alt="Product">
                                    <img class="img-hover" loading="lazy" width="330" height="440"
                                        src="{{ asset('frontend/assets/images/product/product-1_2.jpg') }}"
                                        alt="Product">
                                </a>
                                <ul class="product-action_list">
                                    <li class="wishlist">
                                        <a href="#;" class="hover-tooltip tooltip-left box-icon">
                                            <span class="icon icon-heart"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li class="compare">
                                        <a href="#compare" data-bs-toggle="offcanvas"
                                            class="hover-tooltip tooltip-left box-icon">
                                            <span class="icon icon-ArrowsLeftRight"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="offcanvas"
                                            class="hover-tooltip tooltip-left box-icon">
                                            <span class="icon icon-Eye"></span>
                                            <span class="tooltip">Quick view</span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="product-badge_list">
                                    <li class="product-badge_item text-caption-01 new">NEW</li>
                                </ul>
                                <div class="product-action_bot">
                                    <a href="#quickAdd" data-bs-toggle="modal" class="tf-btn btn-white small  w-100">
                                        Quick Add

                                    </a>
                                </div>
                                <div class="product-marquee_sale">
                                    <div class="marquee-wrapper">
                                        <div class="initial-child-container">
                                            <!-- 1 -->
                                            <div class="marquee-child-item">
                                                HOT SALE 25% OFF
                                            </div>
                                            <i class="icon icon-Star2"></i>
                                            <!-- 2 -->
                                            <div class="marquee-child-item">
                                                HOT SALE 25% OFF
                                            </div>
                                            <i class="icon icon-Star2"></i>
                                            <!-- 3 -->
                                            <div class="marquee-child-item">
                                                HOT SALE 25% OFF
                                            </div>
                                            <i class="icon icon-Star2"></i>
                                            <!-- 4 -->
                                            <div class="marquee-child-item">
                                                HOT SALE 25% OFF
                                            </div>
                                            <i class="icon icon-Star2"></i>
                                            <!-- 5 -->
                                            <div class="marquee-child-item">
                                                HOT SALE 25% OFF
                                            </div>
                                            <i class="icon icon-Star2"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-product_info">
                                <a href="product-detail.html" class="name-product lh-24 fw-medium link-underline-text">
                                    Lyocell wrap top
                                </a>
                                <div class="star-wrap d-flex align-items-center">
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                </div>
                                <div class="price-wrap">
                                    <span class="price-new text-primary fw-semibold">$69,99</span>
                                    <span class="price-old text-caption-01 cl-text-3">$99,99</span>
                                </div>
                                <ul class="product-color_list">
                                    <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                        <span class="tooltip color-filter">Brown</span>
                                        <span class="swatch-value bg-warm-beige"></span>
                                        <img src="{{ asset('frontend/assets/images/product/product-1.jpg') }}"
                                            data-src="{{ asset('frontend/assets/images/product/product-1.jpg') }}"
                                            alt="Image">
                                    </li>
                                    <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                        <span class="tooltip color-filter">Dark Blue</span>
                                        <span class="swatch-value bg-midnight-blue"></span>
                                        <img src="{{ asset('frontend/assets/images/product/product-1_3.jpg') }}"
                                            data-src="{{ asset('frontend/assets/images/product/product-1_3.jpg') }}"
                                            alt="Image">
                                    </li>
                                    <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                        <span class="tooltip color-filter">White</span>
                                        <span class="swatch-value bg-white"></span>
                                        <img src="{{ asset('frontend/assets/images/product/product-1_4.jpg') }}"
                                            data-src="{{ asset('frontend/assets/images/product/product-1_4.jpg') }}"
                                            alt="Image">
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- slide 2 -->
                    <div class="swiper-slide">
                        <div class="card-product">
                            <div class="card-product_wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="img-product" loading="lazy" width="330" height="440"
                                        src="{{ asset('frontend/assets/images/product/product-2.jpg') }}" alt="Product">
                                    <img class="img-hover" loading="lazy" width="330" height="440"
                                        src="{{ asset('frontend/assets/images/product/product-2_2.jpg') }}"
                                        alt="Product">
                                </a>
                                <ul class="product-action_list">
                                    <li class="wishlist">
                                        <a href="#;" class="hover-tooltip tooltip-left box-icon">
                                            <span class="icon icon-heart"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li class="compare">
                                        <a href="#compare" data-bs-toggle="offcanvas"
                                            class="hover-tooltip tooltip-left box-icon">
                                            <span class="icon icon-ArrowsLeftRight"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="offcanvas"
                                            class="hover-tooltip tooltip-left box-icon">
                                            <span class="icon icon-Eye"></span>
                                            <span class="tooltip">Quick view</span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="product-badge_list">
                                    <li class="product-badge_item text-caption-01 sale">-25%</li>
                                </ul>
                                <div class="product-action_bot">
                                    <a href="#quickAdd" data-bs-toggle="modal" class="tf-btn btn-white small  w-100">
                                        Quick Add

                                    </a>
                                </div>
                            </div>
                            <div class="card-product_info">
                                <a href="product-detail.html" class="name-product lh-24 fw-medium link-underline-text">
                                    Buttons cotton top
                                </a>
                                <div class="star-wrap d-flex align-items-center">
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                </div>
                                <div class="price-wrap">
                                    <span class="price-new text-primary fw-semibold">$29,99</span>
                                    <span class="price-old text-caption-01 cl-text-3">$49,99</span>
                                </div>
                                <ul class="product-color_list">
                                    <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                        <span class="tooltip color-filter">Brown</span>
                                        <span class="swatch-value bg-warm-brown"></span>
                                        <img src="{{ asset('frontend/assets/images/product/product-2.jpg') }}"
                                            data-src="{{ asset('frontend/assets/images/product/product-2.jpg') }}"
                                            alt="Image">
                                    </li>
                                    <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                        <span class="tooltip color-filter">Beige</span>
                                        <span class="swatch-value bg-beige"></span>
                                        <img src="{{ asset('frontend/assets/images/product/product-2_3.jpg') }}"
                                            data-src="{{ asset('frontend/assets/images/product/product-2_3.jpg') }}"
                                            alt="Image">
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- slide 3 -->
                    <div class="swiper-slide">
                        <div class="card-product has-size">
                            <div class="card-product_wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="img-product" loading="lazy" width="330" height="440"
                                        src="{{ asset('frontend/assets/images/product/product-3.jpg') }}" alt="Product">
                                    <img class="img-hover" loading="lazy" width="330" height="440"
                                        src="{{ asset('frontend/assets/images/product/product-3_2.jpg') }}"
                                        alt="Product">
                                </a>
                                <ul class="product-action_list">
                                    <li class="wishlist">
                                        <a href="#;" class="hover-tooltip tooltip-left box-icon">
                                            <span class="icon icon-heart"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li class="compare">
                                        <a href="#compare" data-bs-toggle="offcanvas"
                                            class="hover-tooltip tooltip-left box-icon">
                                            <span class="icon icon-ArrowsLeftRight"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="offcanvas"
                                            class="hover-tooltip tooltip-left box-icon">
                                            <span class="icon icon-Eye"></span>
                                            <span class="tooltip">Quick view</span>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="product-badge_list">
                                    <li class="product-badge_item text-caption-01 sale">-25%</li>
                                </ul>
                                <div class="product-action_bot">
                                    <a href="#quickAdd" data-bs-toggle="modal" class="tf-btn btn-white small  w-100">
                                        Quick Add

                                    </a>
                                </div>
                                <div class="variant-box">
                                    <ul class="product-size_list">
                                        <li class="size-item text-caption-01">XS</li>
                                        <li class="size-item text-caption-01">S</li>
                                        <li class="size-item text-caption-01">M</li>
                                        <li class="size-item text-caption-01">L</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-product_info">
                                <a href="product-detail.html" class="name-product lh-24 fw-medium link-underline-text">
                                    Wool Midi Coat
                                </a>
                                <div class="star-wrap d-flex align-items-center">
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                </div>
                                <div class="price-wrap">
                                    <span class="price-new text-primary fw-semibold">$15,99</span>
                                    <span class="price-old text-caption-01 cl-text-3">$25,99</span>
                                </div>
                                <ul class="product-color_list">
                                    <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                        <span class="tooltip color-filter">Brown</span>
                                        <span class="swatch-value bg-olive-brown"></span>
                                        <img src="{{ asset('frontend/assets/images/product/product-3.jpg') }}"
                                            data-src="{{ asset('frontend/assets/images/product/product-3.jpg') }}"
                                            alt="Image">
                                    </li>
                                    <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                        <span class="tooltip color-filter">Blue</span>
                                        <span class="swatch-value bg-dark-blue"></span>
                                        <img src="{{ asset('frontend/assets/images/product/product-3_3.jpg') }}"
                                            data-src="{{ asset('frontend/assets/images/product/product-3_3.jpg') }}"
                                            alt="Image">
                                    </li>
                                    <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                        <span class="tooltip color-filter">Light</span>
                                        <span class="swatch-value bg-warm-beige"></span>
                                        <img src="{{ asset('frontend/assets/images/product/product-3_4.jpg') }}"
                                            data-src="{{ asset('frontend/assets/images/product/product-3_4.jpg') }}"
                                            alt="Image">
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- slide 4 -->
                    <div class="swiper-slide">
                        <div class="card-product">
                            <div class="card-product_wrapper">
                                <a href="product-detail.html" class="product-img">
                                    <img class="img-product" loading="lazy" width="330" height="440"
                                        src="{{ asset('frontend/assets/images/product/product-4.jpg') }}" alt="Product">
                                    <img class="img-hover" loading="lazy" width="330" height="440"
                                        src="{{ asset('frontend/assets/images/product/product-4_2.jpg') }}"
                                        alt="Product">
                                </a>
                                <ul class="product-action_list">
                                    <li class="wishlist">
                                        <a href="#;" class="hover-tooltip tooltip-left box-icon">
                                            <span class="icon icon-heart"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li class="compare">
                                        <a href="#compare" data-bs-toggle="offcanvas"
                                            class="hover-tooltip tooltip-left box-icon">
                                            <span class="icon icon-ArrowsLeftRight"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="offcanvas"
                                            class="hover-tooltip tooltip-left box-icon">
                                            <span class="icon icon-Eye"></span>
                                            <span class="tooltip">Quick view</span>
                                        </a>
                                    </li>
                                </ul>
                                <div class="product-action_bot">
                                    <a href="#quickAdd" data-bs-toggle="modal" class="tf-btn btn-white small  w-100">
                                        Quick Add

                                    </a>
                                </div>
                                <div class="product-countdown">
                                    <div class="js-countdown cd-has-zero" data-timer="1093120"
                                        data-labels="D : ,H : ,M : ,S">
                                    </div>
                                </div>
                            </div>
                            <div class="card-product_info">
                                <a href="product-detail.html" class="name-product lh-24 fw-medium link-underline-text">
                                    linen slim-fit shirt
                                </a>
                                <div class="star-wrap d-flex align-items-center">
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                </div>
                                <div class="price-wrap">
                                    <span class="price-new text-primary fw-semibold">$45,99</span>
                                    <span class="price-old text-caption-01 cl-text-3">$79,99</span>
                                </div>
                                <ul class="product-color_list">
                                    <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                        <span class="tooltip color-filter">Blue</span>
                                        <span class="swatch-value bg-dark-blue-2"></span>
                                        <img src=" {{ asset('frontend/assets/images/product/product-4.jpg') }}"
                                            data-src="{{ asset('frontend/assets/images/product/product-4.jpg') }}"
                                            alt="Image">
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sw-line-default style-2 tf-sw-pagination"></div>
            </div>
        </div>
    </section>
    <!-- /May Be -->

@endsection

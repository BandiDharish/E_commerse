@extends('layouts.frontend.app')
@section('title', 'Checkout')
@section('content')
    <!-- Page Title -->
    <section class="section-page-title text-center flat-spacing-2 pb-0">
        <div class="container">
            <div class="main-page-title">
                <div class="breadcrumbs">
                    <a href="index.html" class="text-caption-01 cl-text-3 link">Home</a>
                    <i class="icon icon-CaretRightThin cl-text-3"></i>
                    <P class="text-caption-01">
                        Check Out
                    </P>
                </div>
                <h3>
                    Check Out
                </h3>
                <p class="text-body-1 cl-text-2">
                    Review your order details carefully and complete your purchase securely and
                    <br class="d-none d-lg-block">
                    easily for a smooth shopping experience.
                </p>
            </div>
        </div>
    </section>
    <!-- /Page Title -->
    <!-- Checkout -->
    <section class="section-checkout flat-spacing-2">
        <div class="flat-spacing-2 pt-0">
            <div class="container">
                <div class="tf-cart-notification">
                    <div class="count-text">
                        <div class="ic">
                            🔥
                        </div>
                        <div class="">
                            Your cart will expire in
                            <div class="js-countdown time-count cd-has-zero cd-no" data-timer="288" data-labels=":,:,:,">
                            </div>
                            minutes! Please checkout now before your items sell out!
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--address form----->
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="tf-page-checkout mb-lg-0">

                        @php
                            $address = $addresses->first();
                        @endphp


                        <form action="{{ route('place.order') }}" method="POST" class="tf-checkout-cart-main">

                            @csrf

                            <input type="hidden" name="address_id" id="address_id">

                            <!-- Saved Addresses -->
                            <div class="box-ip-checkout mb-4">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="h5 title mb-0">
                                        Saved Addresses
                                    </div>

                                    <button type="button" id="new-address" class="btn btn-dark">
                                        + Add Address
                                    </button>
                                </div>

                                <div class="row">

                                    @forelse($addresses->take(4) as $savedAddress)
                                        <div class="col-md-6 mb-3">

                                            <div class="border rounded p-3 address-box h-100">

                                                <div class="d-flex justify-content-between">

                                                    <label class="d-flex w-100">

                                                        <input type="radio" class="address-radio me-2 mt-1"
                                                            name="selected_address" value="{{ $savedAddress->id }}"
                                                            data-first_name="{{ $savedAddress->first_name }}"
                                                            data-last_name="{{ $savedAddress->last_name }}"
                                                            data-email="{{ $savedAddress->email }}"
                                                            data-phone="{{ $savedAddress->phone }}"
                                                            data-country="{{ $savedAddress->country }}"
                                                            data-city="{{ $savedAddress->city }}"
                                                            data-street="{{ $savedAddress->street }}"
                                                            data-state="{{ $savedAddress->state }}"
                                                            data-postal_code="{{ $savedAddress->postal_code }}"
                                                            {{ $loop->first ? 'checked' : '' }}>

                                                        <div>

                                                            <strong>
                                                                {{ $savedAddress->first_name }}
                                                                {{ $savedAddress->last_name }}
                                                            </strong>

                                                            <br>

                                                            {{ $savedAddress->street }},
                                                            {{ $savedAddress->city }}

                                                            <br>

                                                            {{ $savedAddress->country }}
                                                            -
                                                            {{ $savedAddress->postal_code }}

                                                            <br>

                                                            {{ $savedAddress->phone }}

                                                        </div>

                                                    </label>

                                                    <div class="d-flex flex-column gap-2">

                                                        <button type="button" class="btn btn-primary btn-sm edit-address">
                                                            Edit
                                                        </button>

                                                        <a href="{{ route('address.delete', $savedAddress->id) }}"
                                                            class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Delete address?')">
                                                            Delete
                                                        </a>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    @empty

                                        <p>No saved address</p>
                                    @endforelse

                                </div>

                                <!-- Address Form -->
                                <div class="box-ip-checkout estimate-shipping">

                                    <div class="h5 title">
                                        Information
                                    </div>

                                    <div class="form-content">

                                        <!-- First Name + Last Name -->
                                        <div class="tf-grid-layout sm-col-2">

                                            <input type="text" id="first_name" name="first_name"
                                                placeholder="First Name*" required>

                                            <input type="text" id="last_name" name="last_name" placeholder="Last Name">

                                        </div>

                                        <!-- Email + Phone -->
                                        <div class="tf-grid-layout sm-col-2">

                                            <input type="email" id="email" name="email" placeholder="Email Address*"
                                                required>

                                            <input type="number" id="phone" name="phone" placeholder="Phone Number*"
                                                required>

                                        </div>

                                        <!-- Country -->
                                        <fieldset>

                                            <div class="tf-select">

                                                <select class="w-100" id="country" name="country" required>

                                                    <option value="">
                                                        Choose Country / Region
                                                    </option>

                                                    <option value="India">
                                                        India
                                                    </option>

                                                    <option value="Australia">
                                                        Australia
                                                    </option>

                                                    <option value="Canada">
                                                        Canada
                                                    </option>

                                                    <option value="United States">
                                                        United States
                                                    </option>

                                                    <option value="United Kingdom">
                                                        United Kingdom
                                                    </option>

                                                    <option value="Japan">
                                                        Japan
                                                    </option>

                                                </select>

                                            </div>

                                        </fieldset>

                                        <!-- City + Street -->
                                        <div class="tf-grid-layout sm-col-2">

                                            <input type="text" id="city" name="city" placeholder="Town/City*"
                                                required>

                                            <input type="text" id="street" name="street"
                                                placeholder="Street Address*" required>

                                        </div>

                                        <!-- State + Postal -->
                                        <div class="tf-grid-layout sm-col-2">

                                            <div class="tf-select">

                                                <select id="state" name="state" required>

                                                    <option value="">
                                                        Choose State
                                                    </option>

                                                    <option value="Telangana">
                                                        Telangana
                                                    </option>

                                                    <option value="Andhra Pradesh">
                                                        Andhra Pradesh
                                                    </option>

                                                </select>

                                            </div>

                                            <input type="number" id="postal_code" name="postal_code"
                                                placeholder="Postal Code*" required>

                                        </div>

                                    </div>

                                </div>

                                <!-- Payment Method -->
                                <div class="box-ip-payment">

                                    <h5 class="title">
                                        Choose Payment Option:
                                    </h5>

                                    <div class="payment-method-box">

                                        <div class="payment_accordion type-2">

                                            <label class="payment_check checkbox-wrap">

                                                <input type="radio" name="payment_method" value="credit_card" checked>

                                                <span class="pay-title fw-medium lh-24">
                                                    Credit Card
                                                </span>

                                            </label>

                                        </div>

                                        <div class="payment_accordion">

                                            <label class="payment_check checkbox-wrap">

                                                <input type="radio" name="payment_method" value="cash_on_delivery">

                                                <span class="pay-title fw-medium">
                                                    Cash On Delivery
                                                </span>

                                            </label>

                                        </div>

                                    </div>

                                </div>

                                <button type="submit" id="saveAddressBtn" class="tf-btn animate-btn w-100">

                                    Pay Now

                                </button>

                        </form>

                    </div>
                </div>

                <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
                <script>
                    $(document).ready(function() {

                        // Fill form function
                        function fillForm(radio) {

                            $('#first_name').val(radio.data('first_name'));
                            $('#last_name').val(radio.data('last_name'));
                            $('#email').val(radio.data('email'));
                            $('#phone').val(radio.data('phone'));
                            $('#country').val(radio.data('country'));
                            $('#city').val(radio.data('city'));
                            $('#street').val(radio.data('street'));
                            $('#state').val(radio.data('state'));
                            $('#postal_code').val(radio.data('postal_code'));
                        }

                        // Auto select first address
                        let firstAddress = $('.address-radio:checked');

                        if (firstAddress.length > 0) {
                            fillForm(firstAddress);
                            $('#address_id').val(firstAddress.val());
                        }

                        // Radio button click
                        $(document).on('change', '.address-radio', function() {

                            fillForm($(this));
                            $('#address_id').val($(this).val());

                        });

                        // EDIT button click
                        $(document).on('click', '.edit-address', function(e) {

                            e.preventDefault();

                            let radio = $(this)
                                .closest('.address-box')
                                .find('.address-radio');

                            // Select radio
                            radio.prop('checked', true).trigger('change');

                            // Fill form
                            fillForm(radio);

                            $('#address_id').val(radio.val());

                            // Focus input
                            $('#first_name').focus();

                        });

                        // ADD ADDRESS button
                        $(document).on('click', '#new-address', function(e) {

                            e.preventDefault();

                            // Remove selected address
                            $('.address-radio').prop('checked', false);

                            // Clear hidden id
                            $('#address_id').val('');

                            // Clear form
                            $('#first_name').val('');
                            $('#last_name').val('');
                            $('#email').val('');
                            $('#phone').val('');
                            $('#country').val('');
                            $('#city').val('');
                            $('#street').val('');
                            $('#state').val('');
                            $('#postal_code').val('');

                            // Focus
                            $('#first_name').focus();
                        });

                    });
                </script>
            </div>
            <!---shipping details--->
            <div class="col-lg-4">

                <div class="fl-sidebar-cart type-2 mt-lg-0 sticky-top">

                    <!-- Shopping Cart -->
                    <div class="box-your-order mb-4">

                        <h5 class="title">
                            Shopping Cart
                        </h5>

                        <ul class="list-order-product">

                            @forelse ($cartItems as $item)
                                <li class="order-item fw-medium border-bottom pb-3 mb-3">

                                    <a href="{{ route('products.productdetails', $item->product->id) }}" class="img-prd">

                                        <img loading="lazy" width="100" height="133"
                                            src="{{ asset('storage/' . $item->product->thumbnail) }}"
                                            alt="{{ $item->product->name }}">

                                    </a>

                                    <div class="infor-prd flex-grow-1">
                                        <!-- Product Name -->
                                        <a href="{{ route('products.productdetails', $item->product->id) }}"
                                            class="prd_name fw-medium lh-24 link link-underline">

                                            {{ $item->product->name }}

                                        </a>

                                        <!-- Color -->
                                        <div class="text-caption-01">

                                            <span class="cl-text-2">
                                                Color:
                                            </span>

                                            {{ $item->product->color ?? 'N/A' }}

                                        </div>

                                        <!-- Weight -->
                                        <div class="text-caption-01">

                                            <span class="cl-text-2">
                                                Weight:
                                            </span>

                                            {{ $item->product->weight ?? 'N/A' }}

                                        </div>

                                        <!-- Quantity -->
                                        <div class="text-caption-01">

                                            <span class="cl-text-2">
                                                Quantity:
                                            </span>

                                            {{ $item->quantity }}

                                        </div>

                                        <!-- Price -->
                                        <div class="mt-2">

                                            <span class="fw-bold text-primary">

                                                ₹{{ number_format($item->product->sale_price, 2) }}

                                            </span>

                                            <span class="text-muted text-decoration-line-through ms-2">

                                                ₹{{ number_format($item->product->original_price, 2) }}

                                            </span>

                                        </div>

                                    </div>

                                    <!-- Item Total -->
                                    <div class="mt-2">

                                        <h6 class="fw-bold mb-1">
                                            Total Price
                                        </h6>

                                        <div class="quantity-price text-primary fw-bold fs-5">

                                            ₹{{ number_format($item->product->sale_price * $item->quantity, 2) }}

                                        </div>

                                    </div>
                                </li>

                            @empty

                                <li class="text-center py-3">
                                    Cart is empty
                                </li>
                            @endforelse

                        </ul>

                    </div>

                    <!-- Order Summary -->
                    <div class="box-order-summary">

                        <h5 class="title mb-20">
                            Order Summary
                        </h5>

                        <!-- Subtotal -->
                        <div class="subtotal d-flex justify-content-between align-items-center">

                            <p class="fw-medium lh-24">
                                Subtotal
                            </p>

                            <span class="total fw-medium lh-24">

                                ₹{{ number_format($subtotal, 2) }}

                            </span>

                        </div>

                        <!-- Discount -->
                        <div class="discount d-flex justify-content-between align-items-center">

                            <p class="fw-medium lh-24">
                                Discount
                            </p>

                            <span class="total fw-medium lh-24 text-danger">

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

                        <hr>

                        <!-- Grand Total -->
                        <h5 class="total-order d-flex justify-content-between align-items-center">

                            <span>Total</span>

                            <span class="text-success fw-bold">

                                ₹{{ number_format($grandTotal, 2) }}

                            </span>

                        </h5>

                    </div>

                </div>

            </div>
        </div>


    </section>
    <!-- /Checkout -->

@endsection

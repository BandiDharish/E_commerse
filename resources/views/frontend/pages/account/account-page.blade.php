@extends('layouts.frontend.app')
@section('title', 'Account Page')
@section('content')
    <!-- Page Title -->
    <section class="section-page-title text-center flat-spacing-2 pb-0">
        <div class="container">
            <div class="main-page-title">
                <div class="breadcrumbs">
                    <a href="{{ route('pages.index') }}" class="text-caption-01 cl-text-3 link">Home</a>
                    <i class="icon icon-CaretRightThin cl-text-3"></i>
                    <P class="text-caption-01">
                        My Account
                    </P>
                </div>
                <h3>
                    My Account
                </h3>
                <p class="text-body-1 cl-text-2">
                    Manage your profile, track orders, and easily update your personal details anytime,
                    <br class="d-none d-lg-block">
                    all in one convenient place.
                </p>
            </div>
        </div>
    </section>
    <!-- /Page Title -->
    <!-- Acount -->
    <section class="flat-spacing">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-xl-3">
                    @include('frontend.partials.account-sidebar')
                </div>
                <div class="col-lg-8 ms-auto">
                    <div class="my-account-content">
                        <h4 class="account-title">Dashboard</h4>
                        <div class="acount-order_stats">

                            <div dir="ltr" class="swiper tf-swiper" data-preview="3" data-tablet="3" data-mobile-sm="2"
                                data-mobile="1" data-space-lg="20" data-space-md="15" data-space="10" data-pagination="1"
                                data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="3">

                                <div class="swiper-wrapper">

                                    <!-- Pending Orders -->
                                    <div class="swiper-slide">

                                        <div class="order-box">

                                            <div class="order_info">

                                                <p class="info__label cl-text-2">
                                                    Awaiting Pickup
                                                </p>

                                                <h5 class="info__count type-semibold">

                                                    {{ $pendingOrders }}

                                                </h5>

                                            </div>

                                            <div class="order_icon">

                                                <i class="icon icon-HourglassMedium"></i>

                                            </div>

                                        </div>

                                    </div>

                                    <!-- Cancelled Orders -->
                                    <div class="swiper-slide">

                                        <div class="order-box">

                                            <div class="order_info">

                                                <p class="info__label cl-text-2">
                                                    Cancelled Orders
                                                </p>

                                                <h5 class="info__count type-semibold">

                                                    {{ $cancelledOrders }}

                                                </h5>

                                            </div>

                                            <div class="order_icon">

                                                <i class="icon icon-ReceiptX"></i>

                                            </div>

                                        </div>

                                    </div>

                                    <!-- Total Orders -->
                                    <div class="swiper-slide">

                                        <div class="order-box">

                                            <div class="order_info">

                                                <p class="info__label cl-text-2">
                                                    Total Number of Orders
                                                </p>

                                                <h5 class="info__count type-semibold">

                                                    {{ $totalOrders }}

                                                </h5>

                                            </div>

                                            <div class="order_icon">

                                                <i class="icon icon-Package"></i>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="sw-dot-default tf-sw-pagination"></div>

                            </div>

                        </div>
                        <div class="account-my_recent">
                            <h6 class="title-case">Recent Orders</h6>
                            <div class="overflow-auto">
                                <table class="table-my_recent">
                                    <thead>
                                        <tr>
                                            <th>Order</th>
                                            <th>Products</th>
                                            <th>Pricing</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @forelse($orders as $order)
                                            <tr class="tb-order-item">

                                                <td class="tb-order_code fw-medium">
                                                    #{{ $order->id }}
                                                </td>

                                                <td>

                                                    <div class="tb-order_product">

                                                        <a href="{{ route('products.productdetails', $order->product->id) }}"
                                                            class="img-prd">

                                                            <img loading="lazy" width="48" height="48"
                                                                src="{{ asset('storage/' . $order->product->thumbnail) }}"
                                                                alt="Image">

                                                        </a>

                                                        <div class="infor-prd">

                                                            <a href="{{ route('products.productdetails', $order->product->id) }}"
                                                                class="prd_name link fw-medium lh-24">

                                                                {{ $order->product->name }}

                                                            </a>

                                                            <p class="prd_type cl-text-2 text-caption-01">

                                                                {{ $order->product->category->name }}

                                                            </p>

                                                        </div>

                                                    </div>

                                                </td>

                                                <td class="tb-order_price fw-medium">

                                                    ₹{{ number_format($order->total_amount, 2) }}

                                                </td>

                                                <td>

                                                    <div class="tb-order_status text-label">

                                                        {{ ucfirst($order->status) }}

                                                    </div>

                                                </td>

                                            </tr>

                                        @empty

                                            <tr>

                                                <td colspan="4" class="text-center py-3">

                                                    No Orders Found

                                                </td>

                                            </tr>
                                        @endforelse

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Acount -->

@endsection

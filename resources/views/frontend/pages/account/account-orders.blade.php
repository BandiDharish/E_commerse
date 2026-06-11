@extends('layouts.frontend.app')
@section('title', 'Account Orders')
@section('content')
    <!-- Page Title -->

    <section class="section-page-title text-center flat-spacing-2 pb-0">
        <div class="container">
            <div class="main-page-title">
                <div class="breadcrumbs">
                    <a href="{{ route('pages.index') }}" class="text-caption-01 cl-text-3 link">
                        Home
                    </a>

                    <i class="icon icon-CaretRightThin cl-text-3"></i>

                    <p class="text-caption-01">
                        My Account
                    </p>
                </div>

                <h3>My Orders</h3>

                <p class="text-body-1 cl-text-2">
                    Track your orders and view purchase history.
                </p>
            </div>
        </div>
    </section>

    <section class="flat-spacing flat-animate-tab">
        <div class="container">
            <div class="row">

                <div class="col-lg-4 col-xl-3">
                    @include('frontend.partials.account-sidebar')
                </div>

                <div class="col-lg-8 ms-auto">

                    <div class="my-account-content">

                        <h4 class="account-title">
                            Your Orders
                        </h4>


                        <div class="my-order_list d-grid gap-24 custom-order-scroll">

                            @forelse($orders as $order)
                                <div class="wg-my-order p-3 border rounded shadow-sm">

                                    {{-- Header --}}
                                    <div class="order-heading d-flex justify-content-between align-items-center mb-3">

                                        <div class="order_number fw-medium">
                                            Order
                                            <span class="number-code fw-semibold">
                                                #{{ $order->id }}
                                            </span>
                                        </div>

                                        <span class="badge bg-warning text-dark">
                                            {{ ucfirst($order->status) }}
                                        </span>

                                    </div>

                                    <div class="row align-items-center">
                                        {{-- Product Thumbnails --}}
                                        <div class="col-md-2 text-center">

                                            <div class="d-flex flex-column gap-2 align-items-center">

                                                @php
                                                    $productNames = explode(',', $order->product_summary);
                                                @endphp

                                                @foreach ($productNames as $name)
                                                    @php
                                                        $cleanName = trim(explode('×', $name)[0]);

                                                        $product = \App\Models\Product::where(
                                                            'name',
                                                            $cleanName,
                                                        )->first();
                                                    @endphp

                                                    @if ($product && $product->thumbnail)
                                                        <a href="{{ route('products.productdetails', $product->id) }}">

                                                            <img src="{{ asset('storage/' . $product->thumbnail) }}"
                                                                alt="{{ $product->name }}" class="img-fluid rounded border"
                                                                style="width:90px;height:100px;object-fit:cover;">

                                                        </a>
                                                    @endif
                                                @endforeach

                                            </div>

                                        </div>

                                        <div class="col-md-10">

                                            {{-- Product Name --}}
                                            <h5 class="mb-2">
                                                {{ $order->product->name ?? 'Product Deleted' }}
                                            </h5>

                                            {{-- Ordered Products --}}
                                            <p class="mb-1">
                                                <strong>Products:</strong>
                                                {{ $order->product_summary }}
                                            </p>

                                            {{-- Quantity --}}
                                            <p class="mb-1">
                                                <strong>Quantity:</strong>
                                                {{ $order->quantity ?? 1 }}
                                            </p>

                                            {{-- Customer Details --}}
                                            @if ($order->address)
                                                <p class="mb-1">
                                                    <strong>Customer:</strong>

                                                    {{ $order->address->first_name }}
                                                    {{ $order->address->last_name }}
                                                </p>

                                                <p class="mb-1">
                                                    <strong>Email:</strong>

                                                    {{ $order->address->email }}
                                                </p>

                                                <p class="mb-1">
                                                    <strong>Phone:</strong>

                                                    {{ $order->address->phone }}
                                                </p>

                                                <p class="mb-1">
                                                    <strong>Address:</strong>

                                                    {{ $order->address->street }},
                                                    {{ $order->address->city }},
                                                    {{ $order->address->state }},
                                                    {{ $order->address->country }}
                                                    -
                                                    {{ $order->address->postal_code }}
                                                </p>
                                            @endif

                                            {{-- Payment Method --}}
                                            <p class="mb-1">
                                                <strong>Payment:</strong>

                                                {{ ucfirst(str_replace('_', ' ', $order->payment?->payment_method ?? 'N/A')) }}
                                            </p>

                                            {{-- Payment Status --}}
                                            <p class="mb-1">
                                                <strong>Payment Status:</strong>

                                                <span
                                                    class="badge
                                                        @if ($order->payment?->payment_status == 'paid') bg-success

                                                        @elseif ($order->payment?->payment_status == 'pending')
                                                            bg-warning text-dark

                                                        @elseif ($order->payment?->payment_status == 'failed')
                                                            bg-danger

                                                        @else
                                                            bg-secondary @endif ">

                                                    {{ ucfirst($order->payment?->payment_status ?? 'pending') }}

                                                </span>
                                            </p>

                                            {{-- Transaction ID --}}
                                            <p class="mb-1">
                                                <strong>Transaction ID:</strong>

                                                {{ $order->payment?->transaction_id ?? 'N/A' }}
                                            </p>

                                            {{-- Total --}}
                                            <p class="mb-1">
                                                <strong>Total:</strong>

                                                ₹{{ number_format($order->total_amount, 2) }}
                                            </p>

                                            {{-- Date --}}
                                            <p class="mb-0">
                                                <strong>Ordered On:</strong>

                                                {{ $order->created_at->format('d M Y') }}
                                            </p>

                                            <a href="/order-tracking/{{ $order->id }}"
                                                class="btn btn-dark btn-sm rounded-pill">

                                                Track Order

                                            </a>

                                        </div>



                                    </div>

                                </div>

                            @empty
                            @endforelse



                        </div>

                    </div>
                </div>
            </div>
    </section>


    </main>



@endsection

@extends('layouts.frontend.app')

@section('title', 'Order Tracking')

@section('content')

<div class="container py-5">

    @php
        $steps = [
            'pending' => 1,
            'processing' => 2,
            'shipped' => 3,
            'out_for_delivery' => 4,
            'delivered' => 5,
        ];

        $currentStep = $steps[$order->status] ?? 1;
        $isCancelled = $order->status == 'cancelled';
        $progress = ($currentStep / 5) * 100;
    @endphp

    <div class="tracking-wrapper">

        {{-- HEADER --}}
        <div class="tracking-header">

            <div>
                <span class="order-badge">
                    <i class="fa fa-box"></i>
                    Order #{{ $order->id }}
                </span>

                <h2 class="tracking-title">Order Tracking</h2>

                <p class="tracking-date">
                    Placed on {{ $order->created_at->format('d M Y h:i A') }}
                </p>
            </div>

            <div>
                <span class="status-pill
                    @if ($order->status == 'pending') bg-warning text-dark
                    @elseif($order->status == 'processing') bg-info text-white
                    @elseif($order->status == 'shipped') bg-primary
                    @elseif($order->status == 'out_for_delivery') bg-warning text-dark
                    @elseif($order->status == 'delivered') bg-success
                    @elseif($order->status == 'cancelled') bg-danger @endif">

                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                </span>
            </div>

        </div>

        {{-- PRODUCT CARD --}}
        <div class="card-modern mt-4">

            <div class="row align-items-center g-3">

                {{-- Images --}}
                <div class="col-lg-2 col-12 text-center">
                    <div class="product-image-stack">

                        @php
                            $productNames = explode(',', $order->product_summary);
                        @endphp

                        @foreach ($productNames as $name)

                            @php
                                $cleanName = trim(explode('×', $name)[0]);
                                $product = \App\Models\Product::where('name', $cleanName)->first();
                            @endphp

                            @if ($product && $product->thumbnail)
                                <a href="{{ route('products.productdetails', $product->id) }}">
                                    <img src="{{ asset('storage/' . $product->thumbnail) }}"
                                         class="product-img"
                                         alt="{{ $product->name }}">
                                </a>
                            @endif

                        @endforeach

                    </div>
                </div>

                {{-- INFO --}}
                <div class="col-lg-7 col-12">

                    <span class="badge-soft">Ordered Items</span>

                    <h4 class="product-title">
                        {{ $order->product?->name ?? 'Product' }}
                    </h4>

                    <p class="product-summary">
                        {{ $order->product_summary }}
                    </p>

                    <div class="product-meta">
                        <span>Qty: <b>{{ $order->quantity }}</b></span>
                    </div>

                </div>

                {{-- PRICE --}}
                <div class="col-lg-3 col-12 text-lg-end">

                    <div class="price-box">
                        ₹{{ number_format($order->total_amount, 2) }}
                    </div>

                    <small class="text-muted">Total Amount</small>

                </div>

            </div>
        </div>

        {{-- INFO SECTION --}}
        <div class="row g-4 mt-3">

            {{-- ADDRESS --}}
            <div class="col-md-4">
                <div class="info-box">

                    <div class="icon bg-primary">
                        <i class="fa fa-map-marker"></i>
                    </div>

                    <h5>Delivery Address</h5>

                    <p>{{ $order->address?->first_name }} {{ $order->address?->last_name }}</p>
                    <p>{{ $order->address?->street }}</p>
                    <p>{{ $order->address?->city }}, {{ $order->address?->state }}</p>
                    <p>{{ $order->address?->country }} - {{ $order->address?->postal_code }}</p>

                </div>
            </div>

            {{-- PAYMENT --}}
            <div class="col-md-4">
                <div class="info-box">

                    <div class="icon bg-success">
                        <i class="fa fa-credit-card"></i>
                    </div>

                    <h5>Payment Details</h5>

                    <p>Method: <b>{{ ucfirst($order->payment?->payment_method ?? 'N/A') }}</b></p>
                    <p>Status: <b>{{ ucfirst($order->payment?->payment_status ?? 'pending') }}</b></p>
                    <p>Txn ID: {{ $order->payment?->transaction_id ?? 'N/A' }}</p>

                </div>
            </div>

            {{-- SUMMARY --}}
            <div class="col-md-4">
                <div class="info-box">

                    <div class="icon bg-warning">
                        <i class="fa fa-shopping-bag"></i>
                    </div>

                    <h5>Order Summary</h5>

                    <p>Products: {{ $order->product_summary }}</p>
                    <p>Quantity: {{ $order->quantity }}</p>
                    <p>Total: ₹{{ number_format($order->total_amount, 2) }}</p>

                </div>
            </div>

        </div>

        {{-- TIMELINE --}}
        @if(!$isCancelled)

        @php
            $timeline = [
                ['title'=>'Order Confirmed','icon'=>'fa-check','desc'=>'Placed on '.$order->created_at->format('d M Y h:i A')],
                ['title'=>'Processing','icon'=>'fa-box','desc'=>$currentStep >= 2 ? 'Order is being prepared' : 'Waiting'],
                ['title'=>'Shipped','icon'=>'fa-truck','desc'=>$order->expected_delivery_date ? 'Expected: '.$order->expected_delivery_date->format('d M Y') : 'Pending'],
                ['title'=>'Out For Delivery','icon'=>'fa-motorcycle','desc'=>$order->status=='out_for_delivery'?'On the way':'Pending'],
                ['title'=>'Delivered','icon'=>'fa-home','desc'=>$order->delivered_at ? 'Delivered: '.$order->delivered_at->format('d M Y') : 'Pending'],
            ];
        @endphp

        <div class="timeline-modern mt-5">

            @foreach($timeline as $key => $step)

            <div class="timeline-item
                {{ $currentStep > $key ? 'done' : '' }}
                {{ $currentStep == $key + 1 ? 'active' : '' }}">

                <div class="timeline-icon">
                    <i class="fa {{ $step['icon'] }}"></i>
                </div>

                <div class="timeline-content">
                    <h6>{{ $step['title'] }}</h6>
                    <p>{{ $step['desc'] }}</p>
                </div>

            </div>

            @endforeach

        </div>

        {{-- REVIEW BUTTON --}}
        @if($order->status == 'delivered')
            <div class="text-center mt-4">

                @php
                    $alreadyReviewed = \App\Models\Review::where('user_id', auth()->id())
                        ->where('order_id', $order->id)
                        ->exists();
                @endphp

                @if(!$alreadyReviewed)
                    <button class="btn btn-success px-4" data-bs-toggle="modal" data-bs-target="#reviewModal">
                        Write Review
                    </button>
                @else
                    <button class="btn btn-secondary px-4" disabled>
                        Review Submitted
                    </button>
                @endif

            </div>
        @endif

        @else

        {{-- CANCELLED --}}
        <div class="cancel-box mt-5">

            <div class="cancel-icon">
                <i class="fa fa-times"></i>
            </div>

            <div>
                <h4>Order Cancelled</h4>
                <p>This order was cancelled.</p>

                <small>
                    Cancelled On:
                    {{ $order->cancelled_at ? $order->cancelled_at->format('d M Y h:i A') : 'N/A' }}
                </small>
            </div>

        </div>

        @endif

    </div>
</div>

{{-- MODAL --}}
@if($order->status == 'delivered')
<div class="modal fade" id="reviewModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5>Write Review</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('review.store') }}" method="POST">
                @csrf

                <div class="modal-body">

                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                    <input type="hidden" name="product_id" value="{{ $order->product_id }}">

                    <label>Rating</label>
                    <select name="rating" class="form-control mb-3" required>
                        <option value="">Select</option>
                        <option value="5">⭐⭐⭐⭐⭐</option>
                        <option value="4">⭐⭐⭐⭐</option>
                        <option value="3">⭐⭐⭐</option>
                        <option value="2">⭐⭐</option>
                        <option value="1">⭐</option>
                    </select>

                    <label>Review</label>
                    <textarea name="review" class="form-control" rows="4" required></textarea>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-success">Submit</button>
                </div>

            </form>

        </div>
    </div>

</div>
@endif
<div class="text-center my-5">

    <a href="{{ route('account.account-page') }}"
       class="btn btn-dark px-4 py-2 rounded-pill">

        <i class="fa fa-arrow-left me-2"></i>

        Back to Dashboard

    </a>

</div>
<style>
    .tracking-wrapper {
    background: #fff;
    padding: 25px;
    border-radius: 14px;
    border: 1px solid #eee;
}

/* HEADER */
.tracking-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    border-bottom: 1px solid #eee;
    padding-bottom: 15px;
}

.order-badge {
    background: #f3f4f6;
    padding: 6px 14px;
    border-radius: 20px;
    font-weight: 600;
}

.tracking-title {
    font-size: 26px;
    font-weight: 700;
}

.status-pill {
    padding: 6px 14px;
    border-radius: 20px;
    font-weight: 600;
}

/* CARD */
.card-modern {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 14px;
    padding: 20px;
}

/* PRODUCT */
.product-img {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #eee;
}

.badge-soft {
    background: #eef2ff;
    color: #4f46e5;
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 12px;
}

/* INFO BOX */
.info-box {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 12px;
    padding: 18px;
    height: 100%;
}

.info-box .icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    margin-bottom: 10px;
}

/* PRICE */
.price-box {
    font-size: 26px;
    font-weight: 700;
    color: #16a34a;
}

/* TIMELINE */
/* TIMELINE */
.timeline-modern {
    margin-top: 30px;
}

.timeline-item {
    position: relative;
    display: flex;
    gap: 15px;
    padding-bottom: 25px;
}

/* CONNECTING LINE */
.timeline-item:not(:last-child)::after {
    content: "";
    position: absolute;
    left: 19px;
    top: 40px;
    width: 3px;
    height: calc(100% - 5px);
    background: #d1d5db;
    border-radius: 20px;
}

/* GREEN LINE FOR COMPLETED */
.timeline-item.done:not(:last-child)::after {
    background: #16a34a;
}

/* REMOVE EXTRA SPACE ON LAST */
.timeline-item:last-child {
    padding-bottom: 0;
}

.timeline-icon {
    width: 40px;
    height: 40px;
    min-width: 40px;
    border-radius: 50%;
    background: #e5e7eb;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 2;
}

/* COMPLETED */
.timeline-item.done .timeline-icon {
    background: #16a34a;
    color: #fff;
}

/* ACTIVE */
.timeline-item.active .timeline-icon {
    background: #16a34a;
    color: #fff;
}

.timeline-content {
    background: #fff;
    border: 1px solid #eee;
    padding: 12px 16px;
    border-radius: 10px;
    width: 100%;
}

.timeline-content h6 {
    margin-bottom: 5px;
    font-weight: 600;
}

.timeline-content p {
    margin: 0;
    color: #6b7280;
    font-size: 14px;
}

/* CANCEL */
.cancel-box {
    display: flex;
    align-items: center;
    gap: 15px;
    background: #fff5f5;
    border: 1px solid #fecaca;
    padding: 18px;
    border-radius: 12px;
}

.cancel-icon {
    width: 50px;
    height: 50px;
    background: #dc2626;
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
    </style>

@endsection
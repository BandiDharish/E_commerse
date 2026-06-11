@extends('layouts.frontend.app')
@section('title', 'whishlist')
@section('content')
    <!-- Page Title -->
    <section class="section-page-title text-center flat-spacing-2 pb-0">
        <div class="container">
            <div class="main-page-title">
                <div class="breadcrumbs">
                    <a href="{{ route('pages.index') }}" class="text-caption-01 cl-text-3 link">Home</a>
                    <i class="icon icon-CaretRightThin cl-text-3"></i>
                    <P class="text-caption-01">
                        Your Wishlist
                    </P>
                </div>
                <h3>
                    Your Wishlist
                </h3>
                <p class="text-body-1 cl-text-2">
                    Explore your saved favorites, manage your wishlist effortlessly,
                    <br class="d-none d-lg-block">
                    and keep track of the items you love most.
                </p>
            </div>
        </div>
    </section>
    <!-- /Page Title -->
    <!-- Wishlist -->
    <div class="section-wishlist flat-spacing">
        <div class="container">

            <div class="tf-grid-layout tf-col-2 md-col-3 xl-col-4 wrapper-wishlist">

                @forelse($wishlists as $wishlist)
                    <div class="card-product">

                        <div class="card-product_wrapper">

                            <a href="{{ route('products.productdetails', $wishlist->product->id) }}" class="product-img">

                                <img loading="lazy" class="tf-image-zoom"
                                    src="{{ asset('storage/' . $wishlist->product->thumbnail) }}"
                                    alt="{{ $wishlist->product->name }}">

                            </a>

                            <!-- Remove Wishlist -->
                            <a href="{{ route('wishlist.toggle', $wishlist->product->id) }}" class="wishlist-remove-btn">

                                <i class="fas fa-heart text-danger"></i>

                            </a>

                        </div>

                        <div class="card-product_info">

                            <a href="{{ route('products.productdetails', $wishlist->product->id) }}"
                                class="name-product lh-24 fw-medium link-underline-text">

                                {{ $wishlist->product->name }}

                            </a>

                            <div class="price-wrap">

                                <span class="price-new text-primary fw-semibold">

                                    ₹{{ number_format($wishlist->product->price, 2) }}

                                </span>

                            </div>

                        </div>

                    </div>

                @empty
                @endforelse
            </div>

            <!-- Pagination -->
            @if (method_exists($wishlists, 'links'))
                <div class="mt-5 d-flex justify-content-center">

                    {{ $wishlists->links() }}

                </div>
            @endif

        </div>
    </div>
    <!-- /Wishlist -->
@endsection

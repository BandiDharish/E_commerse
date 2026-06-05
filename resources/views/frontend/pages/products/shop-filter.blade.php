@extends('layouts.frontend.app')
@section('title', 'Shop Filter')
@section('content')
    <!-- Page Title -->
    <section class="section-page-title text-center flat-spacing-2 pb-0 wow fadeIn">

        <div class="container">

            <div class="main-page-title">

                <div class="breadcrumbs">

                    <a href="{{ route('pages.index') }}" class="text-caption-01 cl-text-3 link">

                        Home
                    </a>

                    <i class="icon icon-CaretRightThin cl-text-3"></i>

                    <p class="text-caption-01">

                        {{ $selectedCategory->name }}

                    </p>

                </div>

                <h3>

                    {{ $selectedCategory->name }}

                </h3>

            </div>

        </div>

    </section>
    <!-- /Page Title -->
    <!-- Shop -->
    <div class="flat-spacing">
        <div class="container">
            <div class="wrapper-shop tf-grid-layout tf-col-4" id="gridLayout">

                @forelse($products as $product)
                    <div class="card-product grid">

                        <div class="card-product_wrapper">

                            <a href="{{ route('products.productdetails', $product->id) }}" class="product-img">

                                <img class="img-product" loading="lazy" width="330" height="440"
                                    src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}">

                            </a>

                            <!-- Wishlist -->
                            <ul class="product-action_list">

                                <li class="wishlist">

                                    <a href="{{ auth()->check() ? route('wishlist.toggle', $product->id) : '#' }}"
                                        class="btn-wishlist hover-tooltip tooltip-left box-icon"
                                        @guest
                                data-bs-toggle="modal"
                                data-bs-target="#loginModal"
                                onclick="event.preventDefault()" @endguest>

                                        @if ($product->isWishlisted ?? false)
                                            <i class="fas fa-heart text-danger"></i>
                                        @else
                                            <i class="far fa-heart"></i>
                                        @endif

                                        <span class="tooltip">
                                            {{ $product->isWishlisted ?? false ? 'Remove Wishlist' : 'Add to Wishlist' }}
                                        </span>

                                    </a>

                                </li>

                            </ul>

                            <!-- Add To Cart -->
                            <div class="product-action_bot">

                                @auth
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">

                                        @csrf

                                        <button type="submit" class="tf-btn btn-white small w-100">

                                            Add To Cart
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="tf-btn btn-white small w-100" data-bs-toggle="modal"
                                        data-bs-target="#loginModal">

                                        Add To Cart
                                    </button>
                                @endauth

                            </div>

                        </div>

                        <div class="card-product_info">

                            <p class="text-muted mb-1">
                                {{ $product->category->name }}
                            </p>

                            <a href="{{ route('products.productdetails', $product->id) }}"
                                class="name-product lh-24 fw-medium link-underline-text">

                                {{ $product->name }}
                            </a>

                            <div class="price-wrap">

                                <span class="price-new text-primary fw-semibold">
                                    ₹{{ number_format($product->sale_price, 2) }}
                                </span>

                                @if ($product->original_price)
                                    <span class="price-old text-caption-01 cl-text-3">
                                        ₹{{ number_format($product->original_price, 2) }}
                                    </span>
                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-5">

                        <h3>No Products Found</h3>

                    </div>
                @endforelse

            </div>

            <!-- Pagination -->
            <div class="wd-full justify-content-center mt-4">

                {{ $products->withQueryString()->links() }}

            </div>

    </div>
    <!-- /Shop -->
@endsection

 @extends('layouts.frontend.app')
 @section('title', 'index')

 @section('content')
     <!-- Slide Show -->
     <div class="tf-slideshow tf-btn-swiper-main hover-sw-nav">
         <div dir="ltr" class="swiper tf-swiper sw-slide-show slider_effect_fade" data-loop="true" data-effect="fade"
             data-delay="3000">
             <!-- data-auto="true" -->
             <div class="swiper-wrapper">
                 <!-- item 1 -->
                 <div class="swiper-slide">
                     <div class="slideshow-wrap">
                         <div class="sld_image">
                             <img loading="lazy" width="1920" height="730"
                                 src="{{ asset('frontend/assets/images/slider/slider-1.jpg') }}" alt="Image">
                         </div>
                         <div class="sld_content pst-5">
                             <div class="container">
                                 <div class="content-sld_wrap text-center">
                                     <div class="heading">
                                         <p class="sub-text_sld text-body-1 text-white fade-item fade-item-1 mb-15">
                                             DISCOVER THE ART OF MODERN DRESSING
                                         </p>
                                         <p class="title_sld text-display fw-medium text-white fade-item fade-item-2">
                                             Elevate Your Style with <br class="d-none d-sm-block">
                                             Timeless Elegance
                                         </p>
                                     </div>
                                     <div class="fade-item fade-item-3">
                                         <a href="{{ route('products.collection') }}" class="tf-btn btn-white">
                                             Shop Styles
                                         </a>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!-- item 2 -->
                 <div class="swiper-slide">
                     <div class="slideshow-wrap">
                         <div class="sld_image">
                             <img loading="lazy" width="1920" height="730"
                                 src="{{ asset('frontend/assets/images/slider/slider-2.jpg') }}" alt="Image">
                         </div>
                         <div class="sld_content pst-5">
                             <div class="container">
                                 <div class="content-sld_wrap text-center">
                                     <div class="heading">
                                         <p class="sub-text_sld text-body-1 text-white fade-item fade-item-1 mb-15">
                                             DISCOVER THE ART OF MODERN DRESSING
                                         </p>
                                         <p class="title_sld text-display fw-medium text-white fade-item fade-item-2">
                                             Discover a New Level of <br class="d-none d-sm-block">
                                             Timeless Style
                                         </p>
                                     </div>
                                     <div class="fade-item fade-item-3">
                                         <a href="{{ route('products.collection') }}" class="tf-btn btn-white">
                                             Shop Styles
                                         </a>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!-- item 3 -->
                 <div class="swiper-slide">
                     <div class="slideshow-wrap">
                         <div class="sld_image">
                             <img loading="lazy" width="1920" height="730"
                                 src="{{ asset('frontend/assets/images/slider/slider-3.jpg') }}" alt="Image">
                         </div>
                         <div class="sld_content pst-5">
                             <div class="container">
                                 <div class="content-sld_wrap text-center">
                                     <div class="heading">
                                         <p class="sub-text_sld text-body-1 text-white fade-item fade-item-1 mb-15">
                                             DISCOVER THE ART OF MODERN DRESSING
                                         </p>
                                         <p class="title_sld text-display fw-medium text-white fade-item fade-item-2">
                                             Define Your Style through <br class="d-none d-sm-block">
                                             Elegant Simplicity
                                         </p>
                                     </div>
                                     <div class="fade-item fade-item-3">
                                         <a href="{{ route('products.collection') }}" class="tf-btn btn-white">
                                             Shop Styles
                                         </a>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
             <div class="sw-line-default tf-sw-pagination"></div>
         </div>
         <div class="group-nav-action">
             <div class="container-full">
                 <div class="d-flex align-items-center justify-content-between">
                     <div class="tf-sw-nav text-white link nav-prev-swiper">
                         <i class="icon icon-ArrowLongLeft"></i>
                     </div>
                     <div class="tf-sw-nav text-white link nav-next-swiper">
                         <i class="icon icon-ArrowLongRight"></i>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <!-- /Slide Show -->
     <!-- Category -->
     <section class="flat-spacing">

         <div class="container">

             <div class="sect-heading type-2 text-center wow fadeInUp">

                 <h3 class="s-title">
                     Shop By Categories
                 </h3>

                 <p class="s-desc text-body-1 cl-text-2">
                     Top styles everyone’s talking about.
                 </p>

             </div>

             <div class="row g-4">

                 @forelse($categories as $category)
                     <div class="col-lg-3 col-md-4 col-6 wow fadeInUp">

                         <a href="{{ route('products.shop-filter', $category->slug) }}"
                             class="category-v01 hover-img d-block">

                             <div class="cate-image img-style">

                                 <img loading="lazy" width="210" height="210" class="w-100"
                                     src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}">

                             </div>

                             <p class="cate-name h5 text-center link link-underline mt-2">

                                 {{ $category->name }}

                             </p>

                         </a>

                     </div>

                 @empty

                     <div class="text-center">

                         <p>No Categories Found</p>

                     </div>
                 @endforelse

             </div>

         </div>

     </section>
     <!-- /Category -->
     <!-- Top Pick -->
     <section class="flat-spacing pt-0">
         <div class="container">
             <div class="sect-heading type-2 text-center wow fadeInUp">
                 <h3 class="s-title">
                     Today's Top Picks
                 </h3>
                 <p class="s-desc text-body-1 cl-text-2">
                     Fresh styles just in! Elevate your look.
                 </p>
             </div>
             <div dir="ltr" class="swiper tf-swiper wrap-sw-over" data-preview="4" data-tablet="3" data-mobile-sm="2"
                 data-mobile="2" data-space-lg="30" data-space-md="20" data-space="10" data-pagination="2"
                 data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
                 <div class="swiper-wrapper">

                     @foreach ($products as $product)
                         <div class="swiper-slide wow fadeInUp">
                             <div class="card-product">
                                 <div class="card-product_wrapper">

                                     <a href="{{ route('products.productdetails', $product->id) }}" class="product-img">
                                         <img class="img-product" loading="lazy" width="330" height="440"
                                             src="{{ asset('storage/' . $product->thumbnail) }}"
                                             alt="{{ $product->name }}">

                                         <img class="img-hover" loading="lazy" width="330" height="440"
                                             src="{{ asset('storage/' . $product->thumbnail) }}"
                                             alt="{{ $product->name }}">

                                     </a>

                                     <ul class="product-action_list">
                                         <li class="wishlist">
                                         <li class="wishlist">
                                             @include('frontend.partials.wishlist-button')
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
                                         <li class="product-badge_item text-caption-01 new">
                                             NEW
                                         </li>
                                     </ul>

                                     <div class="product-action_bot">
                                         <a href="#quickAdd" data-bs-toggle="modal" class="tf-btn btn-white small w-100">

                                             Quick Add

                                         </a>
                                     </div>

                                 </div>

                                 <div class="card-product_info">

                                     <a href="{{ route('products.productdetails', $product->id) }}"
                                         class="name-product lh-24 fw-medium link-underline-text">

                                         {{ $product->name }}

                                     </a>

                                     <div class="star-wrap d-flex align-items-center">
                                         <i class="icon icon-Star"></i>
                                         <i class="icon icon-Star"></i>
                                         <i class="icon icon-Star"></i>
                                         <i class="icon icon-Star"></i>
                                         <i class="icon icon-Star"></i>
                                     </div>

                                     <div class="price-wrap">

                                         <span class="price-new text-primary fw-semibold">
                                             ₹{{ $product->sale_price }}
                                         </span>

                                         <span class="price-old text-caption-01 cl-text-3">
                                             ₹{{ $product->original_price }}
                                         </span>

                                     </div>

                                 </div>
                             </div>
                         </div>
                     @endforeach

                 </div>
                 <div class="sw-dot-default tf-sw-pagination"></div>
             </div>
         </div>
     </section>
     <!-- /Top Pick -->

     <!-- Top Trending -->
     <section class="flat-spacing pt-0">

         <div class="container">

             <div class="sect-heading type-2 text-center wow fadeInUp">

                 <h3 class="s-title">
                     Top Trending
                 </h3>

                 <p class="s-desc text-body-1 cl-text-2">
                     Browse our Top Trending picks loved by all.
                 </p>

             </div>

             <div dir="ltr" class="swiper tf-swiper wrap-sw-over" data-preview="4" data-tablet="3"
                 data-mobile-sm="2" data-mobile="2" data-space-lg="30" data-space-md="20" data-space="10"
                 data-pagination="2" data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">

                 <div class="swiper-wrapper">

                     @forelse($trendingProducts as $product)

                         <div class="swiper-slide wow fadeInUp">

                             <div class="card-product">

                                 <div class="card-product_wrapper">

                                     {{-- Product Image --}}
                                     <a href="{{ route('products.productdetails', $product->id) }}" class="product-img">

                                         <img class="img-product" loading="lazy" width="330" height="440"
                                             src="{{ asset('storage/' . $product->thumbnail) }}"
                                             alt="{{ $product->name }}">

                                         <img class="img-hover" loading="lazy" width="330" height="440"
                                             src="{{ asset('storage/' . $product->thumbnail) }}"
                                             alt="{{ $product->name }}">

                                     </a>

                                     {{-- Actions --}}
                                     <ul class="product-action_list">

                                         <li class="wishlist">
                                             @include('frontend.partials.wishlist-button')
                                         </li>

                                         <li>
                                             <a href="#quickView" data-bs-toggle="offcanvas"
                                                 class="hover-tooltip tooltip-left box-icon">

                                                 <span class="icon icon-Eye"></span>

                                                 <span class="tooltip">
                                                     Quick View
                                                 </span>

                                             </a>
                                         </li>

                                     </ul>

                                     {{-- Badge --}}
                                     <ul class="product-badge_list">

                                         @if (!empty($product->sale_price) && !empty($product->original_price))
                                             @php
                                                 $discount =
                                                     (($product->original_price - $product->sale_price) /
                                                         $product->original_price) *
                                                     100;
                                             @endphp

                                             <li class="product-badge_item text-caption-01 sale">

                                                 -{{ round($discount) }}%

                                             </li>
                                         @else
                                             <li class="product-badge_item text-caption-01 new">
                                                 NEW
                                             </li>
                                         @endif

                                     </ul>

                                     {{-- Button --}}
                                     <div class="product-action_bot">

                                         <a href="{{ route('products.productdetails', $product->id) }}"
                                             class="tf-btn btn-white small w-100">

                                             View Product

                                         </a>

                                     </div>

                                 </div>

                                 {{-- Product Info --}}
                                 <div class="card-product_info">

                                     <a href="{{ route('products.productdetails', $product->id) }}"
                                         class="name-product lh-24 fw-medium link-underline-text">

                                         {{ $product->name }}

                                     </a>

                                     {{-- Static Stars --}}
                                     <div class="star-wrap d-flex align-items-center">

                                         @for ($i = 1; $i <= 5; $i++)
                                             <i class="icon icon-Star"></i>
                                         @endfor

                                     </div>

                                     {{-- Price --}}
                                     <div class="price-wrap">

                                         <span class="price-new text-primary fw-semibold">

                                             ₹{{ number_format($product->sale_price ?? $product->original_price, 2) }}

                                         </span>

                                         @if (!empty($product->sale_price))
                                             <span class="price-old text-caption-01 cl-text-3">

                                                 ₹{{ number_format($product->original_price, 2) }}

                                             </span>
                                         @endif

                                     </div>

                                 </div>

                             </div>

                         </div>

                     @empty

                         <div class="text-center py-5">
                             <p>No Trending Products Found</p>
                         </div>
                     @endforelse

                 </div>

                 <div class="sw-dot-default tf-sw-pagination"></div>

             </div>

         </div>

     </section>
     <!-- /Top Trending -->

     <!-- Testimonial -->
     <section class="flat-spacing">

         <div class="container">

             <div class="sect-heading type-2 text-center wow fadeInUp">

                 <h3 class="s-title">
                     Customer Say!
                 </h3>

                 <p class="s-desc text-body-1 cl-text-2">
                     Real reviews from customers who purchased products.
                 </p>

             </div>

             <div dir="ltr" class="swiper tf-swiper wrap-sw-over" data-preview="2" data-tablet="2"
                 data-mobile-sm="1" data-mobile="1" data-space-lg="30" data-space-md="20" data-space="15"
                 data-pagination="2" data-pagination-sm="1" data-pagination-md="2" data-pagination-lg="2">

                 <div class="swiper-wrapper">

                     @forelse($testimonials as $testimonial)

                         <div class="swiper-slide">

                             <div class="testimonial-v01 style-1 style-def wow fadeInLeft h-100">

                                 <div class="tes-image">

                                     <img loading="lazy" width="285" height="380"
                                         src="{{ asset('storage/' . $testimonial->product?->thumbnail) }}"
                                         alt="{{ $testimonial->product?->name }}">

                                 </div>

                                 <div class="tes-content">

                                     {{-- Stars --}}
                                     <div class="star-wrap d-flex align-items-center">

                                         @for ($i = 1; $i <= 5; $i++)
                                             @if ($i <= $testimonial->rating)
                                                 <i class="icon icon-Star fs-24 text-warning"></i>
                                             @else
                                                 <i class="icon icon-Star-thin fs-24 text-muted"></i>
                                             @endif
                                         @endfor

                                     </div>

                                     {{-- User --}}
                                     <div class="tes_author">

                                         <p class="author-name h5">
                                             {{ $testimonial->user?->name }}
                                         </p>

                                         <div class="br-line"></div>

                                         <div class="author-verified">

                                             <i class="icon icon-CheckCircle1"></i>

                                             <span class="cl-text-2">
                                                 Verified Buyer
                                             </span>

                                         </div>

                                     </div>

                                     {{-- Review --}}
                                     <p class="tes_text h6">
                                         "{{ $testimonial->review }}"
                                     </p>

                                     {{-- Product --}}
                                     <div class="tes_product">

                                         <div class="product-image">

                                             <img class="aspect-ratio-1 object-fit-cover" loading="lazy" width="60"
                                                 height="60"
                                                 src="{{ asset('storage/' . $testimonial->product?->thumbnail) }}"
                                                 alt="{{ $testimonial->product?->name }}">

                                         </div>

                                         <div class="product-infor">

                                             <a href="{{ route('products.productdetails', $testimonial->product?->id) }}"
                                                 class="link fw-medium lh-24">

                                                 {{ $testimonial->product?->name }}

                                             </a>

                                             <p class="prd_price fw-semibold text-primary">

                                                 ₹{{ number_format($testimonial->product?->sale_price ?? $testimonial->product?->original_price, 2) }}

                                             </p>

                                         </div>

                                     </div>

                                 </div>

                             </div>

                         </div>

                     @empty

                         <div class="text-center py-5">

                             <p>No Reviews Yet</p>

                         </div>

                     @endforelse

                 </div>

                 <div class="sw-dot-default tf-sw-pagination"></div>

             </div>

         </div>

     </section>
     <!-- /Testimonial -->

 @endsection

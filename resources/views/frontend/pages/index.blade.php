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
                                         <a href="shop-default.html" class="tf-btn btn-white">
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
                                         <a href="shop-default.html" class="tf-btn btn-white">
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
                                         <a href="shop-default.html" class="tf-btn btn-white">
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

                            <img loading="lazy"
                                width="210"
                                height="210"
                                class="w-100"
                                src="{{ asset('storage/' . $category->image) }}"
                                alt="{{ $category->name }}">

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
             <div dir="ltr" class="swiper tf-swiper wrap-sw-over" data-preview="4" data-tablet="3"
                 data-mobile-sm="2" data-mobile="2" data-space-lg="30" data-space-md="20" data-space="10"
                 data-pagination="2" data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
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

     <!-- Top Pick -->
     <section class="flat-spacing">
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
                     <!-- slide 1 -->
                     <div class="swiper-slide">
                         <div class="card-product wow fadeInUp">
                             <div class="card-product_wrapper">
                                 <a href="{{ route('products.productdetails', $product->id) }}" class="product-img">
                                     <img class="img-product" loading="lazy" width="330" height="440"
                                         src="{{ asset('frontend/assets/images/product/product-5.jpg') }}"
                                         alt="Product">
                                     <img class="img-hover" loading="lazy" width="330" height="440"
                                         src="{{ asset('frontend/assets/images/product/product-5_2.jpg') }}"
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
                             </div>
                             <div class="card-product_info">
                                 <a href="product-detail.html" class="name-product lh-24 fw-medium link-underline-text">
                                     High neck midi wool coat
                                 </a>
                                 <div class="star-wrap d-flex align-items-center">
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                 </div>
                                 <div class="price-wrap">
                                     <span class="price-new text-primary fw-semibold">$9,99</span>
                                     <span class="price-old text-caption-01 cl-text-3">$19,99</span>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- slide 2 -->
                     <div class="swiper-slide">
                         <div class="card-product has-size wow fadeInUp">
                             <div class="card-product_wrapper">
                                 <a href="product-detail.html" class="product-img">
                                     <img class="img-product" loading="lazy" width="330" height="440"
                                         src="{{ asset('frontend/assets/images/product/product-6.jpg') }}"
                                         alt="Product">
                                     <img class="img-hover" loading="lazy" width="330" height="440"
                                         src="{{ asset('frontend/assets/images/product/product-6_2.jpg') }}"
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
                                 <div class="variant-box">

                                 </div>
                                 <div class="product-action_bot">
                                     <a href="#quickAdd" data-bs-toggle="modal" class="tf-btn btn-white small  w-100">
                                         Quick Add

                                     </a>
                                 </div>
                             </div>
                             <div class="card-product_info">
                                 <a href="product-detail.html" class="name-product lh-24 fw-medium link-underline-text">
                                     Square metallic frame sunglasses
                                 </a>
                                 <div class="star-wrap d-flex align-items-center">
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                 </div>
                                 <div class="price-wrap">
                                     <span class="price-new text-primary fw-semibold">$34,99</span>
                                     <span class="price-old text-caption-01 cl-text-3">$59,99</span>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- slide 3 -->
                     <div class="swiper-slide">
                         <div class="card-product wow fadeInUp">
                             <div class="card-product_wrapper">
                                 <a href="product-detail.html" class="product-img">
                                     <img class="img-product" loading="lazy" width="330" height="440"
                                         src="{{ asset('frontend/assets/images/product/product-7.jpg') }}"
                                         alt="Product">
                                     <img class="img-hover" loading="lazy" width="330" height="440"
                                         src="{{ asset('frontend/assets/images/product/product-7_2.jpg') }}"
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
                                     Leather shopper bag with stitching
                                 </a>
                                 <div class="star-wrap d-flex align-items-center">
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                 </div>
                                 <div class="price-wrap">
                                     <span class="price-new text-primary fw-semibold">$22,99</span>
                                     <span class="price-old text-caption-01 cl-text-3">$39,99</span>
                                 </div>

                             </div>
                         </div>
                     </div>
                     <!-- slide 4 -->
                     <div class="swiper-slide">
                         <div class="card-product wow fadeInUp">
                             <div class="card-product_wrapper">
                                 <a href="product-detail.html" class="product-img">
                                     <img class="img-product" loading="lazy" width="330" height="440"
                                         src="{{ asset('frontend/assets/images/product/product-8.jpg') }}"
                                         alt="Product">
                                     <img class="img-hover" loading="lazy" width="330" height="440"
                                         src="{{ asset('frontend/assets/images/product/product-8_2.jpg') }}"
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
                                     Leather shopper bag with stitching
                                 </a>
                                 <div class="star-wrap d-flex align-items-center">
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                     <i class="icon icon-Star"></i>
                                 </div>
                                 <div class="price-wrap">
                                     <span class="price-new text-primary fw-semibold">$67,99</span>
                                     <span class="price-old text-caption-01 cl-text-3">$99,99</span>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
                 <div class="sw-dot-default tf-sw-pagination"></div>
             </div>
         </div>
     </section>
     <!-- /Top Pick -->

     <!-- Testimonial -->
     <section class="flat-spacing">
         <div class="container">
             <div class="sect-heading type-2 text-center wow fadeInUp">
                 <h3 class="s-title">
                     Customer Say!
                 </h3>
                 <p class="s-desc text-body-1 cl-text-2">
                     Our customers adore our products, and we constantly aim to delight them.
                 </p>
             </div>
             <div dir="ltr" class="swiper tf-swiper" data-preview="2" data-tablet="2" data-mobile-sm="1"
                 data-mobile="1" data-space-lg="60" data-space-md="30" data-space="15" data-pagination="1"
                 data-pagination-sm="2" data-pagination-md="2" data-pagination-lg="2">
                 <div class="swiper-wrapper">
                     <!-- slide 1 -->
                     <div class="swiper-slide">
                         <div class="testimonial-v01 style-1 style-def wow fadeInLeft">
                             <div class="tes-image">
                                 <img loading="lazy" width="285" height="380"
                                     src="{{ asset('frontend/assets/images/testimonial/tes-1.jpg') }}" alt="Image">
                             </div>
                             <div class="tes-content">
                                 <div class="star-wrap d-flex align-items-center">
                                     <i class="icon icon-Star-thin fs-24"></i>
                                     <i class="icon icon-Star-thin fs-24"></i>
                                     <i class="icon icon-Star-thin fs-24"></i>
                                     <i class="icon icon-Star-thin fs-24"></i>
                                     <i class="icon icon-Star-thin fs-24"></i>
                                 </div>
                                 <div class="tes_author">
                                     <p class="author-name h5">Emma Collins</p>
                                     <div class="br-line"></div>
                                     <div class="author-verified">
                                         <i class="icon icon-CheckCircle1"></i>
                                         <span class="cl-text-2">
                                             Verified Buyer
                                         </span>
                                     </div>
                                 </div>
                                 <p class="tes_text h6">
                                     “Totally obsessed with this outfit! The fit is perfect, the fabric feels
                                     premium,
                                     and I’ve been getting compliments non-stop. It instantly lifts my confidence —
                                     such
                                     a great find!”
                                 </p>
                                 <div class="tes_product">
                                     <div class="product-image">
                                         <img class="aspect-ratio-1 object-fit-cover" loading="lazy" width="60"
                                             height="60"
                                             src="{{ asset('frontend/assets/images/product/product-4.jpg') }}"
                                             alt="Image">
                                     </div>
                                     <div class="product-infor">
                                         <a href="product-detail.html" class="link fw-medium lh-24">
                                             High neck midi wool coat
                                         </a>
                                         <p class="prd_price fw-semibold text-primary">$29.99</p>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- slide 2 -->
                     <div class="swiper-slide">
                         <div class="testimonial-v01 style-1 style-def wow fadeInLeft" data-wow-delay="0.1s">
                             <div class="tes-image">
                                 <img loading="lazy" width="285" height="380"
                                     src="{{ asset('frontend/assets/images/testimonial/tes-2.jpg') }}" alt="Image">
                             </div>
                             <div class="tes-content">
                                 <div class="star-wrap d-flex align-items-center">
                                     <i class="icon icon-Star-thin fs-24"></i>
                                     <i class="icon icon-Star-thin fs-24"></i>
                                     <i class="icon icon-Star-thin fs-24"></i>
                                     <i class="icon icon-Star-thin fs-24"></i>
                                     <i class="icon icon-Star-thin fs-24"></i>
                                 </div>
                                 <div class="tes_author">
                                     <p class="author-name h5">Sophia Ramirez</p>
                                     <div class="br-line"></div>
                                     <div class="author-verified">
                                         <i class="icon icon-CheckCircle1"></i>
                                         <span class="cl-text-2">
                                             Verified Buyer
                                         </span>
                                     </div>
                                 </div>
                                 <p class="tes_text h6">
                                     “I’m amazed by how comfortable yet stylish this piece is. It pairs effortlessly
                                     with everything, and the quality really stands out. Definitely becoming my go-to
                                     for everyday looks!”
                                 </p>
                                 <div class="tes_product">
                                     <div class="product-image">
                                         <img class="aspect-ratio-1 object-fit-cover" loading="lazy" width="60"
                                             height="60"
                                             src="{{ asset('frontend/assets/images/product/product-6.jpg') }}"
                                             alt="Image">
                                     </div>
                                     <div class="product-infor">
                                         <a href="product-detail.html" class="link fw-medium lh-24">
                                             Square metallic frame sunglasses
                                         </a>
                                         <p class="prd_price fw-semibold text-primary">$29.99</p>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
                 <div class="sw-line-default style-2 tf-sw-pagination"></div>
             </div>
         </div>
     </section>
     <!-- /Testimonial -->

 @endsection

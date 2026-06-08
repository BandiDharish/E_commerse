@extends('layouts.frontend.app')
@section('title', 'Product Details')
@section('content')
    <!-- Page Tile Single -->
    <div class="section-page-title-single flat-spacing-3">

        <div class="container">

            <div class="main-page-title">

                <div class="breadcrumbs">

                    <a href="{{ route('pages.index') }}" class="text-caption-01 cl-text-3 link">

                        Home
                    </a>

                    <i class="icon icon-CaretRightThin cl-text-3"></i>

                    <a href="{{ route('products.shop-filter', $product->category->slug) }}"
                        class="text-caption-01 cl-text-3 link">

                        {{ $product->category->name }}
                    </a>

                    <i class="icon icon-CaretRightThin cl-text-3"></i>

                    <p class="text-caption-01">

                        {{ $product->name }}

                    </p>

                </div>

                <div class="nav-post-list">

                    <a href="#" class="link nav-post-item nav-post-prev">

                        <i class="icon icon-CaretLeft"></i>
                    </a>

                    <a href="{{ route('products.shop-filter', $product->category->slug) }}"
                        class="link nav-all-post nav-post-link">

                        <i class="icon icon-SquaresFour"></i>
                    </a>

                    <a href="#" class="link nav-post-item nav-post-next">

                        <i class="icon icon-CaretRightThin"></i>
                    </a>

                </div>

            </div>

        </div>

    </div>
    <!-- /Page Tile Single -->
    <!-- Product Single -->
    <section class="section-product-single tf-main-product section-image-zoom">
        <div class="container">
            <div class="row">


                <!-- Product Images -->
                <div class="col-md-6">
                    <div class="tf-product-media-wrap sticky-top">

                        <div class="product-thumbs-slider style-row row_left">

                            <!-- Thumbnail Slider -->
                            <div dir="ltr" class="swiper tf-product-media-thumbs other-image-zoom"
                                data-direction="vertical" data-preview="5" data-space="10">

                                <div class="swiper-wrapper">

                                    <!-- Main Thumbnail -->
                                    <div class="swiper-slide">
                                        <div class="item">
                                            <img loading="lazy" src="{{ asset('storage/' . $product->thumbnail) }}"
                                                alt="{{ $product->name }}">
                                        </div>
                                    </div>

                                    <!-- Gallery Images -->
                                    @foreach ($galleryImages as $image)
                                        <div class="swiper-slide">
                                            <div class="item">
                                                <img loading="lazy" src="{{ asset('storage/' . $image) }}"
                                                    alt="{{ $product->name }}">
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>

                            <!-- Main Images -->
                            <div class="flat-wrap-media-product">

                                <div dir="ltr" class="swiper tf-product-media-main" data-spacing="0">

                                    <div class="swiper-wrapper">

                                        <!-- Main Thumbnail -->
                                        <div class="swiper-slide">

                                            <div class="product-image-wrapper">

                                                <a href="{{ asset('storage/' . $product->thumbnail) }}" target="_blank"
                                                    class="item">

                                                    <img loading="lazy" class="tf-image-zoom"
                                                        src="{{ asset('storage/' . $product->thumbnail) }}"
                                                        alt="{{ $product->name }}">

                                                </a>

                                                <!-- Wishlist Button -->
                                                <div class="product-wishlist-btn">
                                                    @include('frontend.partials.wishlist-button')
                                                </div>

                                            </div>

                                        </div>

                                        <!-- Gallery Images -->
                                        @foreach ($galleryImages as $image)
                                            <div class="swiper-slide">

                                                <a href="{{ asset('storage/' . $image) }}" target="_blank" class="item">

                                                    <img loading="lazy" class="tf-image-zoom"
                                                        src="{{ asset('storage/' . $image) }}" alt="{{ $product->name }}">
                                                </a>

                                            </div>
                                        @endforeach

                                    </div>

                                    <!-- Navigation -->
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- Product Details -->
                <div class="col-md-6">

                    <div class="tf-product-info-wrap position-relative mt-md-0">

                        <div class="tf-product-info-list">

                            <div class="tf-product-info-heading">

                                <p class="product-infor-cate text-caption-01 mb-4">
                                    {{ $product->category->name }}
                                </p>

                                <h3 class="product-infor-name mb-12">
                                    {{ $product->name }}
                                </h3>

                                <div class="product-infor-price mb-12">

                                    <h4 class="price-on-sale" id="product-price" data-price="{{ $product->sale_price }}">

                                        ₹{{ $product->sale_price }}
                                    </h4>

                                    <div class="br-line type-vertical"></div>

                                    <p class="cl-text-3 text-decoration-line-through">
                                        ₹{{ $product->original_price }}
                                    </p>

                                </div>

                                <p class="product-infor-desc cl-text-2 mb-12">
                                    {{ $product->description }}
                                </p>

                                <div class="product-infor-reality lh-24">

                                    <span class="text-caption-01">
                                        Color :
                                        <strong>{{ $product->color }}</strong>
                                    </span>

                                    <br>

                                    <span class="text-caption-01">
                                        Weight :
                                        <strong>{{ $product->weight }}</strong>
                                    </span>

                                </div>

                            </div>

                            <div class="br-line"></div>

                            <!-- Quantity + Add To Cart -->
                            <div class="tf-product-total-quantity">

                                <p>Quantity:</p>

                                @auth
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">

                                        @csrf

                                        <div class="group-action">

                                            @include('frontend.partials.quantity-buttons', [
                                                'quantity' => 1,
                                                'stock' => $product->stock,
                                            ])

                                        </div>

                                        <!-- Add To Cart Button -->
                                        @if ($product->stock > 0)
                                            <button type="submit" class="btn btn-dark w-100 mt-3">

                                                Add To Cart

                                            </button>
                                        @else
                                            <button type="button" class="btn btn-secondary w-100 mt-3" disabled>

                                                Out Of Stock

                                            </button>
                                        @endif

                                    </form>
                                @else
                                    <button type="button" class="btn btn-dark w-100" data-bs-toggle="modal"
                                        data-bs-target="#loginModal">

                                        Add To Cart

                                    </button>

                                @endauth

                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>
    <div class="tf-sticky-btn-atc">
        <div class="container">
            <div class="tf-height-observer w-100 d-flex align-items-center">
                <div class="tf-sticky-atc-product d-flex align-items-center">
                    <div class="atc-product-side">
                        <div class="prd_img">
                            <img loading="lazy" width="60" height="80"
                                src="{{ asset('frontend/assets/images/product/single/detail-1_2.jpg') }}" alt="Image">
                        </div>
                        <div class="prd_info d-none d-lg-grid">
                            <p class="name__prd fw-medium lh-24">Lyocell wrap top</p>
                            <p class="distribute__prd text-caption-01 cl-text-3">Green, XS, Cotton</p>
                            <p class="price__prd fw-semibold">$79.00</p>
                        </div>
                    </div>
                </div>
                <div class="tf-sticky-atc-infos">
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="quantity" id="sticky-quantity-input" value="1">
                        <div class="tf-sticky-atc-variant-price">
                            <p class="title">Size:</p>
                            <div class="tf-select style-2">
                                <select>
                                    <option selected="selected">M</option>
                                    <option>S</option>
                                    <option>L</option>
                                    <option>XL</option>
                                </select>
                            </div>
                        </div>
                        <div class="tf-product-info-quantity">
                            <p class="title">Quantity:</p>
                            <div class="wg-quantity style-2">
                                <button class="btn-quantity btn-decrease" type="button">
                                    <i class="icon icon-minus"></i>
                                </button>
                                <input class="quantity-product" id="sticky-product-quantity" type="text"
                                    name="number" value="1" readonly>
                                <button class="btn-quantity btn-increase" type="button">
                                    <i class="icon icon-plus"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="tf-btn animate-btn btn-add-to-cart">
                            Add To Cart - $79.99
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Product Single -->
    <!-- Product Description -->
    <section class="section-product-description flat-spacing flat-animate-tab">
        <div class="container">
            <ul class="tab-btn-wrap-v1" role="tablist">
                <li class="nav-tab-item" role="presentation">
                    <a href="#description" data-bs-toggle="tab" class="tf-btn-tab active" role="tab">
                        <span class="h5 fw-medium">Description</span>
                    </a>
                </li>
                <li class="nav-tab-item" role="presentation">
                    <a href="#customer-reviews" data-bs-toggle="tab" class="tf-btn-tab" role="tab">
                        <span class="h5 fw-medium">Customer Reviews</span>
                    </a>
                </li>
                <li class="nav-tab-item" role="presentation">
                    <a href="#shipping-returns" data-bs-toggle="tab" class="tf-btn-tab" role="tab">
                        <span class="h5 fw-medium">Shipping & Returns</span>
                    </a>
                </li>
                <li class="nav-tab-item" role="presentation">
                    <a href="#return-policies" data-bs-toggle="tab" class="tf-btn-tab" role="tab">
                        <span class="h5 fw-medium">Return Policies</span>
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active show" id="description" role="tabpanel">
                    <div class="tab-content_desc tf-grid-layout md-col-2">
                        <div class="box-desc">
                            <h5 class="desc_title">Stretch Strap Top</h5>
                            <div class="desc_info">
                                <p class="cl-text-2">
                                    Nodding to retro styles, this Hyperbola T-shirt is defined by its
                                    off-the-shoulder design. It's spun from a green stretch cotton jersey and
                                    adorned with an embroidered.
                                </p>
                                <p class="cl-text-2">
                                    Thick knitted fabric. Short design. Straight design. Rounded neck.
                                    Sleeveless.
                                    Straps. Unclosed. Cable knit finish. Co-ord.
                                </p>
                            </div>
                        </div>
                        <div class="box-desc">
                            <h5 class="desc_title">Composition, Origin And Care Guidelines</h5>
                            <ul class="list">
                                <li class="cl-text-2">- Composition: 55% polyester, 30% acrylic, 13% polyamide,
                                    2% elastane</li>
                                <li class="cl-text-2">- Designed in Barcelona</li>
                                <li class="cl-text-2">- Origin</li>
                                <li class="cl-text-2">- Manufacture: USA</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="customer-reviews" role="tabpanel">
                    <div class="product-desc_review write-cancel-review-wrap">
                        <div class="box-rating mb-0">
                            <div class="rating-ratio">
                                <p class="text-display fw-medium">
                                    4.8
                                </p>
                                <div class="star-wrap normal d-flex align-items-center">
                                    <i class="icon icon-Star fs-24"></i>
                                    <i class="icon icon-Star fs-24"></i>
                                    <i class="icon icon-Star fs-24"></i>
                                    <i class="icon icon-Star fs-24"></i>
                                    <i class="icon icon-Star fs-24"></i>
                                </div>
                                <p class="rate-number">
                                    (1,968 Ratings)
                                </p>
                            </div>
                            <div class="rating-progress-list">
                                <div class="rate-progress-star fw-medium">
                                    <span class="number-star">5</span>
                                    <i class="icon icon-Star fs-20 cl-text-yellow"></i>
                                    <div class="progress" role="progressbar" aria-label="Basic example"
                                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width: 60%;"></div>
                                    </div>
                                    <span class="number-percent">60%</span>
                                </div>
                                <div class="rate-progress-star fw-medium">
                                    <span class="number-star">4</span>
                                    <i class="icon icon-Star fs-20 cl-text-yellow"></i>
                                    <div class="progress" role="progressbar" aria-label="Basic example"
                                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width: 20%;"></div>
                                    </div>
                                    <span class="number-percent">20%</span>
                                </div>
                                <div class="rate-progress-star fw-medium">
                                    <span class="number-star">3</span>
                                    <i class="icon icon-Star fs-20 cl-text-yellow"></i>
                                    <div class="progress" role="progressbar" aria-label="Basic example"
                                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width: 10%;"></div>
                                    </div>
                                    <span class="number-percent">10%</span>
                                </div>
                                <div class="rate-progress-star fw-medium">
                                    <span class="number-star">2</span>
                                    <i class="icon icon-Star fs-20 cl-text-yellow"></i>
                                    <div class="progress" role="progressbar" aria-label="Basic example"
                                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width: 7%;"></div>
                                    </div>
                                    <span class="number-percent">7%</span>
                                </div>
                                <div class="rate-progress-star fw-medium">
                                    <span class="number-star">1</span>
                                    <i class="icon icon-Star fs-20 cl-text-yellow"></i>
                                    <div class="progress" role="progressbar" aria-label="Basic example"
                                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width: 3%;"></div>
                                    </div>
                                    <span class="number-percent">3%</span>
                                </div>
                            </div>
                            <div>
                                <button type="button"
                                    class="action btn-comment-review btn-cancel-review tf-btn animate-btn">
                                    Cancel Review
                                </button>
                                <button type="button"
                                    class="action btn-comment-review btn-write-review tf-btn animate-btn">
                                    Write a review
                                </button>
                            </div>
                        </div>
                        <div class="box-comment cancel-review-wrap">
                            <div class="head">
                                <h4>03 Comments</h4>
                                <div class="sort-by">
                                    <span class="text-caption-01">Sort by:</span>
                                    <div class="select-wrap select-sort-comment">
                                        <select class="select-2">
                                            <option value="1" selected="">Most Recent</option>
                                            <option value="2">Last Week</option>
                                            <option value="3">Today</option>
                                        </select>
                                        <i class="icon icon-CaretDown"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="wg-comment">
                                <div class="comment-list">
                                    <div class="box-comment">
                                        <div class="comment_info">
                                            <div class="info_image">
                                                <img loading="lazy" width="60" height="60"
                                                    src="{{ asset('frontend/assets/images/avatar/avatar-2.jpg') }}"
                                                    alt="Image">
                                            </div>
                                            <div class="info_author">
                                                <p class="h6 author__name">
                                                    Top-tier cookware designed for performance
                                                </p>
                                                <p class="author_date text-caption-01 cl-text-3">
                                                    1 days ago
                                                </p>
                                            </div>
                                        </div>
                                        <p class="comment_text text-body-1">
                                            The set arrived quickly, and I was impressed with how sturdy and sleek
                                            the pieces feel. The non-stick ceramic surface is excellent, and it’s
                                            easy to clean.
                                        </p>
                                        <div class="comment_reply">
                                            <div class="comment_info">
                                                <div class="info_image">
                                                    <img loading="lazy" width="60" height="60"
                                                        src="{{ asset('frontend/assets/images/avatar/avatar-1.jpg') }}"
                                                        alt="Image">
                                                </div>
                                                <div class="info_author">
                                                    <p class="h6 author__name">
                                                        Reply from Amerce
                                                    </p>
                                                    <p class="author_date text-caption-01 cl-text-3">
                                                        1 days ago
                                                    </p>
                                                </div>
                                            </div>
                                            <p class="comment_text text-body-1">
                                                I bought this set as a gift. The craftsmanship is top-notch, and
                                                customer service was super helpful with my inquiries.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="box-comment">
                                        <div class="comment_info">
                                            <div class="info_image">
                                                <img loading="lazy" width="60" height="60"
                                                    src="{{ asset('frontend/assets/images/avatar/avatar-3.jpg') }}"
                                                    alt="Image">
                                            </div>
                                            <div class="info_author">
                                                <p class="h6 author__name">
                                                    Top-tier cookware designed for performance
                                                </p>
                                                <p class="author_date text-caption-01 cl-text-3">
                                                    1 days ago
                                                </p>
                                            </div>
                                        </div>
                                        <p class="comment_text text-body-1">
                                            Great experience overall! Easy checkout process, fast shipping, and the
                                            cookware was just as described.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-write-comment write-review-wrap">
                            <div class="head">
                                <h5>Write a review:</h5>
                                <div class="star-wrap rate-click d-flex align-items-center">
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                    <i class="icon icon-Star"></i>
                                </div>
                            </div>
                            <form class="form-rating">
                                <div class="form-content mb-24">
                                    <div class="tf-grid-layout md-col-2">
                                        <div class="tf-grid-layout">
                                            <fieldset class="tf-field">
                                                <label for="review" class="tf-lable fw-medium">Review Title</label>
                                                <input type="text" id="review"
                                                    placeholder="Give your review a title" required="">
                                            </fieldset>
                                            <fieldset class="tf-field">
                                                <label for="email" class="tf-lable fw-medium">Your Email <span
                                                        class="text-primary">*</span></label>
                                                <input type="email" id="email" placeholder="Your email (private)"
                                                    required="">
                                            </fieldset>
                                            <fieldset class="tf-field">
                                                <label for="name" class="tf-lable fw-medium">Your Name <span
                                                        class="text-primary">*</span></label>
                                                <input type="text" id="name" placeholder="You Name (Public)"
                                                    required="">
                                            </fieldset>
                                        </div>
                                        <fieldset class="tf-field d-flex flex-column">
                                            <label for="name" class="tf-lable fw-medium">Review</label>
                                            <textarea name="message" id="message" placeholder="Write your comment here" class="h-md-100"></textarea>
                                        </fieldset>
                                    </div>
                                    <div class="checkbox-wrap">
                                        <input class="tf-check" type="checkbox" id="save">
                                        <label for="save" class="cl-text-2">
                                            Save my name, email, and website in this browser for the next time I
                                            comment.
                                        </label>
                                    </div>
                                </div>
                                <button type="submit" class="tf-btn animate-btn">
                                    Submit Review
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="shipping-returns" role="tabpanel">
                    <div class="tab-content_desc desc-2 tf-grid-layout sm-col-2 xl-col-4">
                        <div class="box-desc">
                            <h5 class="desc_title">We've got your back</h5>
                            <div class="desc_info">
                                <p class="cl-text-2">
                                    Free returns within 14 days (excludes final sale and made-to-order items,
                                    face masks and certain products containing hazardous or flammable materials,
                                    such as fragrances and aerosols)
                                </p>
                            </div>
                        </div>
                        <div class="box-desc">
                            <h5 class="desc_title">Import duties information</h5>
                            <div class="desc_info">
                                <p class="cl-text-2">
                                    Delivery duties are included in the item price when shipping to all EU
                                    countries (excluding the Canary Islands), plus The United Kingdom, USA,
                                    Canada, China Mainland, Australia, New Zealand.
                                </p>
                            </div>
                        </div>
                        <div class="box-desc">
                            <h5 class="desc_title">Estimated delivery</h5>
                            <ul class="list">
                                <li class="cl-text-2">- Express: May 10 - May 17</li>
                                <li class="cl-text-2">- Sending from USA</li>
                            </ul>
                        </div>
                        <div class="box-desc">
                            <h5 class="desc_title">More information?</h5>
                            <ul class="list">
                                <li class="cl-text-2">- Orders & delivery</li>
                                <li class="cl-text-2">- Duties & taxes</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="return-policies" role="tabpanel">
                    <div class="tab-content_desc desc-3 d-grid">
                        <div class="box-desc">
                            <h5 class="desc_title">Return Policies</h5>
                            <p class="desc_info cl-text-2">
                                At Amerce, we stand behind the quality of our products. If you're not completely
                                satisfied with your purchase, we offer hassle-free returns within 30 days of
                                delivery.
                            </p>
                        </div>
                        <div class="box-desc">
                            <h5 class="desc_title">Return Policies</h5>
                            <ul class="list">
                                <li class="cl-text-2">- Exchange your item for a different size, color, or style, or
                                    receive a full refund.</li>
                                <li class="cl-text-2">- All returned items must be unworn, in their original
                                    packaging, and with tags attached.</li>
                            </ul>
                        </div>
                        <div class="box-desc">
                            <h5 class="desc_title">Return Policies</h5>
                            <ul class="list">
                                <li class="cl-text-2">
                                    - Initiate your return online or contact our customer service team for
                                    assistance.
                                </li>
                                <li class="cl-text-2">
                                    - Pack your item securely and include the original packing slip.
                                </li>
                                <li class="cl-text-2">
                                    - Ship your return back to us using our prepaid shipping label.
                                </li>
                                <li class="cl-text-2">
                                    - Once received, your refund will be processed promptly.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Product Description -->
    <!-- Relate Product -->
    <div class="flat-spacing flat-animate-tab pt-0">
        <div class="container">
            <ul class="tab-btn-wrap-v1 style-2 justify-content-sm-center" role="tablist">
                <li class="nav-tab-item" role="presentation">
                    <a href="#related" data-bs-toggle="tab" class="tf-btn-tab active" role="tab">
                        <span class="h4 fw-medium">Related Products</span>
                    </a>
                </li>
                <li class="nav-tab-item" role="presentation">
                    <a href="#recently" data-bs-toggle="tab" class="tf-btn-tab" role="tab">
                        <span class="h4 fw-medium">Recently Viewed</span>
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active show" id="related" role="tabpanel">
                    <div dir="ltr" class="swiper tf-swiper wrap-sw-over" data-preview="4" data-tablet="3"
                        data-mobile-sm="2" data-mobile="2" data-space-lg="30" data-space-md="20" data-space="10"
                        data-pagination="2" data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
                        <div class="swiper-wrapper">
                            <!-- slide 1 -->
                            <div class="swiper-slide">
                                <div class="card-product">
                                    <div class="card-product_wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="img-product" loading="lazy" width="330" height="440"
                                                src="{{ asset('frontend/assets/images/product/product-1.jpg') }}"
                                                alt="Product">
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
                                            <a href="#quickAdd" data-bs-toggle="modal"
                                                class="tf-btn btn-white small  w-100">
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
                                        <a href="product-detail.html"
                                            class="name-product lh-24 fw-medium link-underline-text">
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
                                                src="{{ asset('frontend/assets/images/product/product-2.jpg') }}"
                                                alt="Product">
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
                                            <a href="#quickAdd" data-bs-toggle="modal"
                                                class="tf-btn btn-white small  w-100">
                                                Quick Add

                                            </a>
                                        </div>
                                    </div>
                                    <div class="card-product_info">
                                        <a href="product-detail.html"
                                            class="name-product lh-24 fw-medium link-underline-text">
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
                                <div class="card-product">
                                    <div class="card-product_wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="img-product" loading="lazy" width="330" height="440"
                                                src="{{ asset('frontend/assets/images/product/product-3.jpg') }}"
                                                alt="Product">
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
                                            <a href="#quickAdd" data-bs-toggle="modal"
                                                class="tf-btn btn-white small  w-100">
                                                Quick Add

                                            </a>
                                        </div>
                                    </div>
                                    <div class="card-product_info">
                                        <a href="product-detail.html"
                                            class="name-product lh-24 fw-medium link-underline-text">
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
                                                src="{{ asset('frontend/assets/images/product/product-4.jpg') }}"
                                                alt="Product">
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
                                            <a href="#quickAdd" data-bs-toggle="modal"
                                                class="tf-btn btn-white small  w-100">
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
                                        <a href="product-detail.html"
                                            class="name-product lh-24 fw-medium link-underline-text">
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
                                                <img src="{{ asset('frontend/assets/images/product/product-4.jpg') }}"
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
                <div class="tab-pane" id="recently" role="tabpanel">
                    <div dir="ltr" class="swiper tf-swiper wrap-sw-over" data-preview="4" data-tablet="3"
                        data-mobile-sm="2" data-mobile="2" data-space-lg="30" data-space-md="20" data-space="10"
                        data-pagination="2" data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
                        <div class="swiper-wrapper">
                            <!-- slide 3 -->
                            <div class="swiper-slide">
                                <div class="card-product">
                                    <div class="card-product_wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="img-product" loading="lazy" width="330" height="440"
                                                src="{{ asset('frontend/assets/images/product/product-3.jpg') }}"
                                                alt="Product">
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
                                            <a href="#quickAdd" data-bs-toggle="modal"
                                                class="tf-btn btn-white small  w-100">
                                                Quick Add

                                            </a>
                                        </div>
                                    </div>
                                    <div class="card-product_info">
                                        <a href="product-detail.html"
                                            class="name-product lh-24 fw-medium link-underline-text">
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
                                                src="{{ asset('frontend/assets/images/product/product-4.jpg') }}"
                                                alt="Product">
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
                                            <a href="#quickAdd" data-bs-toggle="modal"
                                                class="tf-btn btn-white small  w-100">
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
                                        <a href="product-detail.html"
                                            class="name-product lh-24 fw-medium link-underline-text">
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
                                                <img src="{{ asset('frontend/assets/images/product/product-4.jpg') }}"
                                                    data-src="{{ asset('frontend/assets/images/product/product-4.jpg') }}"
                                                    alt="Image">
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- slide 1 -->
                            <div class="swiper-slide">
                                <div class="card-product">
                                    <div class="card-product_wrapper">
                                        <a href="product-detail.html" class="product-img">
                                            <img class="img-product" loading="lazy" width="330" height="440"
                                                src="{{ asset('frontend/assets/images/product/product-1.jpg') }}"
                                                alt="Product">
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
                                            <a href="#quickAdd" data-bs-toggle="modal"
                                                class="tf-btn btn-white small  w-100">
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
                                        <a href="product-detail.html"
                                            class="name-product lh-24 fw-medium link-underline-text">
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
                                                src="{{ asset('frontend/assets/images/product/product-2.jpg') }}"
                                                alt="Product">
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
                                            <a href="#quickAdd" data-bs-toggle="modal"
                                                class="tf-btn btn-white small  w-100">
                                                Quick Add

                                            </a>
                                        </div>
                                    </div>
                                    <div class="card-product_info">
                                        <a href="product-detail.html"
                                            class="name-product lh-24 fw-medium link-underline-text">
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
                        </div>
                        <div class="sw-line-default style-2 tf-sw-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Relate Product -->
    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {

                const minusBtn =
                    document.querySelector(
                        '.btn-decrease'
                    );

                const plusBtn =
                    document.querySelector(
                        '.btn-increase'
                    );

                const qtyInput =
                    document.getElementById(
                        'product-quantity'
                    );

                const maxStock =
                    parseInt(
                        qtyInput.dataset.stock
                    );

                /**
                 * Increase
                 */
                plusBtn?.addEventListener(
                    'click',
                    function() {

                        let qty =
                            parseInt(
                                qtyInput.value
                            );

                        if (qty < maxStock) {

                            qtyInput.value =
                                qty + 1;
                        }

                        /**
                         * Disable +
                         */
                        if (
                            parseInt(qtyInput.value) >=
                            maxStock
                        ) {

                            plusBtn.disabled =
                                true;
                        }

                        minusBtn.disabled =
                            false;
                    }
                );

                /**
                 * Decrease
                 */
                minusBtn?.addEventListener(
                    'click',
                    function() {

                        let qty =
                            parseInt(
                                qtyInput.value
                            );

                        if (qty > 1) {

                            qtyInput.value =
                                qty - 1;
                        }

                        /**
                         * Enable +
                         */
                        if (
                            parseInt(qtyInput.value) <
                            maxStock
                        ) {

                            plusBtn.disabled =
                                false;
                        }

                        if (
                            parseInt(qtyInput.value) <=
                            1
                        ) {

                            minusBtn.disabled =
                                true;
                        }
                    }
                );

                /**
                 * Initial State
                 */
                minusBtn.disabled = true;

                if (maxStock <= 1) {

                    plusBtn.disabled = true;
                }
            }
        );
    </script>
@endsection

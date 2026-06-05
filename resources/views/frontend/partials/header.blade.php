   <!-- Scroll Top -->
   <button id="goTop">
       <span class="border-progress"></span>
       <span class="ic-wrap">
           <span class="icon icon-CaretTopThin"></span>
       </span>
   </button>
   <!-- /Scroll Top -->

   <!-- Preload -->
   <div class="preload preload-container" id="preload">
       <div class="preload-logo">
           <div class="spinner"></div>
       </div>
   </div>
   <!-- /Preload -->
   <main id="wrapper">
       <!-- Topbar -->
       <div class="tf-topbar bg-dark tf-btn-swiper-main">
           <div class="container">
               <div class="row align-items-center">
                   <div class="col-sm-1 ms-auto d-none d-sm-block">
                       <div class="nav-prev-swiper d-flex text-white link justify-content-end">
                           <i class="icon icon-CaretLeft fs-20"></i>
                       </div>
                   </div>
                   <div class="col-sm-10 col-md-8 col-lg-6">
                       <div class="text-center">
                           <div dir="ltr" class="swiper tf-swiper" data-auto="true" data-loop="true"
                               data-speed="1500" data-delay="1500">
                               <div class="swiper-wrapper">
                                   <!-- slide 1 -->
                                   <div class="swiper-slide">
                                       <div class="d-flex align-items-center justify-content-center gap-8">
                                           <i class="icon icon-SealPercent text-primary fs-20"></i>
                                           <p class="text-white text-start text-line-clamp-1">
                                               Midseason Sale: 20% Off - Auto Applied at
                                               Checkout - Limited Time Only
                                           </p>
                                       </div>
                                   </div>
                                   <!-- slide 2 -->
                                   <div class="swiper-slide">
                                       <p class="text-white text-line-clamp-1">
                                           20% Off - Auto Applied at Checkout - Limited Time Only
                                       </p>
                                   </div>
                               </div>
                           </div>
                       </div>
                   </div>
                   <div class="col-sm-1 me-auto d-none d-sm-block">
                       <div class="nav-next-swiper d-flex text-white link">
                           <i class="icon icon-CaretRightThin fs-20"></i>
                       </div>
                   </div>
               </div>
           </div>
       </div>
       <!-- /Topbar -->
       <!-- Header -->
       <header class="tf-header header-s2 scr-box-shadow">
           <div class="container-full">
               <div class="header-inner">
                   <div class="box-open-menu-mobile d-xl-none">
                       <a href="#mobileMenu" data-bs-toggle="offcanvas" class="btn-open-menu">
                           <i class="icon icon-List"></i>
                       </a>
                   </div>
                   <div class="header-left d-none d-xl-block">
                       <nav class="box-navigation">
                           <ul class="box-nav-menu">
                               <li class="menu-item position-relative">
                                   <a href="{{ route('pages.index') }}" class="item-link">
                                       <span class="text cus-text">
                                           Home
                                       </span>

                                   </a>

                               </li>
                               <li class="menu-item">
                                   <a href="{{ route('products.collection') }}" class="item-link">
                                       <span class="text cus-text">
                                           Shop
                                       </span>

                                   </a>

                               </li>
                               <li class="menu-item">
                                   <a href="{{ route('products.collection') }}" class="item-link">
                                       <span class="text cus-text">
                                           Product
                                       </span>

                                   </a>

                               </li>
                               <li class="menu-item position-relative">
                                   <a href="#" class="item-link">
                                       <span class="text cus-text">
                                           Pages
                                       </span>
                                       <i class="icon icon-CaretDown"></i>
                                   </a>
                                   <div class="sub-menu mega-menu-item">
                                       <ul class="sub-menu_list">
                                           <li>
                                               <a href="{{ route('about') }}" class="sub-menu_link has-text">
                                                   <span class="cus-text">
                                                       About Us
                                                   </span>
                                               </a>
                                           </li>
                                           <li>
                                               <a href="{{ route('info.contact') }}" class="sub-menu_link has-text">
                                                   <span class="cus-text">
                                                       Contact Us
                                                   </span>
                                               </a>
                                           </li>
                                           <li>
                                               <a href="our-store.html" class="sub-menu_link has-text">
                                                   <span class="cus-text">
                                                       Our Store
                                                   </span>
                                               </a>
                                           </li>
                                           <li>
                                               <a href="{{ route('orders.invoice') }}" class="sub-menu_link has-text">
                                                   <span class="cus-text">
                                                       Invoice
                                                   </span>
                                               </a>
                                           </li>
                                           <li>
                                               <a href="{{ route('products.compare') }}" class="sub-menu_link has-text">
                                                   <span class="cus-text">
                                                       Compare
                                                   </span>
                                               </a>
                                           </li>
                                           <li class="has-menu-lv2">
                                               <a href="{{ route('account.account-page') }}"
                                                   class="menu-heading-lv2 sub-menu_link has-text">
                                                   <span class="cus-text">
                                                       My Account
                                                   </span>
                                               </a>
                                           </li>
                                           <li>
                                               <a href="{{ route('info.before-you-leave') }}"
                                                   class="sub-menu_link has-text">
                                                   <span class="cus-text">
                                                       Before You Leave
                                                   </span>
                                               </a>
                                           </li>
                                           <li>
                                               <a href="{{ route('orders.thankyou') }}"
                                                   class="sub-menu_link has-text">
                                                   <span class="cus-text">
                                                       Thank You
                                                   </span>
                                               </a>
                                           </li>
                                       </ul>
                                   </div>
                               </li>
                           </ul>
                       </nav>
                   </div>
                   <div class="header-center ">
                       <a href="{{ route('pages.index') }}" class="logo-site">
                           <img loading="lazy" width="150" height="30"
                               src=" {{ asset('frontend/assets/images/logo/logo.svg') }}" alt="Image">
                       </a>
                   </div>
                   <div class="header-right">
                       <div class="tf-list list-currenci d-none d-xxl-flex">
                           <div class="tf-currencies">
                               <select class="tf-dropdown-select style-default type-currencies">
                                   <option selected
                                       data-thumbnail="{{ asset('frontend/assets/images/country/us.png') }}">United
                                       States (USD $)</option>
                                   <option data-thumbnail="{{ asset('frontend/assets/images/country/vn.png') }}">Viet
                                       Nam (VND ₫)</option>
                               </select>
                           </div>
                           <div class="tf-languages">
                               <select class="tf-dropdown-select style-default type-languages">
                                   <option>English</option>
                                   <option>العربية</option>
                                   <option>简体中文</option>
                                   <option>اردو</option>
                               </select>
                           </div>
                       </div>
                       <div class="br-line type-vertical d-none d-xxl-flex"></div>
                       <ul class="nav-icon-list">
                           <li class="d-none d-sm-block">
                               <a href="#search" data-bs-toggle="modal" class="nav-icon-item link">
                                   <i class="icon icon-MagnifyingGlass"></i>
                               </a>
                           </li>
                           <li class="menu-item position-relative">

                               @auth

                                   <a href="#" class="item-link">

                                       <i class="icon icon-User"></i>

                                       <span class="text cus-text">
                                           {{ auth()->user()->name }}
                                       </span>

                                       <!-- rotate only this icon -->
                                       <i class="icon icon-CaretDown rotate-icon"></i>

                                   </a>

                                   <div class="sub-menu mega-menu-item" style="min-width:220px; right:0; left:auto;">

                                       <ul class="sub-menu_list">

                                           <li>
                                               <a href="{{ route('account.account-page') }}"
                                                   class="sub-menu_link has-text">
                                                   <span class="cus-text">
                                                       Dashboard
                                                   </span>
                                               </a>
                                           </li>

                                           <li>
                                               <a href="{{ route('account.account-orders') }}"
                                                   class="sub-menu_link has-text">
                                                   <span class="cus-text">
                                                       My Orders
                                                   </span>
                                               </a>
                                           </li>

                                           <li>
                                               <form action="{{ route('logout') }}" method="POST">
                                                   @csrf

                                                   <button type="submit"
                                                       class="sub-menu_link has-text border-0 bg-transparent w-100 text-start">

                                                       <span class="cus-text text-danger">
                                                           Logout
                                                       </span>
                                                   </button>
                                               </form>
                                           </li>

                                       </ul>

                                   </div>
                               @else
                                   <a href="{{ route('login') }}"
                                       class="nav-icon-item link d-flex flex-column align-items-center">

                                       <i class="icon icon-User"></i>
                                       <span>Login</span>

                                   </a>

                               @endauth

                           </li>

                           <li class="d-none d-sm-block position-relative">
                               <a href="{{ route('cart.wishlist') }}" class="box-icon">

                                   <i class="icon icon-Heart"></i>

                                   <span class="wishlist-count" id="wishlist-count">
                                       {{ $wishlistCount }}
                                   </span>

                               </a>
                           </li>

                           <li>
                               <a href="{{ route('cart.viewcart') }}" class="nav-icon-item link shop-cart">

                                   <i class="icon icon-Handbag"></i>

                                   <span class="count">
                                       {{ \App\Models\Cart::where('user_id', auth()->id())->count() }}
                                   </span>

                               </a>
                           </li>
                       </ul>
                   </div>
               </div>
           </div>
       </header>

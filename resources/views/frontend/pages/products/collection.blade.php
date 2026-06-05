@extends('layouts.frontend.app')
@section('title', 'Collection')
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
                        All Categories
                    </p>

                </div>

                <h3>
                    All Categories
                </h3>

                <p class="text-body-1 cl-text-2">
                    Step into our all categories, where elegance meets confidence in styles that
                    <br class="d-none d-lg-block">
                    empower and inspire every moment.
                </p>

            </div>

        </div>
    </section>
    <!-- /Page Title -->


    <!-- Collection -->
    <div class="flat-spacing">

        <div class="container">

           <div class="tf-grid-layout ssm-col-2 md-col-3 xl-col-3 gap-lg-30">

                @forelse($categories as $category)
                    <div class="category-v03 style-2 hover-img4">

                        <a href="{{ route('products.shop-filter', $category->slug) }}" class="cate-image img-style4">

                            <img loading="lazy" width="330" height="440"
                                src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}">

                        </a>

                        <div class="cate-content text-center">

                            <a href="{{ route('products.shop-filter', $category->slug) }}" class="cate_name h5 fw-medium">

                                {{ $category->name }}

                                <i class="icon icon-ArrowUpRight1"></i>

                            </a>

                        </div>

                    </div>

                @empty

                    <div class="col-12 text-center">

                        <h5>No Categories Found</h5>

                    </div>
                @endforelse

                <!-- Pagination -->
                <div class="wd-full">

                    <div class="tf-page-pagination justify-content-center">

                        {{-- If using paginate() --}}
                        {{ $categories->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>
    <!-- /Collection -->
@endsection

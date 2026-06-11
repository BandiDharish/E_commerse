<div class="sidebar">

    <!-- Logo -->
    <div class="sidebar-logo text-center">
        <div class="logo-icon">
            <i class="bi bi-shop-window"></i>
        </div>

        <h4 class="fw-bold mt-3 mb-1">
            Ecommerce Admin
        </h4>

        <small class="text-muted">
            Management Panel
        </small>
    </div>


    <!-- Dashboard -->
    <a href="{{ route('dashboard.index') }}"
        class="sidebar-item {{ request()->routeIs('dashboard.index') ? 'active-sidebar' : '' }}">

        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>


    <!-- Categories -->
    <a href="{{ route('category.create') }}"
        class="sidebar-item {{ request()->routeIs('category.create') ? 'active-sidebar' : '' }}">

        <i class="bi bi-plus-circle"></i>
        <span>Add Category</span>
    </a>

    <a href="{{ route('category.index') }}"
        class="sidebar-item {{ request()->routeIs('category.index') ? 'active-sidebar' : '' }}">

        <i class="bi bi-grid-fill"></i>
        <span>Category List</span>
    </a>


    <!-- Products -->
    <a href="{{ route('product.create') }}"
        class="sidebar-item {{ request()->routeIs('product.create') ? 'active-sidebar' : '' }}">

        <i class="bi bi-plus-square"></i>
        <span>Add Product</span>
    </a>

    <a href="{{ route('product.index') }}"
        class="sidebar-item {{ request()->routeIs('product.index') ? 'active-sidebar' : '' }}">

        <i class="bi bi-box-seam-fill"></i>
        <span>Product List</span>
    </a>


    <!-- Orders -->
    <a href="{{ route('orders.index') }}"
        class="sidebar-item {{ request()->routeIs('orders.index') ? 'active-sidebar' : '' }}">

        <i class="bi bi-bag-check-fill"></i>
        <span>Order List</span>
    </a>


    <!-- Address -->
    <a href="#"
        class="sidebar-item">

        <i class="bi bi-geo-alt-fill"></i>
        <span>Address List</span>
    </a>


    <!-- Wishlist -->
    <a href="#"
        class="sidebar-item">

        <i class="bi bi-heart-fill"></i>
        <span>Wishlist Items</span>
    </a>


    <!-- Cart -->
    <a href="#"
        class="sidebar-item">

        <i class="bi bi-cart-fill"></i>
        <span>Cart Items</span>
    </a>

</div>
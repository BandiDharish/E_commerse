<div class="sidebar">

    <h3 class="text-center py-3 border-bottom">
        Admin Panel
    </h3>

    <!-- Dashboard -->
    <a href="{{ route('dashboard.index') }}">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>


    <!-- Category -->
    <a class="d-flex justify-content-between align-items-center"
        data-bs-toggle="collapse"
        href="#categoryMenu"
        role="button">

        <span>
            <i class="bi bi-grid"></i>
            Category
        </span>

        <i class="bi bi-chevron-down"></i>
    </a>

    <div class="collapse ps-3" id="categoryMenu">

        <a href="{{ route('category.create') }}"
            class="d-block py-2">
            Add Category
        </a>

        <a href="{{ route('category.index') }}"
            class="d-block py-2">
            Category List
        </a>

    </div>


    <!-- Product -->
    <a class="d-flex justify-content-between align-items-center"
        data-bs-toggle="collapse"
        href="#productMenu"
        role="button">

        <span>
            <i class="bi bi-box"></i>
            Product
        </span>

        <i class="bi bi-chevron-down"></i>
    </a>

    <div class="collapse ps-3" id="productMenu">

        <a href="{{ route('product.create') }}"
            class="d-block py-2">
            Add Product
        </a>

        <a href="{{ route('product.index') }}"
            class="d-block py-2">
            Product List
        </a>

    </div>


    <!-- Orders -->
    <a class="d-flex justify-content-between align-items-center"
        data-bs-toggle="collapse"
        href="#orderMenu"
        role="button">

        <span>
            <i class="bi bi-bag-check"></i>
            Orders
        </span>

        <i class="bi bi-chevron-down"></i>
    </a>

    <div class="collapse ps-3" id="orderMenu">

        <a href="{{ route('orders.index') }}"
            class="d-block py-2">
            Order List
        </a>

    </div>


    <!-- Addresses -->
    <a class="d-flex justify-content-between align-items-center"
        data-bs-toggle="collapse"
        href="#addressMenu"
        role="button">

        <span>
            <i class="bi bi-geo-alt"></i>
            Addresses
        </span>

        <i class="bi bi-chevron-down"></i>
    </a>

    <div class="collapse ps-3" id="addressMenu">

        <a href="#"
            class="d-block py-2">
            Address List
        </a>

    </div>


    <!-- Wishlist -->
    <a class="d-flex justify-content-between align-items-center"
        data-bs-toggle="collapse"
        href="#wishlistMenu"
        role="button">

        <span>
            <i class="bi bi-heart"></i>
            Wishlist
        </span>

        <i class="bi bi-chevron-down"></i>
    </a>

    <div class="collapse ps-3" id="wishlistMenu">

        <a href="#"
            class="d-block py-2">
            Wishlist Items
        </a>

    </div>


    <!-- Cart -->
    <a class="d-flex justify-content-between align-items-center"
        data-bs-toggle="collapse"
        href="#cartMenu"
        role="button">

        <span>
            <i class="bi bi-cart"></i>
            Cart
        </span>

        <i class="bi bi-chevron-down"></i>
    </a>

    <div class="collapse ps-3" id="cartMenu">

        <a href="#"
            class="d-block py-2">
            Cart Items
        </a>

    </div>

</div>
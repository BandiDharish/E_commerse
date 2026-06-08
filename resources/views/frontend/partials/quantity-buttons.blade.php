
<div class="quantity-wrapper">

    <div class="wg-quantity">

        <!-- Minus -->
        <button type="button" class="btn-quantity minus-quantity">
            <i class="icon icon-minus"></i>
        </button>

        <!-- Quantity -->
        <input
            class="quantity-product"
            type="text"
            name="quantity"
            value="{{ $quantity }}"
            readonly
            data-stock="{{ $stock }}"
        >

        <!-- Plus -->
        <button
            type="button"
            class="btn-quantity plus-quantity
            {{ $quantity >= $stock ? 'disabled-btn' : '' }}"
            {{ $quantity >= $stock ? 'disabled' : '' }}
        >
            <i class="icon icon-plus"></i>
        </button>

    </div>

    <!-- Low Stock -->
    @if ($stock > 0 && $stock <= 5)
        <small class="low-stock-message text-warning d-block mt-2">
            Only {{ $stock }} products left
        </small>
    @endif

    <!-- Out Of Stock -->
    <small class="stock-message text-danger d-none mt-2">
    </small>

</div>


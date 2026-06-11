<li class="wishlist">

    <a href="{{ route('wishlist.toggle', $product->id) }}"
       class="btn-wishlist hover-tooltip tooltip-left box-icon">

        @if($product->isWishlisted ?? false)

            <i class="fas fa-heart text-danger"></i>

        @else

            <i class="far fa-heart"></i>

        @endif

        <span class="tooltip">

            {{ ($product->isWishlisted ?? false)
                ? 'Remove Wishlist'
                : 'Add to Wishlist' }}

        </span>

    </a>

</li>
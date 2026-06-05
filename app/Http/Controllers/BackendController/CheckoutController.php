<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /**
     * Checkout Page
     */
    public function index()
    {
        // Saved addresses
        $addresses = Address::where('user_id',Auth::id() )->latest()->get();

        // Cart items
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        // Shipping price
        $shipping = 100;

        // Discount
        $discount = 0;

        // Subtotal
        $subtotal = 0;

        foreach ($cartItems as $item) {

            if ($item->product) {

                $subtotal +=
                    $item->product->sale_price
                    *
                    $item->quantity;

                $discount +=
                    (
                        $item->product->original_price
                        -
                        $item->product->sale_price
                    )
                    *
                    $item->quantity;
            }
        }

        // Grand total
        $grandTotal =
            $subtotal
            +
            $shipping
            -
            $discount;

        return view(
            'frontend.pages.cart.checkout',
            compact(
                'addresses',
                'cartItems',
                'shipping',
                'discount',
                'subtotal',
                'grandTotal'
                
            )
        );
    }
}
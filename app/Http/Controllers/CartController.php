<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Add product to cart
     */
    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $quantity = (int) $request->quantity ?: 1;

        $cart = Cart::where('user_id', Auth::id())->where('product_id', $id)->first();

        if ($cart) {

            $cart->quantity += $quantity;

            $cart->save();
        } else {

            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->route('cart.viewcart')->with('success', 'Product added to cart');
    }

    /**
     * View cart
     */
    public function viewCart()
    {
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();

        return view('frontend.pages.cart.viewcart', compact('cartItems'));
    }

    /**
     * Remove cart item
     */
    public function removeCart($id)
    {
        Cart::where('id', $id)->where('user_id', Auth::id())->delete();

        return redirect()->back()->with('success', 'Product removed from cart');
    }

    /**
     * Update quantity
     */
    public function updateCart(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = Cart::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $cart->update([
            'quantity' => $request->quantity
        ]);

        return response()->json([
            'success' => true,
            'quantity' => $cart->quantity,
            'total' => $cart->product->sale_price * $cart->quantity
        ]);
    }
}
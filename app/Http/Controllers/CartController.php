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

        /**
         * Product Out Of Stock
         */
        if ($product->stock <= 0) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Out of stock'
                );
        }

        /**
         * LOGGED USER
         */
        if (Auth::check()) {

            $cart = Cart::where(
                'user_id',
                Auth::id()
            )
            ->where(
                'product_id',
                $id
            )
            ->first();

            $existingQty =
                $cart
                ? $cart->quantity
                : 0;

            $newQty =
                $existingQty +
                $quantity;

            /**
             * Stock Validation
             */
            if (
                $newQty >
                $product->stock
            ) {

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        "Only {$product->stock} items available in stock"
                    );
            }

            if ($cart) {

                $cart->quantity +=
                    $quantity;

                $cart->save();

            } else {

                Cart::create([

                    'user_id' =>
                        Auth::id(),

                    'product_id' =>
                        $product->id,

                    'quantity' =>
                        $quantity,
                ]);
            }

        } else {

            /**
             * GUEST USER → SESSION CART
             */
            $cart =
                session()->get(
                    'cart',
                    []
                );

            $existingQty =
                isset($cart[$id])
                ? $cart[$id]['quantity']
                : 0;

            $newQty =
                $existingQty +
                $quantity;

            /**
             * Stock Validation
             */
            if (
                $newQty >
                $product->stock
            ) {

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        "Only {$product->stock} items available in stock"
                    );
            }

            if (
                isset($cart[$id])
            ) {

                $cart[$id]['quantity'] +=
                    $quantity;

            } else {

                $cart[$id] = [

                    'product_id' =>
                        $product->id,

                    'name' =>
                        $product->name,

                    'price' =>
                        $product->sale_price,

                    'image' =>
                        $product->thumbnail,

                    'quantity' =>
                        $quantity,
                ];
            }

            session()->put(
                'cart',
                $cart
            );
        }

        return redirect()
            ->route(
                'cart.viewcart'
            )
            ->with(
                'success',
                'Product added to cart'
            );
    }

    /**
     * View Cart
     */
    public function viewCart()
    {
        /**
         * Logged User Cart
         */
        if (Auth::check()) {

            $cartItems = Cart::with(
                'product'
            )
            ->where(
                'user_id',
                Auth::id()
            )
            ->get();

        } else {

            /**
             * Guest Session Cart
             */
            $sessionCart =
                session()->get(
                    'cart',
                    []
                );

            $cartItems =
                collect(
                    $sessionCart
                )->map(
                    function ($item) {

                        return (object)[

                            'id' =>
                                $item[
                                    'product_id'
                                ],

                            'quantity' =>
                                $item[
                                    'quantity'
                                ],

                            'product' =>
                                Product::find(
                                    $item[
                                        'product_id'
                                    ]
                                )
                        ];
                    }
                );
        }

        return view(
            'frontend.pages.cart.viewcart',
            compact(
                'cartItems'
            )
        );
    }

    /**
     * Remove Cart Item
     */
    public function removeCart($id)
    {
        if (Auth::check()) {

            Cart::where(
                'id',
                $id
            )
            ->where(
                'user_id',
                Auth::id()
            )
            ->delete();

        } else {

            $cart =
                session()->get(
                    'cart',
                    []
                );

            unset($cart[$id]);

            session()->put(
                'cart',
                $cart
            );
        }

        return redirect()
            ->back()
            ->with(
                'success',
                'Product removed from cart'
            );
    }

    /**
     * Update Quantity
     */
    public function updateCart(
        Request $request,
        $id
    ) {

        $request->validate([

            'quantity' =>
                'required|integer|min:1'
        ]);

        /**
         * Logged User
         */
        if (Auth::check()) {

            $cart =
                Cart::where(
                    'id',
                    $id
                )
                ->where(
                    'user_id',
                    Auth::id()
                )
                ->firstOrFail();

            $product =
                $cart->product;

            if (
                $request->quantity >
                $product->stock
            ) {

                return response()->json([

                    'success' =>
                        false,

                    'message' =>
                        "Only {$product->stock} items available"

                ], 400);
            }

            $cart->update([

                'quantity' =>
                    $request->quantity
            ]);

            return response()->json([

                'success' => true
            ]);
        }

        /**
         * Guest User Session
         */
        $cart =
            session()->get(
                'cart',
                []
            );

        if (
            isset($cart[$id])
        ) {

            $product =
                Product::find(
                    $id
                );

            if (
                $request->quantity >
                $product->stock
            ) {

                return response()->json([

                    'success' =>
                        false,

                    'message' =>
                        "Only {$product->stock} items available"

                ], 400);
            }

            $cart[$id][
                'quantity'
            ] =
                $request->quantity;

            session()->put(
                'cart',
                $cart
            );
        }

        return response()->json([

            'success' => true
        ]);
    }
}
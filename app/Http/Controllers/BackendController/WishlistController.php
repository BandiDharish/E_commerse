<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Wishlist Page
     */
    public function index()
    {
        /**
         * Logged User
         */
        if (Auth::check()) {

            $wishlists = Wishlist::with(
                'product'
            )
            ->where(
                'user_id',
                Auth::id()
            )
            ->latest()
            ->paginate(8);

        } else {

            /**
             * Guest Session Wishlist
             */
            $sessionWishlist =
                session()->get(
                    'wishlist',
                    []
                );

            $wishlists =
                collect(
                    $sessionWishlist
                )->map(
                    function ($item) {

                        return (object)[

                            'id' =>
                                $item[
                                    'product_id'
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
            'frontend.pages.cart.wishlist',
            compact(
                'wishlists'
            )
        );
    }

    /**
     * Add / Remove Wishlist
     */
    public function toggle($id)
    {
        /**
         * Logged User
         */
        if (Auth::check()) {

            $wishlist =
                Wishlist::where(
                    'user_id',
                    Auth::id()
                )
                ->where(
                    'product_id',
                    $id
                )
                ->first();

            /**
             * Remove
             */
            if ($wishlist) {

                $wishlist->delete();

                return request()->ajax()
                    ? response()->json([
                        'message' =>
                            'Product removed from wishlist'
                    ])
                    : redirect()
                        ->back()
                        ->with(
                            'success',
                            'Product removed from wishlist'
                        );
            }

            /**
             * Add
             */
            Wishlist::create([

                'user_id' =>
                    Auth::id(),

                'product_id' =>
                    $id,
            ]);

        } else {

            /**
             * Guest Session Wishlist
             */
            $wishlist =
                session()->get(
                    'wishlist',
                    []
                );

            /**
             * Remove
             */
            if (
                isset(
                    $wishlist[$id]
                )
            ) {

                unset(
                    $wishlist[$id]
                );

                session()->put(
                    'wishlist',
                    $wishlist
                );

                return request()->ajax()
                    ? response()->json([
                        'message' =>
                            'Product removed from wishlist'
                    ])
                    : redirect()
                        ->back()
                        ->with(
                            'success',
                            'Product removed from wishlist'
                        );
            }

            /**
             * Add
             */
            $wishlist[$id] = [

                'product_id' =>
                    $id
            ];

            session()->put(
                'wishlist',
                $wishlist
            );
        }

        return request()->ajax()

            ? response()->json([
                'message' =>
                    'Product added to wishlist'
            ])

            : redirect()
                ->back()
                ->with(
                    'success',
                    'Product added to wishlist'
                );
    }
}
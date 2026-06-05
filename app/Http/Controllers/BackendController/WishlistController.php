<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Wishlist Page
     */
    public function index()
    {
        $wishlists = Wishlist::with('product') ->where('user_id', Auth::id())->latest()->paginate(8);

        return view( 'frontend.pages.cart.wishlist', compact('wishlists'));
    }

    /**
     * Add / Remove Wishlist
     */
   public function toggle($id)
{
    if (!Auth::check()) {

        return request()->ajax()
            ? response()->json(['message' => 'Please login first'])
            : redirect()->route('login')->with('error', 'Please login first');
    }

    $wishlist = Wishlist::where('user_id', Auth::id())->where('product_id', $id)->first();

    // Remove wishlist
    if ($wishlist) {

        $wishlist->delete();

        return request()->ajax()
            ? response()->json(['message' => 'Product removed from wishlist'])
            : redirect()->back()->with('success', 'Product removed from wishlist');
    }

    // Add wishlist
    Wishlist::create([
        'user_id' => Auth::id(),
        'product_id' => $id,
    ]);

    return request()->ajax()
        ? response()->json(['message' => 'Product added to wishlist'])
        : redirect()->back();
}
}

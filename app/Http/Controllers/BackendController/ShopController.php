<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function index(Request $request, $slug)
    {
        $selectedCategory = Category::where('slug', $slug)->firstOrFail();

        $products = Product::with('category')->where('category_id', $selectedCategory->id)->latest()->paginate(12);

        $products->getCollection()->transform(function ($product) {

            $product->isWishlisted = Auth::check()? Wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->exists(): false;

            return $product;
        });

        return view('frontend.pages.products.shop-filter', compact('products', 'selectedCategory'));
    }
}
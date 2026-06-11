<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Review;

class FrontendController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::latest()->take(8)->get();
        $trendingProducts = Product::withSum('orders', 'quantity')
            ->orderByDesc('orders_sum_quantity')
            ->take(8)
            ->get();
        // $testimonials = Review::with(['user','product']) ->where('rating', 5)->latest()->take(6)->get();
        $testimonials = Review::with([
        'user',
        'product'
    ])
    ->orderByDesc('rating')
    ->orderByDesc('created_at')
    ->take(6)
    ->get();
        return view('frontend.pages.index', compact('categories', 'products', 'trendingProducts', 'testimonials'));
    }



    public function accountOrders()
    {
        return view('frontend.pages.account.account-orders');
    }

    public function accountPage()
    {
        $orders = Order::with([
            'product.category'
        ])
            ->where('user_id', Auth::id())
            ->latest()
            ->take(5)
            ->get();

        $pendingOrders = Order::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->count();

        $cancelledOrders = Order::where('user_id', Auth::id())
            ->where('status', 'cancelled')
            ->count();

        $totalOrders = Order::where('user_id', Auth::id())
            ->count();

        return view(
            'frontend.pages.account.account-page',
            compact(
                'orders',
                'pendingOrders',
                'cancelledOrders',
                'totalOrders'
            )
        );
    }



    public function login()
    {
        return view('frontend.pages.auth.login');
    }

    public function register()
    {
        return view('frontend.pages.auth.register');
    }



    public function viewcart()
    {
        return view('frontend.pages.cart.viewcart');
    }


    public function collection()
    {
        $categories = Category::latest()->paginate(8);

        $products = Product::latest()->get();

        return view('frontend.pages.products.collection', compact('categories', 'products'));
    }

    public function compare()
    {
        return view('frontend.pages.products.compare');
    }



    public function productdetails($id)
    {
        $product = Product::with('category')->findOrFail($id);

        $galleryImages = $product->gallery
            ? explode(',', $product->gallery)
            : [];

        return view('frontend.pages.products.productdetails', compact('product', 'galleryImages'));
    }

    public function wishlist()
    {
        $wishlists = Wishlist::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(9);

        return view('frontend.pages.cart.wishlist', compact('wishlists'));
    }

    public function about()
    {
        return view('frontend.pages.about');
    }

    public function contact()
    {
        return view('frontend.pages.info.contact');
    }

    public function beforeYouLeave()
    {
        return view('frontend.pages.info.before-you-leave');
    }

    public function faqs()
    {
        return view('frontend.pages.info.faqs');
    }

    public function termsAndConditions()
    {
        return view('frontend.pages.info.terms-and-conditions');
    }

    public function returnandrefund()
    {
        return view('frontend.pages.orders.return-and-refund');
    }

    public function invoice()
    {
        return view('frontend.pages.orders.invoice');
    }

    public function thankyou()
    {
        return view('frontend.pages.orders.thankyou');
    }

    public function orderTracking()
    {
        return view('frontend.pages.orders.order-tracking');
    }
}

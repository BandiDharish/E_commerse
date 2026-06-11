<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        if (!auth()->check() || auth()->user()->user_type != 'admin') {

            redirect()->route('pages.index')->send();
        }
    }

    public function index()
    {
        $totalCategories = Category::count();

        $totalProducts = Product::count();

        $orders = Order::with([
            'user',
            'address',
            'product'
        ])->latest()->get();

        return view('backend.pages.dashboard.index', compact('totalCategories', 'totalProducts', 'orders'));
    }
    /**
     * Update Order Status
     */
    public function updateOrderStatus(Request $request,$id) {

        $request->validate(['status' => 'required|in:pending,processing,shipped,out_for_delivery,delivered,cancelled']);

        $order = Order::findOrFail($id);

        $status = $request->status;

        $data = ['status' => $status];

        /**
         * When Shipped
         */
        if ( $status == 'shipped') {

            $data['expected_delivery_date'] = now()->addDays(5);
        }

        /**
         * When Delivered
         */
        if ( $status =='delivered' ) {

            $data['delivered_at'] = now();
        }

        /**
         * When Cancelled
         */
        if ($status =='cancelled') {

            $data['cancelled_at'] = now();
        }

        $order->update($data);

        return back()->with('success','Order status updated successfully!' );
    }


    /**
     * Orders Page
     */
    public function orders()
    {
        $orders = Order::with(['user', 'address', 'product'])->latest()->get();

        return view('backend.pages.orders.index', compact('orders'));
    }
}

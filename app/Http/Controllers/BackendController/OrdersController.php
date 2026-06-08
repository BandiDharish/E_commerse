<?php

namespace App\Http\Controllers\BackendController;

use App\Models\Order;
use App\Http\Controllers\Controller;
use App\Mail\OrderSucessMail;
use App\Models\Address;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Razorpay\Api\Api;
use App\Models\Product;

class OrdersController extends Controller
{
    /**
     * Checkout Page
     */
    public function checkout()
    {
        // Get logged-in user's addresses
        $addresses = Address::where('user_id', Auth::id())->latest()->get();

        return view('frontend.pages.cart.checkout', compact('addresses'));
    }

    /**
     * Store Order
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'nullable',
            'email' => 'required|email',
            'phone' => 'required',
            'country' => 'required',
            'city' => 'required',
            'street' => 'required',
            'postal_code' => 'required',
            'payment_method' => 'required',
        ]);

        /**
         * Address Logic
         */

        if ($request->address_id) {

            // Existing selected address
            $address = Address::where('id', $request->address_id)->where('user_id', Auth::id())->first();

            // Safety check
            if (!$address) {
                return back()->with('error', 'Selected address not found.');
            }

            // Update existing address
            $address->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'country' => $request->country,
                'city' => $request->city,
                'street' => $request->street,
                'state' => $request->state,
                'postal_code' => $request->postal_code,
            ]);
        } else {

            // Create new address
            $address = Address::create([
                'user_id' => Auth::id(),
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'country' => $request->country,
                'city' => $request->city,
                'street' => $request->street,
                'state' => $request->state,
                'postal_code' => $request->postal_code,
            ]);
        }

        /**
         * Get Cart Items
         */
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        // Empty cart check
        if ($cartItems->isEmpty()) {

            return back()->with(
                'error',
                'Cart is empty'
            );
        }
        /**
         * Stock Recheck
         */
        foreach ($cartItems as $item) {

            $product = Product::findOrFail($item->product_id);
            if (
                !$product ||
                $product->stock <= 0
            ) {

                return back()->with(
                    'error',
                    "{$item->product->name} is out of stock"
                );
            }

            if (
                $item->quantity >
                $product->stock
            ) {

                return back()->with(
                    'error',
                    "Only {$product->stock} quantity available for {$product->name}"
                );
            }
        }

        /**
         * Order Calculation
         */
        $subtotal = 0;
        $shipping = 100;
        $discount = 0;
        $totalQuantity = 0;
        $productSummary = '';

        $firstProduct = $cartItems->first();

        foreach ($cartItems as $item) {

            if ($item->product) {

                // subtotal
                $subtotal +=
                    $item->product->sale_price *
                    $item->quantity;

                // discount
                $discount +=
                    (
                        $item->product->original_price -
                        $item->product->sale_price
                    ) * $item->quantity;

                // quantity
                $totalQuantity +=
                    $item->quantity;

                // summary
                $productSummary .=
                    $item->product->name .
                    ' × ' .
                    $item->quantity .
                    ', ';
            }
        }

        /**
         * Grand Total
         */
        $grandTotal =
            $subtotal +
            $shipping -
            $discount;

        /**
         * Save Order
         */
        $order = Order::create([

            'user_id' => Auth::id(),

            'address_id' => $address->id,

            'product_id' => $firstProduct?->product_id,

            'quantity' => $totalQuantity,

            'product_summary' => rtrim(
                $productSummary,
                ', '
            ),

            'payment_method' => $request->payment_method,

            'subtotal' => $subtotal,

            'shipping' => $shipping,

            'discount' => $discount,

            'total_amount' => $grandTotal,

            'status' => 'pending',
        ]);


        /**
         * Reduce Product Stock
         */
        foreach ($cartItems as $item) {

            $updated = Product::where('id', $item->product_id)->where('stock', '>=', $item->quantity)->decrement('stock', $item->quantity);

            /**
             * Safety:
             * Prevent simultaneous order issue
             */
            if (!$updated) {

                return back()->with(
                    'error',
                    'Product is out of stock or limited stock available'
                );
            }
        }

        /**
         * Send Order Email
         */
        Mail::to(
            Auth::user()->email
        )->send(
            new OrderSucessMail($order)
        );
        /**
         * Clear Cart
         */
        Cart::where('user_id', Auth::id())->delete();

        return redirect()
            ->route('account.account-orders')
            ->with(
                'success',
                'Order placed successfully!'
            );
    }


    public function createRazorpayOrder(Request $request)
    {
        try {
            // Check Razorpay keys
            if (
                !config('services.razorpay.key') ||
                !config('services.razorpay.secret')
            ) {

                return response()->json([
                    'success' => false,
                    'message' => 'Razorpay keys missing'
                ]);
            }

            /**
             * Get Cart Items
             */
            $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();

            // Empty cart check
            if ($cartItems->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cart is empty'
                ]);
            }

            /**
             * Stock Recheck
             */
            foreach ($cartItems as $item) {

                $product = Product::find($item->product_id);

                if (
                    !$product || $product->stock <= 0
                ) {

                    return response()->json([
                        'success' => false,
                        'message' =>
                        "{$item->product->name} is out of stock"
                    ]);
                }

                if (
                    $item->quantity > $product->stock
                ) {

                    return response()->json([
                        'success' => false,
                        'message' => "Only {$product->stock} quantity available for {$product->name}"
                    ]);
                }
            }

            /**
             * Calculate Total
             */
            $subtotal = 0;
            $shipping = 100;
            $discount = 0;

            foreach ($cartItems as $item) {

                if ($item->product) {

                    $subtotal += $item->product->sale_price * $item->quantity;

                    $discount += ($item->product->original_price - $item->product->sale_price) * $item->quantity;
                }
            }

            /**
             * Grand Total
             */
            $grandTotal = $subtotal + $shipping - $discount;

            /**
             * Razorpay API
             */
            $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

            /**
             * Create Razorpay Order
             */
            $razorpayOrder =
                $api->order->create([

                    'receipt' => 'order_' . time(),

                    'amount' => $grandTotal * 100,

                    'currency' => 'INR',
                ]);

            return response()->json([

                'success' => true,

                'razorpay_order_id' => $razorpayOrder['id'],

                'amount' => $grandTotal * 100,
            ]);
        } catch (\Exception $e) {

            return response()->json([

                'success' => false,

                'message' => $e->getMessage()
            ], 500);
        }
    }




    public function paymentSuccess(Request $request)
    {
        $request->validate([
            'payment_id' => 'required',
            'address_id' => 'required',
        ]);

        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();

        /**
         * Empty Cart Check
         */
        if ($cartItems->isEmpty()) {

            return response()->json([
                'success' => false,
                'message' => 'Cart is empty'
            ]);
        }

        /**
         * Stock Recheck
         */
        foreach ($cartItems as $item) {

            $product = Product::findorFail($item->product_id);

            if (!$product || $product->stock <= 0) {

                return response()->json([
                    'success' => false,
                    'message' => ($item->product?->name ?? 'Product')
                        . ' is out of stock'
                ]);
            }

            if ($item->quantity > $product->stock) {

                return response()->json([
                    'success' => false,
                    'message' => "Only {$product->stock} quantity available for {$product->name}"
                ]);
            }
        }

        /**
         * Get Address
         */
        $address = Address::where('id', $request->address_id)->where('user_id', Auth::id())->first();
        if (!$address) {
            return response()->json([
                'success' => false,
                'message' => 'Address not found'
            ]);
        }

        /**
         * Calculation
         */
        $subtotal = 0;
        $shipping = 100;
        $discount = 0;
        $totalQuantity = 0;
        $productSummary = '';

        $firstProduct = $cartItems->first();

        foreach ($cartItems as $item) {

            if ($item->product) {

                $subtotal += $item->product->sale_price * $item->quantity;

                $discount += ($item->product->original_price - $item->product->sale_price) * $item->quantity;

                $totalQuantity += $item->quantity;

                $productSummary .= $item->product->name . ' × ' . $item->quantity . ', ';
            }
        }

        /**
         * Grand Total
         */
        $grandTotal = $subtotal + $shipping - $discount;

        /**
         * Save Order
         */
        $order = Order::create([

            'user_id' => Auth::id(),

            'address_id' => $address->id,

            'product_id' => $firstProduct?->product_id,

            'quantity' => $totalQuantity,

            'product_summary' => rtrim($productSummary, ', '),

            'payment_method' => 'Razorpay',

            'payment_status' => 'paid',

            'payment_id' =>  $request->payment_id,

            'subtotal' =>  $subtotal,

            'shipping' =>  $shipping,

            'discount' =>  $discount,

            'total_amount' => $grandTotal,

            'status' => 'pending',
        ]);

        /**
         * Reduce Product Stock
         */
        foreach ($cartItems as $item) {

            $updated = Product::where('id', $item->product_id)
                ->where('stock', '>=', $item->quantity)
                ->decrement('stock', $item->quantity);

            /**
             * Simultaneous Order Safety
             */
            if (!$updated) {

                return response()->json([
                    'success' => false,
                    'message' =>
                    'Product is out of stock or limited stock available'
                ]);
            }
        }

        /**
         * Send Mail
         */
        Mail::to(Auth::user()->email)->send(
            new OrderSucessMail($order)
        );

        /**
         * Clear Cart
         */
        Cart::where('user_id', Auth::id())->delete();

        return response()->json([
            'success' => true,
            'message' => 'Payment successful'
        ]);
    }


    /**
     * My Orders
     */
    public function myOrders()
    {
        $orders = Order::with(['product', 'address',])->where('user_id', Auth::id())->latest()->get();

        return view('frontend.pages.account.account-orders', compact('orders'));
    }
}

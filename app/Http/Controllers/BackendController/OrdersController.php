<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use App\Mail\OrderSucessMail;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Razorpay\Api\Api;

class OrdersController extends Controller
{
    /**
     * Checkout Page
     */
    public function checkout()
    {
        $addresses = Address::where(
            'user_id',
            Auth::id()
        )->latest()->get();

        return view(
            'frontend.pages.cart.checkout',
            compact('addresses')
        );
    }

    /**
     * Store COD Order
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email',
            'phone' => 'required',
            'country' => 'required',
            'city' => 'required',
            'street' => 'required',
            'postal_code' => 'required',
            'payment_method' => 'required',
        ]);

        /**
         * Prevent Razorpay Here
         */
        if (
            strtolower(
                $request->payment_method
            ) === 'razorpay'
        ) {

            return response()->json([
                'success' => false,
                'message' =>
                'Use Razorpay payment flow'
            ], 400);
        }

        DB::beginTransaction();

        try {

            /**
             * Address
             */
            $address =
                $this->getAddress(
                    $request
                );

            /**
             * Cart
             */
            $cartItems =
                $this->getCartItems();

            /**
             * Create Order
             */
            $order =
                $this->createOrder(
                    $address,
                    $cartItems
                );

            /**
             * Send Mail
             */
            Mail::to(
                Auth::user()->email
            )->send(
                new OrderSucessMail(
                    $order
                )
            );

            DB::commit();

            return redirect()
                ->route(
                    'account.account-orders'
                )
                ->with(
                    'success',
                    'Order placed successfully'
                );
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    /**
     * Create Razorpay Order
     */
    public function createRazorpayOrder()
    {
        try {

            $cartItems =
                $this->getCartItems();

            $calculation =
                $this->calculateCart(
                    $cartItems
                );

            $api = new Api(
                config(
                    'services.razorpay.key'
                ),
                config(
                    'services.razorpay.secret'
                )
            );

            $razorpayOrder =
                $api->order->create([

                    'receipt' =>
                    'ORD-' .
                        now()->timestamp .
                        '-' .
                        Auth::id(),

                    'amount' =>
                    $calculation['grandTotal'] * 100,

                    'currency' =>
                    'INR',

                    'payment_capture' =>
                    1,
                ]);

            return response()->json([

                'success' => true,

                'order_id' =>
                $razorpayOrder['id'],

                'amount' =>
                $calculation['grandTotal'] * 100,

                'currency' =>
                'INR',

                'key' => config(
                    'services.razorpay.key'
                ),
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' =>
                $e->getMessage()
            ], 500);
        }
    }

    /**
     * Razorpay Payment Success
     */
    public function paymentSuccess(
        Request $request
    ) {

        $request->validate([

            'razorpay_payment_id' =>
            'required',

            'razorpay_order_id' =>
            'required',

            'razorpay_signature' =>
            'required',

            'address_id' =>
            'required',
        ]);

        DB::beginTransaction();

        try {

            /**
             * Verify Signature
             */
            $api = new Api(
                config(
                    'services.razorpay.key'
                ),
                config(
                    'services.razorpay.secret'
                )
            );

            $api->utility
                ->verifyPaymentSignature([

                    'razorpay_order_id' =>
                    $request
                        ->razorpay_order_id,

                    'razorpay_payment_id' =>
                    $request
                        ->razorpay_payment_id,

                    'razorpay_signature' =>
                    $request
                        ->razorpay_signature,
                ]);

            /**
             * Address
             */
            $address =
                Address::where(
                    'id',
                    $request
                        ->address_id
                )
                ->where(
                    'user_id',
                    Auth::id()
                )
                ->firstOrFail();

            /**
             * Cart
             */
            $cartItems =
                $this->getCartItems();

            /**
             * Create Order
             */
            $order =
                $this->createOrder(
                    $address,
                    $cartItems,
                    [
                        'method' =>
                        'razorpay',

                        'gateway' =>
                        'razorpay',

                        'transaction_id' =>
                        $request
                            ->razorpay_payment_id,

                        'gateway_order_id' =>
                        $request
                            ->razorpay_order_id,

                        'payment_status' =>
                        'paid',

                        'status' =>
                        'processing',

                        'gateway_response' => [

                            'payment_id' =>
                            $request
                                ->razorpay_payment_id,

                            'signature' =>
                            $request
                                ->razorpay_signature,
                        ]
                    ]
                );

            /**
             * Send Mail
             */
            
              //User Mail
            Mail::to( Auth::user()->email)->send(new OrderSucessMail( $order,'user' ));

            /**
             * Admin Mail
             */
            Mail::to('admin@gmail.com')->send(new OrderSucessMail( $order, 'admin'));

            DB::commit();

            return response()->json([
                'success' => true,
                'message' =>
                'Payment successful'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' =>
                $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reusable Order Creation
     */
    private function createOrder(
        $address,
        $cartItems,
        $paymentData = []
    ) {

        $calculation =
            $this->calculateCart(
                $cartItems
            );

        $order = Order::create([

            'user_id' =>
            Auth::id(),

            'address_id' =>
            $address->id,

            'product_id' =>
            $calculation['firstProduct']?->product_id,

            'quantity' =>
            $calculation['totalQuantity'],

            'product_summary' =>
            $calculation['productSummary'],

            'subtotal' =>
            $calculation['subtotal'],

            'shipping' =>
            $calculation['shipping'],

            'discount' =>
            $calculation['discount'],

            'total_amount' =>
            $calculation['grandTotal'],

            'status' =>
            $paymentData['status'] ?? 'pending',
        ]);

        Payment::create([

            'order_id' =>
            $order->id,

            'user_id' =>
            Auth::id(),

            'payment_method' =>
            $paymentData['method'] ??
                'Cash On Delivery',

            'payment_gateway' =>
            $paymentData['gateway'] ?? null,

            'transaction_id' =>
            $paymentData['transaction_id'] ?? null,

            'gateway_order_id' =>
            $paymentData['gateway_order_id'] ?? null,

            'amount' =>
            $calculation['grandTotal'],

            'payment_status' =>
            $paymentData['payment_status'] ?? 'pending',

            'gateway_response' =>
            $paymentData['gateway_response'] ?? null,
        ]);

        /**
         * Reduce Stock
         */
        foreach ($cartItems as $item) {

            Product::where(
                'id',
                $item->product_id
            )->decrement(
                'stock',
                $item->quantity
            );
        }

        /**
         * Clear Cart
         */
        Cart::where(
            'user_id',
            Auth::id()
        )->delete();

        return $order;
    }

    /**
     * Cart Calculation
     */
    private function calculateCart(
        $cartItems
    ) {

        $subtotal = 0;
        $discount = 0;
        $shipping = 100;
        $totalQuantity = 0;
        $productSummary = '';

        $firstProduct =
            $cartItems->first();

        foreach ($cartItems as $item) {

            $product =
                Product::findOrFail(
                    $item->product_id
                );

            if (
                $product->stock <
                $item->quantity
            ) {

                throw new \Exception(
                    "{$product->name} stock unavailable"
                );
            }

            $subtotal +=
                $product->sale_price *
                $item->quantity;

            $discount +=
                (
                    $product->original_price
                    -
                    $product->sale_price
                )
                *
                $item->quantity;

            $totalQuantity +=
                $item->quantity;

            $productSummary .=
                $product->name .
                ' × ' .
                $item->quantity .
                ', ';
        }

        return [

            'subtotal' =>
            $subtotal,

            'discount' =>
            $discount,

            'shipping' =>
            $shipping,

            'grandTotal' =>
            $subtotal +
                $shipping -
                $discount,

            'totalQuantity' =>
            $totalQuantity,

            'productSummary' =>
            rtrim(
                $productSummary,
                ', '
            ),

            'firstProduct' =>
            $firstProduct,
        ];
    }

    /**
     * Get Address
     */
    private function getAddress(
        Request $request
    ) {

        if (
            $request->address_id
        ) {

            return Address::where(
                'id',
                $request->address_id
            )
                ->where(
                    'user_id',
                    Auth::id()
                )
                ->firstOrFail();
        }

        return Address::create([

            'user_id' =>
            Auth::id(),

            'first_name' =>
            $request->first_name,

            'last_name' =>
            $request->last_name,

            'email' =>
            $request->email,

            'phone' =>
            $request->phone,

            'country' =>
            $request->country,

            'city' =>
            $request->city,

            'street' =>
            $request->street,

            'state' =>
            $request->state,

            'postal_code' =>
            $request->postal_code,
        ]);
    }

    /**
     * Get Cart Items
     */
    private function getCartItems()
    {
        $cartItems =
            Cart::with('product')
            ->where(
                'user_id',
                Auth::id()
            )
            ->get();

        if (
            $cartItems->isEmpty()
        ) {

            throw new \Exception(
                'Cart is empty'
            );
        }

        return $cartItems;
    }

    /**
     * My Orders
     */
    public function myOrders()
    {
        $orders = Order::with([
            'product',
            'address',
            'payment',
        ])
            ->where(
                'user_id',
                Auth::id()
            )
            ->latest()
            ->paginate(10);

        return view(
            'frontend.pages.account.account-orders',
            compact('orders')
        );
    }

    public function tracking($id)
    {
        $order = Order::with([
            'payment',
            'address'
        ])
            ->where(
                'user_id',
                Auth::id()
            )
            ->findOrFail($id);

        return view(
            'frontend.pages.orders.order-tracking',
            compact('order')
        );
    }
}

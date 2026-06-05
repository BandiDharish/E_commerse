<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use App\Mail\OrderSucessMail;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class OrdersController extends Controller
{
    /**
     * Checkout Page
     */
    public function checkout()
    {
        // Get logged-in user's addresses
        $addresses = Address::where(
            'user_id',
            Auth::id()
        )
        ->latest()
        ->get();

        return view(
            'frontend.pages.cart.checkout',
            compact('addresses')
        );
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
         * Existing address → update
         * New address → create
         */

        if ($request->address_id) {

            // Existing selected address
            $address = Address::where('id',$request->address_id )->where('user_id',Auth::id())->first();

            // Safety check
            if (!$address) {

                return back()->with(
                    'error',
                    'Selected address not found.'
                );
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
        Cart::where('user_id',Auth::id())->delete();

        return redirect()
            ->route('account.account-orders')
            ->with(
                'success',
                'Order placed successfully!'
            );
    }

    /**
     * My Orders
     */
    public function myOrders()
    {
        $orders = Order::with([
            'product',
            'address',
        ])
        ->where(
            'user_id',
            Auth::id()
        )
        ->latest()
        ->get();

        return view(
            'frontend.pages.account.account-orders',
            compact('orders')
        );
    }
}
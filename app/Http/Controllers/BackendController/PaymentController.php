<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;

class PaymentController extends Controller
{
    /**
     * Create Razorpay Order
     */
    public function createOrder(
        Request $request
    ) {

        try {

            /**
             * Cart Check
             */
            $cartItems =
                Cart::where(
                    'user_id',
                    Auth::id()
                )->get();

            if (
                $cartItems->isEmpty()
            ) {

                return response()
                    ->json([
                        'success' => false,
                        'message' =>
                        'Cart is empty'
                    ], 400);
            }

            $api = new Api(
                env('RAZORPAY_KEY'),
                env('RAZORPAY_SECRET')
            );

            $order =
                $api->order->create([

                    'receipt' =>
                    'ORDER_' .
                    time(),

                    'amount' =>
                    $request->amount
                    * 100,

                    'currency' =>
                    'INR',
                ]);

            return response()
                ->json([

                    'success' => true,

                    'order_id' =>
                    $order['id'],
                ]);

        } catch (\Exception $e) {

            return response()
                ->json([

                    'success' => false,

                    'message' =>
                    $e->getMessage()
                ], 500);
        }
    }

    /**
     * Razorpay Success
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
                env('RAZORPAY_KEY'),
                env('RAZORPAY_SECRET')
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
             * Get Address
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
             * Call Order Logic
             */
            $orderController =
                app(
                    OrdersController::class
                );

            $orderController
                ->createOrder(
                    $address,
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

            DB::commit();

            return response()
                ->json([

                    'success' => true,

                    'message' =>
                    'Payment successful'
                ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()
                ->json([

                    'success' => false,

                    'message' =>
                    $e->getMessage()
                ], 500);
        }
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:1000',
        ]);

        // Check delivered order
        $order = Order::where('id', $request->order_id)
            ->where('user_id', auth()->id())
            ->where('status', 'delivered')
            ->first();

        if (!$order) {

            return back()->with(
                'error',
                'Order not delivered yet.'
            );
        }

        // Prevent duplicate review
        $alreadyReviewed = Review::where(
            'user_id',
            auth()->id()
        )
        ->where(
            'order_id',
            $request->order_id
        )
        ->exists();

        if ($alreadyReviewed) {

            return back()->with(
                'error',
                'You already submitted review.'
            );
        }

        // Store review
        Review::create([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id,
            'order_id' => $request->order_id,
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return back()->with(
            'success',
            'Review submitted successfully.'
        );
    }
}
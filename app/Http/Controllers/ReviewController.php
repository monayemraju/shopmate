<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $user = $request->user();

        if (!$product->canBeReviewedBy($user)) {
            return back()->with('error', 'Only customers who have received this product can review it');
        }

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // আগে রিভিউ দিয়ে থাকলে বদলে যাবে, না থাকলে নতুন তৈরি হবে
        Review::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => $user->id],
            ['rating' => $data['rating'], 'comment' => $data['comment'] ?? null]
        );

        $product->refreshRating();

        return redirect('/product/' . $product->slug)
            ->with('success', 'Thank you for your review!')
            ->with('review_done', true);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['product', 'user']);

        if ($request->status == 'hidden') {
            $query->where('is_visible', false);
        }

        return view('admin.reviews', [
            'reviews' => $query->latest()->paginate(15)->withQueryString(),
        ]);
    }

    // লুকানো থাকলে দেখাবে, দেখানো থাকলে লুকাবে
    public function toggle($id)
    {
        $review = Review::findOrFail($id);
        $review->is_visible = !$review->is_visible;
        $review->save();

        $review->product->refreshRating();

        return back()->with('success', 'Review updated');
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $product = $review->product;

        $review->delete();
        $product->refreshRating();

        return back()->with('success', 'Review deleted');
    }
}

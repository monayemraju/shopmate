<?php

namespace App\Http\Controllers;


use App\Models\Product;
use App\Models\Review;

use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function show(string $slug)
    {
        $product = Product::with(['category', 'brand', 'images'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // same category theke 4 ta, baad dibo ei product ta
        $related = Product::where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        // 4 ta na hole onno category theke bhore dibo
        if ($related->count() < 4) {
            $more = Product::where('is_active', true)
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->take(4 - $related->count())
                ->get();

            $related = $related->concat($more);
        }

        $user = Auth::user();

        $reviews = Review::with('user')
            ->where('product_id', $product->id)
            ->where('is_visible', true)
            ->latest()
            ->take(10)
            ->get();

        $myReview = $user
            ? Review::where('product_id', $product->id)->where('user_id', $user->id)->first()
            : null;

        return view('product', [
            'product' => $product,
            'related' => $related,
            'reviews' => $reviews,
            'myReview' => $myReview,
            'canReview' => $product->canBeReviewedBy($user),
        ]);
    }
}

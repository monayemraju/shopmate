<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show($slug)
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

        return view('product', compact('product', 'related'));
    }
}

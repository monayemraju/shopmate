<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $ids = session('wishlist', []);

        $products = Product::where('is_active', true)
            ->whereIn('id', $ids)
            ->get();

        return view('wishlist', compact('products'));
    }

    public function toggle(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $id = (int) $request->product_id;
        $ids = session('wishlist', []);

        if (in_array($id, $ids)) {
            $ids = array_values(array_diff($ids, [$id]));
            $added = false;
        } else {
            $ids[] = $id;
            $added = true;
        }

        session(['wishlist' => $ids]);

        return response()->json([
            'added' => $added,
            'count' => count($ids),
            'message' => $added ? 'Added to wishlist' : 'Removed from wishlist',
        ]);
    }

    public function clear()
    {
        session()->forget('wishlist');

        return redirect('/wishlist');
    }
}

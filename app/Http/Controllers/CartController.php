<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(CartService $cart)
    {
        return view('cart', [
            'lines' => $cart->lines(),
            'totals' => $cart->totals(),
        ]);
    }

    public function add(Request $request, CartService $cart)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'nullable|integer|min:1|max:50',
        ]);

        $product = Product::where('is_active', true)->findOrFail($request->product_id);

        if ($product->stock < 1) {
            return response()->json(['message' => 'Sorry, this product is out of stock'], 422);
        }

        $cart->add($product, (int) $request->input('qty', 1), $request->input('size'), $request->input('color'));

        return response()->json([
            'message' => $product->name . ' added to cart',
            'count' => $cart->count(),
        ]);
    }

    public function update(Request $request, CartService $cart)
    {
        $cart->setQty($request->input('key'), (int) $request->input('qty'));

        return redirect('/cart');
    }

    public function remove(Request $request, CartService $cart)
    {
        $cart->remove($request->input('key'));

        return redirect('/cart');
    }

    public function clear(CartService $cart)
    {
        $cart->clear();

        return redirect('/cart');
    }
}

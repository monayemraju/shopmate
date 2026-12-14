<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use App\Models\Coupon;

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

        public function applyCoupon(Request $request, CartService $cart)
    {
        $request->validate(['code' => 'required|string|max:50']);

        $coupon = Coupon::where('code', strtoupper(trim($request->code)))->first();

        if (!$coupon) {
            return back()->with('error', 'This coupon code is not valid');
        }

        $subtotal = array_sum(array_column($cart->lines(), 'total'));
        $error = $coupon->check($subtotal, $request->user());

        if ($error) {
            return back()->with('error', $error);
        }

        session(['coupon' => $coupon->code]);

        return back()->with('success', 'Coupon applied');
    }

    public function removeCoupon()
    {
        session()->forget('coupon');

        return back();
    }
}

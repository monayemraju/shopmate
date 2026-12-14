<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function raw(): array
    {
        return session('cart', []);
    }

    public function add(Product $product, int $qty, ?string $size, ?string $color): void
    {
        $cart = $this->raw();

        $size = $size ?: ($product->sizes[0] ?? null);
        $color = $color ?: ($product->colors[0] ?? null);
        $key = $product->id . '|' . $size . '|' . $color;

        $current = $cart[$key]['qty'] ?? 0;

        $cart[$key] = [
            'product_id' => $product->id,
            'size' => $size,
            'color' => $color,
            'qty' => min($current + $qty, $product->stock),
        ];

        session(['cart' => $cart]);
    }

    public function setQty(string $key, int $qty): void
    {
        $cart = $this->raw();

        if (!isset($cart[$key])) {
            return;
        }

        $product = Product::find($cart[$key]['product_id']);
        $max = $product ? $product->stock : $qty;

        $cart[$key]['qty'] = max(1, min($qty, $max));
        session(['cart' => $cart]);
    }

    public function remove(string $key): void
    {
        $cart = $this->raw();
        unset($cart[$key]);
        session(['cart' => $cart]);
    }

    public function clear(): void
    {
        session()->forget(['cart', 'coupon']);
    }

    public function count(): int
    {
        return array_sum(array_column($this->raw(), 'qty'));
    }

    // কার্টের প্রতিটা লাইন, সঙ্গে ডাটাবেস থেকে পণ্যের তথ্য
    public function lines(): array
    {
        $cart = $this->raw();
        $products = Product::whereIn('id', array_column($cart, 'product_id'))->get()->keyBy('id');

        $lines = [];
        foreach ($cart as $key => $item) {
            $product = $products->get($item['product_id']);

            if (!$product) {
                continue; // পণ্য মুছে গেলে বাদ
            }

            $lines[] = [
                'key' => $key,
                'product' => $product,
                'size' => $item['size'],
                'color' => $item['color'],
                'qty' => $item['qty'],
                'total' => $product->price * $item['qty'],
            ];
        }

        return $lines;
    }

    public function appliedCoupon(): ?Coupon
    {
        $code = session('coupon');

        return $code ? Coupon::where('code', $code)->first() : null;
    }

    public function shippingFor(?string $zone, float $subtotal): float
    {
        if ($zone === null || $subtotal == 0 || $subtotal >= config('shop.free_shipping_over')) {
            return 0;
        }

        return $zone == 'dhaka' ? config('shop.shipping_dhaka') : config('shop.shipping_outside');
    }

    public function totals(?string $zone = null): array
    {
        $subtotal = array_sum(array_column($this->lines(), 'total'));

        $discount = 0;
        $couponError = null;
        $coupon = $this->appliedCoupon();

        if ($coupon) {
            $couponError = $coupon->check($subtotal, Auth::user());

            if ($couponError === null) {
                $discount = $coupon->discountFor($subtotal);
            }
        }

        $afterDiscount = $subtotal - $discount;
        $shipping = $this->shippingFor($zone, $afterDiscount);
        $tax = round($afterDiscount * config('shop.tax_rate') / 100, 2);

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'coupon' => $coupon ? $coupon->code : null,
            'coupon_error' => $couponError,
            'shipping' => $shipping,
            'tax' => $tax,
            'total' => $afterDiscount + $shipping + $tax,
        ];
    }
}

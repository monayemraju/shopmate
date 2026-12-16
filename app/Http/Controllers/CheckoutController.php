<?php

namespace App\Http\Controllers;

use App\Mail\OrderPlaced;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use App\Support\Notify;
use App\Services\AamarPay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function show(Request $request, CartService $cart)
    {
        if (count($cart->raw()) == 0) {
            return redirect('/cart');
        }

        return view('checkout', [
            'lines' => $cart->lines(),
            'totals' => $cart->totals(),
            'user' => $request->user(),
            'onlineEnabled' => filled(config('services.aamarpay.store_id')),
        ]);
    }

    public function store(Request $request, CartService $cart, AamarPay $ssl)
    {
        // if (count($cart->raw()) == 0) {
        //     return redirect('/cart');
        // }

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:255',
            'phone' => ['required', 'regex:/^(\+?88)?01[3-9][0-9]{8}$/'],
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'zone' => 'required|in:dhaka,outside',
            'note' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cod,online',
            'agree' => 'accepted',
        ], [
            'phone.regex' => 'Please enter a valid mobile number, like 01712345678',
            'zone.required' => 'Please choose your delivery area',
            'agree.accepted' => 'You need to agree to the terms to place the order',
        ]);

        if ($data['payment_method'] == 'online' && !filled(config('services.aamarpay.store_id'))) {
            return back()->withInput()->with('error', 'Online payment is not available right now');
        }

        try {
            $order = DB::transaction(function () use ($data, $cart, $request) {
                $subtotal = 0;
                $rows = [];

                foreach ($cart->raw() as $item) {
                    // অন্য কেউ একই সময়ে কিনতে না পারে, তাই পণ্যটা লক করে নিচ্ছি
                    $product = Product::lockForUpdate()->find($item['product_id']);

                    if (!$product || !$product->is_active) {
                        throw new \RuntimeException('One of the products in your cart is no longer available');
                    }

                    if ($product->stock < $item['qty']) {
                        throw new \RuntimeException($product->name . ' has only ' . $product->stock . ' left in stock');
                    }

                    $lineTotal = $product->price * $item['qty'];
                    $subtotal += $lineTotal;

                    $rows[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'image' => $product->image,
                        'price' => $product->price,
                        'qty' => $item['qty'],
                        'size' => $item['size'],
                        'color' => $item['color'],
                        'total' => $lineTotal,
                    ];

                    $product->decrement('stock', $item['qty']);
                }

                // কুপন থাকলে আবার যাচাই করি
                $discount = 0;
                $couponCode = null;
                $code = session('coupon');

                if ($code) {
                    $coupon = Coupon::where('code', $code)->lockForUpdate()->first();
                    $error = $coupon ? $coupon->check($subtotal, $request->user()) : 'This coupon is not valid anymore';

                    if ($error) {
                        session()->forget('coupon');
                        throw new \RuntimeException($error . '. The coupon was removed, please check your total and place the order again.');
                    }

                    $discount = $coupon->discountFor($subtotal);
                    $couponCode = $coupon->code;
                    $coupon->increment('used_count');
                }

                $afterDiscount = $subtotal - $discount;
                $shipping = $cart->shippingFor($data['zone'], $afterDiscount);
                $tax = round($afterDiscount * config('shop.tax_rate') / 100, 2);

                $order = Order::create([
                    'order_number' => 'SM' . date('ymd') . '-' . strtoupper(Str::random(5)),
                    'user_id' => $request->user()->id,
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'address' => $data['address'],
                    'city' => $data['city'],
                    'shipping_zone' => $data['zone'],
                    'note' => $data['note'] ?? null,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'coupon_code' => $couponCode,
                    'shipping' => $shipping,
                    'tax' => $tax,
                    'total' => $afterDiscount + $shipping + $tax,
                    'payment_method' => $data['payment_method'],
                ]);

                $order->items()->createMany($rows);

                return $order;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $cart->clear();

        $order->load('items');

        // কাস্টমারকে নিশ্চিতকরণ
        Notify::send(fn () => Mail::to($order->email)->send(new OrderPlaced($order)));

        // দোকানের মালিককে নতুন অর্ডারের খবর
        if (config('shop.email')) {
            Notify::send(function () use ($order) {
                $text = 'New order ' . $order->order_number . ' from ' . $order->name . ' (' . $order->phone . ").\n"
                    . 'Total: ' . number_format($order->total) . " Taka\n\n"
                    . 'Open it: ' . url('/admin/orders/' . $order->id);

                Mail::raw($text, function ($message) use ($order) {
                    $message->to(config('shop.email'))->subject('New order ' . $order->order_number);
                });
            });
        }

                // অনলাইন পেমেন্ট হলে এখন গেটওয়ের পেজে পাঠাই
        if ($order->payment_method == 'online') {
            $url = $ssl->createSession($order);

            if ($url) {
                return redirect()->away($url);
            }

            return redirect('/orders/' . $order->order_number)
                ->with('error', 'Your order is saved, but we could not start the payment. Please press "Pay Now" to try again.');
        }

                // অনলাইন পেমেন্ট হলে এখন গেটওয়ের পেজে পাঠাই
        if ($order->payment_method == 'online') {
            $url = $ssl->createSession($order);

            if ($url) {
                return redirect()->away($url);
            }

            return redirect('/orders/' . $order->order_number)
                ->with('error', 'Your order is saved, but we could not start the payment. Please press "Pay Now" to try again.');
        }

        return redirect('/orders/' . $order->order_number)->with('placed', true);
    }
}

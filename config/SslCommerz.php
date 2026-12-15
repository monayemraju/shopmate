<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SslCommerz
{
    private function baseUrl(): string
    {
        return config('services.sslcommerz.sandbox')
            ? 'https://sandbox.sslcommerz.com'
            : 'https://securepay.sslcommerz.com';
    }

    // পেমেন্টের পেজের ঠিকানা আনে, না পারলে null দেয়
    public function createSession(Order $order): ?string
    {
        // গেটওয়ে ১০ থেকে ৫,০০,০০০ টাকার মধ্যের লেনদেন নেয়
        if ($order->total < 10 || $order->total > 500000) {
            return null;
        }

        // প্রতিবার নতুন লেনদেনের আইডি, যাতে পেমেন্ট আবার চেষ্টা করা যায়
        $order->transaction_id = $order->order_number . '-' . strtoupper(Str::random(4));
        $order->save();

        $names = $order->items->pluck('product_name')->implode(', ');

        try {
            $response = Http::timeout(30)->asForm()->post($this->baseUrl() . '/gwprocess/v4/api.php', [
                'store_id' => config('services.sslcommerz.store_id'),
                'store_passwd' => config('services.sslcommerz.store_password'),
                'total_amount' => number_format($order->total, 2, '.', ''),
                'currency' => 'BDT',
                'tran_id' => $order->transaction_id,
                'success_url' => url('/payment/success'),
                'fail_url' => url('/payment/fail'),
                'cancel_url' => url('/payment/cancel'),
                'cus_name' => Str::limit($order->name, 50, ''),
                'cus_email' => Str::limit($order->email, 50, ''),
                'cus_add1' => Str::limit($order->address, 50, ''),
                'cus_city' => Str::limit($order->city, 50, ''),
                'cus_postcode' => '1000',
                'cus_country' => 'Bangladesh',
                'cus_phone' => $order->phone,
                'shipping_method' => 'Courier',
                'product_name' => Str::limit($names, 250, ''),
                'product_category' => 'general',
                'product_profile' => 'physical-goods',
                'value_a' => $order->order_number,
            ]);
        } catch (\Throwable $e) {
            // এরর বার্তায় পাসওয়ার্ডসহ পুরো ঠিকানা থাকতে পারে, তাই শুধু ধরনটা লিখছি
            Log::warning('SSLCommerz: could not reach the gateway (' . class_basename($e) . ')');

            return null;
        }

        $data = $response->json();

        if (($data['status'] ?? '') == 'SUCCESS' && !empty($data['GatewayPageURL'])) {
            return $data['GatewayPageURL'];
        }

        Log::warning('SSLCommerz: could not start a payment', ['reason' => $data['failedreason'] ?? 'unknown']);

        return null;
    }

    // গেটওয়েকে জিজ্ঞেস করে পেমেন্টটা সত্যিই হয়েছে কি না, না পারলে null
    public function validate(string $valId): ?array
    {
        try {
            $response = Http::timeout(30)->get($this->baseUrl() . '/validator/api/validationserverAPI.php', [
                'val_id' => $valId,
                'store_id' => config('services.sslcommerz.store_id'),
                'store_passwd' => config('services.sslcommerz.store_password'),
                'format' => 'json',
            ]);
        } catch (\Throwable $e) {
            Log::warning('SSLCommerz: could not validate a payment (' . class_basename($e) . ')');

            return null;
        }

        return $response->successful() ? $response->json() : null;
    }
}

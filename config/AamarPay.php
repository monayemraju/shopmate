<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

// class AamarPay
// {
//     private function initUrl(): string
//     {
//         return config('services.aamarpay.sandbox')
//             ? 'https://sandbox.aamarpay.com/jsonpost.php'
//             : 'https://secure.aamarpay.com/jsonpost.php';
//     }

//     private function checkUrl(): string
//     {
//         return config('services.aamarpay.sandbox')
//             ? 'https://sandbox.aamarpay.com/api/v1/trxcheck/request.php'
//             : 'https://secure.aamarpay.com/api/v1/trxcheck/request.php';
//     }

//     // পেমেন্টের পেজের ঠিকানা আনে, না পারলে null দেয়
//     public function createSession(Order $order): ?string
//     {
//         // প্রতিবার নতুন লেনদেনের আইডি, যাতে পেমেন্ট আবার চেষ্টা করা যায়
//         $order->transaction_id = $order->order_number . '-' . strtoupper(Str::random(4));
//         $order->save();

//         try {
//             $response = Http::timeout(30)->asJson()->post($this->initUrl(), [
//                 'store_id' => config('services.aamarpay.store_id'),
//                 'signature_key' => config('services.aamarpay.signature_key'),
//                 'tran_id' => $order->transaction_id,
//                 'amount' => number_format($order->total, 2, '.', ''),
//                 'currency' => 'BDT',
//                 'desc' => 'Order ' . $order->order_number,
//                 'success_url' => url('/payment/success'),
//                 'fail_url' => url('/payment/fail'),
//                 'cancel_url' => url('/payment/cancel'),
//                 'cus_name' => $order->name,
//                 'cus_email' => $order->email,
//                 'cus_add1' => $order->address,
//                 'cus_city' => $order->city,
//                 'cus_country' => 'Bangladesh',
//                 'cus_phone' => $order->phone,
//                 'type' => 'json',
//             ]);
//         } catch (\Throwable $e) {
//             // এরর বার্তায় ঠিকানাসহ গোপন তথ্য থাকতে পারে, তাই শুধু ধরনটা লিখছি
//             Log::warning('aamarPay: could not reach the gateway (' . class_basename($e) . ')');

//             return null;
//         }

//         $data = $response->json();

//         if (is_array($data) && in_array($data['result'] ?? false, ['true', true], true) && !empty($data['payment_url'])) {
//             return $data['payment_url'];
//         }

//         Log::warning('aamarPay: could not start a payment', ['response' => is_array($data) ? $data : 'not json']);

//         return null;
//     }

//     // গেটওয়েকে জিজ্ঞেস করে এই লেনদেনের অবস্থা কী, না পারলে null
//     public function verify(string $tranId): ?array
//     {
//         try {
//             $response = Http::timeout(30)->get($this->checkUrl(), [
//                 'request_id' => $tranId,
//                 'store_id' => config('services.aamarpay.store_id'),
//                 'signature_key' => config('services.aamarpay.signature_key'),
//                 'type' => 'json',
//             ]);
//         } catch (\Throwable $e) {
//             Log::warning('aamarPay: could not verify a payment (' . class_basename($e) . ')');

//             return null;
//         }

//         $data = $response->json();

//         return $response->successful() && is_array($data) ? $data : null;
//     }
// }

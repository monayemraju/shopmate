<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\SslCommerz;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // কাস্টমার অর্ডারের পেজে "Pay Now" চাপলে
    public function start(Request $request, $number, SslCommerz $ssl)
    {
        $order = Order::where('order_number', $number)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        if ($order->payment_method != 'online' || $order->payment_status == 'paid' || $order->status == 'cancelled') {
            return redirect('/orders/' . $order->order_number);
        }

        $url = $ssl->createSession($order);

        if (!$url) {
            return redirect('/orders/' . $order->order_number)
                ->with('error', 'We could not start the payment. Please try again in a moment.');
        }

        return redirect()->away($url);
    }

    // গেটওয়ে পেমেন্টের পর কাস্টমারকে এখানে পাঠায়
    public function success(Request $request, SslCommerz $ssl)
    {
        $order = $this->findOrder($request);

        if (!$order) {
            return redirect('/');
        }

        if ($order->payment_status == 'paid') {
            return $this->back($order, 'paid');
        }

        $result = $request->filled('val_id') ? $ssl->validate($request->input('val_id')) : null;

        // গেটওয়েকে জিজ্ঞেস করতে না পারলে এখনই "ব্যর্থ" বলব না
        if ($result === null) {
            return $this->back($order, 'unconfirmed');
        }

        // ফেরত আসা তথ্যে নয়, গেটওয়ের নিজের উত্তরে আর আমাদের ডাটাবেসের তথ্যে মিল আছে কি না দেখি
        $ok = in_array($result['status'] ?? '', ['VALID', 'VALIDATED'])
            && ($result['tran_id'] ?? '') == $order->transaction_id
            && ($result['currency_type'] ?? '') == 'BDT'
            && abs((float) ($result['currency_amount'] ?? 0) - (float) $order->total) < 0.01;

        if (!$ok) {
            $order->payment_status = 'failed';
            $order->save();

            return $this->back($order, 'failed');
        }

        $order->payment_status = 'paid';
        $order->save();

        // অর্ডার আগেই বাতিল হয়ে থাকলে কাস্টমারকে আলাদা করে জানাই
        return $this->back($order, $order->status == 'cancelled' ? 'late' : 'paid');
    }

    public function fail(Request $request)
    {
        $order = $this->findOrder($request);

        if (!$order) {
            return redirect('/');
        }

        if ($order->payment_status == 'pending') {
            $order->payment_status = 'failed';
            $order->save();
        }

        return $this->back($order, 'failed');
    }

    public function cancel(Request $request)
    {
        $order = $this->findOrder($request);

        if (!$order) {
            return redirect('/');
        }

        return $this->back($order, 'cancelled');
    }

    private function findOrder(Request $request): ?Order
    {
        $tranId = $request->input('tran_id');

        return $tranId ? Order::where('transaction_id', $tranId)->first() : null;
    }

    private function back(Order $order, string $state)
    {
        return redirect('/orders/' . $order->order_number . '?payment=' . $state);
    }
}

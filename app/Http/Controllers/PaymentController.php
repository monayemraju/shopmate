<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\AamarPay;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // কাস্টমার অর্ডারের পেজে "Pay Now" চাপলে
    public function start(Request $request, $number, AamarPay $gateway)
    {
        $order = Order::where('order_number', $number)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        if ($order->payment_method != 'online' || $order->payment_status == 'paid' || $order->status == 'cancelled') {
            return redirect('/orders/' . $order->order_number);
        }

        $url = $gateway->createSession($order);

        if (!$url) {
            return redirect('/orders/' . $order->order_number)
                ->with('error', 'We could not start the payment. Please try again in a moment.');
        }

        return redirect()->away($url);
    }

    // পেমেন্টের পর গেটওয়ে কাস্টমারকে এখানে পাঠায়
    public function success(Request $request, AamarPay $gateway)
    {
        $order = $this->findOrder($request);

        if (!$order) {
            return redirect('/');
        }

        if ($order->payment_status == 'paid') {
            return $this->back($order, 'paid');
        }

        // ফেরত আসা তথ্য বিশ্বাস করি না, নিজের ডাটাবেসের আইডি দিয়ে গেটওয়ের সার্ভারকে জিজ্ঞেস করি
        $result = $gateway->verify($order->transaction_id);

        if ($result === null) {
            return $this->back($order, 'unconfirmed');
        }

        $status = $result['pay_status'] ?? '';

        if ($status != 'Successful') {
            if ($status == 'Failed') {
                $order->payment_status = 'failed';
                $order->save();

                return $this->back($order, 'failed');
            }

            return $this->back($order, 'unconfirmed');
        }

        // লেনদেনের আইডি আর টাকার অঙ্ক আমাদের অর্ডারের সঙ্গে মিলতে হবে
        $sameTransaction = ($result['mer_txnid'] ?? '') == $order->transaction_id;
        $paidAmount = (float) ($result['amount_bdt'] ?? $result['amount'] ?? 0);

        if (!$sameTransaction || abs($paidAmount - (float) $order->total) >= 0.01) {
            return $this->back($order, 'unconfirmed');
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
        $tranId = $request->input('mer_txnid', $request->input('tran_id'));

        return $tranId ? Order::where('transaction_id', $tranId)->first() : null;
    }

    private function back(Order $order, string $state)
    {
        return redirect('/orders/' . $order->order_number . '?payment=' . $state);
    }
}

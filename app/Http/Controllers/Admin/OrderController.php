<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Mail\OrderStatusChanged;
use App\Support\Notify;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;

            $query->where(function ($sub) use ($q) {
                $sub->where('order_number', 'like', '%' . $q . '%')
                    ->orWhere('name', 'like', '%' . $q . '%')
                    ->orWhere('phone', 'like', '%' . $q . '%')
                    ->orWhere('email', 'like', '%' . $q . '%');
            });
        }

        return view('admin.orders.index', [
            'orders' => $query->latest()->paginate(15)->withQueryString(),
            'counts' => Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show($id)
    {
        $order = Order::with('items')->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

        public function update(Request $request, $id)
    {
        $order = Order::with('items')->findOrFail($id);

        $data = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'required|in:pending,paid,failed',
        ]);

        if ($order->status == 'cancelled') {
            return back()->with('error', 'A cancelled order cannot be changed');
        }

        $oldStatus = $order->status;

        DB::transaction(function () use ($order, $data) {
            // বাতিল করলে পণ্যগুলো আবার স্টকে ফিরে যাবে
                        if ($data['status'] == 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        Product::where('id', $item->product_id)->increment('stock', $item->qty);
                    }
                }

                // কুপন ব্যবহার করা থাকলে সেই ব্যবহার ফিরিয়ে দেওয়া
                if ($order->coupon_code) {
                    Coupon::where('code', $order->coupon_code)
                        ->where('used_count', '>', 0)
                        ->decrement('used_count');
                }
            }

            // ক্যাশ অন ডেলিভারিতে ডেলিভারি হলে টাকা পাওয়া গেছে ধরা হবে
            if ($data['status'] == 'delivered' && $order->payment_method == 'cod') {
                $data['payment_status'] = 'paid';
            }

            $order->update($data);
        });

        // অবস্থা বদলালে কাস্টমারকে জানানো
        if ($data['status'] != $oldStatus) {
            $order->load('items');
            Notify::send(fn () => Mail::to($order->email)->send(new OrderStatusChanged($order)));
        }

        return back()->with('success', 'Order updated');
    }
}

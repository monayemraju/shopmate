<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function show(Request $request, $number)
    {
        $order = Order::with('items')
            ->where('order_number', $number)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        return view('order', compact('order'));
    }
}

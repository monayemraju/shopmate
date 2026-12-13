<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AccountController extends Controller
{
        public function index(Request $request)
        {
            $user = $request->user();
            $orders = Order::where('user_id', $user->id)->latest()->get();

            return view('account', compact('user', 'orders'));
        }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => ['required', 'regex:/^(\+?88)?01[3-9][0-9]{8}$/'],
        ], [
            'phone.regex' => 'Please enter a valid mobile number, like 01712345678',
        ]);

        $user = $request->user();
        $user->name = $data['name'];
        $user->phone = $data['phone'];
        $user->save();

        return back()->with('success', 'Your profile has been updated');
    }
}

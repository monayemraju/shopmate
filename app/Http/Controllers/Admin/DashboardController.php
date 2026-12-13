<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'sales' => Order::where('status', '!=', 'cancelled')->sum('total'),
            'totalOrders' => Order::count(),
            'todayOrders' => Order::whereDate('created_at', today())->count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'customerCount' => User::where('role', 'customer')->count(),
            'lowStock' => Product::where('stock', '<=', 5)->orderBy('stock')->take(8)->get(),
            'recentOrders' => Order::latest()->take(6)->get(),
        ]);
    }
}

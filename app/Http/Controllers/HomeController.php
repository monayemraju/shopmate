<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $featured = Product::where('is_active', true)
            ->where('is_featured', true)
            ->orderByDesc('id')
            ->take(8)
            ->get();

        $latest = Product::where('is_active', true)
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('home', compact('banners', 'featured', 'latest'));
    }
}

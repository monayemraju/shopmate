<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Setting;
use App\Services\CartService;
use App\Models\ContactMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // অ্যাডমিন থেকে সেভ করা সেটিংস থাকলে config/shop.php এর মান বদলে দেয়
        if (Schema::hasTable('settings')) {
            $saved = Setting::pluck('value', 'key')->toArray();
            config(['shop' => array_merge(config('shop'), $saved)]);
        }

        // হেডারের কার্ট, উইশলিস্ট আর ক্যাটেগরি মেনু
        View::composer('partials.header', function ($view) {
            $view->with('cartCount', (new CartService)->count());
            $view->with('wishCount', count(session('wishlist', [])));
            $view->with('menuCategories', Category::where('is_active', true)->orderBy('name')->get());
        });

        // পণ্যের কার্ডে হার্ট ভরা থাকবে কি না
        View::composer('partials.product-card', function ($view) {
            $view->with('wishIds', session('wishlist', []));
        });

                // অ্যাডমিনের মেনুতে না-পড়া মেসেজের সংখ্যা
        View::composer('layouts.admin', function ($view) {
            $view->with('unreadMessages', ContactMessage::where('is_read', false)->count());
        });
    }
}

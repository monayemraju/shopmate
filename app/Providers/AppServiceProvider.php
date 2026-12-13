<?php

namespace App\Providers;

use App\Services\CartService;
use App\Models\Category;
use Illuminate\Pagination\Paginator;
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

        // হেডারের কার্ট আর উইশলিস্টের সংখ্যা
        View::composer('partials.header', function ($view) {
            $view->with('cartCount', (new CartService)->count());
            $view->with('wishCount', count(session('wishlist', [])));
            $view->with('menuCategories', Category::where('is_active', true)->orderBy('name')->get());
        });

        // পণ্যের কার্ডে হার্ট ভরা থাকবে কি না
        View::composer('partials.product-card', function ($view) {
            $view->with('wishIds', session('wishlist', []));
        });
    }
}

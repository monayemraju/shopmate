<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $selectedCats = array_filter((array) $request->input('cat', []));
        $selectedBrands = array_filter((array) $request->input('brand', []));
        $sort = $request->input('sort', 'default');

        // slider-er sorbocho dam, sob product er moddhe jeta sobcheye boro
        $maxPrice = (int) ceil(Product::where('is_active', true)->max('price') / 100) * 100;
        $currentMax = (int) $request->input('max', $maxPrice);

        $query = Product::where('is_active', true);

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        if (count($selectedCats) > 0) {
            $query->whereHas('category', function ($q) use ($selectedCats) {
                $q->whereIn('slug', $selectedCats);
            });
        }

        if (count($selectedBrands) > 0) {
            $query->whereHas('brand', function ($q) use ($selectedBrands) {
                $q->whereIn('slug', $selectedBrands);
            });
        }

        $query->where('price', '<=', $currentMax);

        if ($sort == 'low') {
            $query->orderBy('price');
        } elseif ($sort == 'high') {
            $query->orderByDesc('price');
        } elseif ($sort == 'rating') {
            $query->orderByDesc('rating');
        } elseif ($sort == 'name') {
            $query->orderBy('name');
        } else {
            $query->orderBy('id');
        }

        $products = $query->paginate(9)->withQueryString();

        return view('shop', [
            'products' => $products,
            'categories' => Category::where('is_active', true)->get(),
            'brands' => Brand::orderBy('name')->get(),
            'selectedCats' => $selectedCats,
            'selectedBrands' => $selectedBrands,
            'sort' => $sort,
            'maxPrice' => $maxPrice,
            'currentMax' => $currentMax,
        ]);
    }
}

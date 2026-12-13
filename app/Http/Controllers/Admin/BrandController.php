<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Support\Slug;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        return view('admin.brands', [
            'brands' => Brand::withCount('products')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:100']);

        $brand = new Brand();
        $brand->name = $data['name'];
        $brand->slug = Slug::make($data['name'], 'brands');
        $brand->save();

        return back()->with('success', 'Brand added');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate(['name' => 'required|string|max:100']);

        $brand = Brand::findOrFail($id);
        $brand->name = $data['name'];
        $brand->save();

        return back()->with('success', 'Brand updated');
    }

    public function destroy($id)
    {
        Brand::findOrFail($id)->delete();

        return back()->with('success', 'Brand deleted');
    }
}

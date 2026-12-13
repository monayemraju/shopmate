<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\Slug;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories', [
            'categories' => Category::withCount('products')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:100']);

        $category = new Category();
        $category->name = $data['name'];
        $category->slug = Slug::make($data['name'], 'categories');
        $category->save();

        return back()->with('success', 'Category added');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate(['name' => 'required|string|max:100']);

        $category = Category::findOrFail($id);
        $category->name = $data['name'];
        $category->is_active = $request->boolean('is_active');
        $category->save();

        return back()->with('success', 'Category updated');
    }

    public function destroy($id)
    {
        $category = Category::withCount('products')->findOrFail($id);

        // ক্যাটেগরি মুছলে তার সব পণ্য মুছে যেত, তাই আগে আটকে দিচ্ছি
        if ($category->products_count > 0) {
            return back()->with('error', 'This category still has products. Move or delete them first.');
        }

        $category->delete();

        return back()->with('success', 'Category deleted');
    }
}

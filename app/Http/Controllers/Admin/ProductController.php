<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Support\Slug;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('q')) {
            $q = $request->q;

            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', '%' . $q . '%')
                    ->orWhere('sku', 'like', '%' . $q . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        return view('admin.products.index', [
            'products' => $query->latest('id')->paginate(15)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->check($request);

        $this->save(new Product(), $data, $request);

        return redirect('/admin/products')->with('success', 'Product added');
    }

    public function edit($id)
    {
        return view('admin.products.form', [
            'product' => Product::with('images')->findOrFail($id),
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $data = $this->check($request, $product);

        $this->save($product, $data, $request);

        return redirect('/admin/products')->with('success', 'Product updated');
    }

    public function destroy($id)
    {
        $product = Product::with('images')->findOrFail($id);

        foreach ($product->images as $image) {
            $this->removeImage($image->path);
        }

        $this->removeImage($product->image);
        $product->delete();

        return redirect('/admin/products')->with('success', 'Product deleted');
    }

    public function destroyImage($id)
    {
        $image = ProductImage::findOrFail($id);

        $this->removeImage($image->path);
        $image->delete();

        return back()->with('success', 'Image removed');
    }

    // ফর্মের ডেটা ঠিক আছে কি না দেখে
    private function check(Request $request, ?Product $product = null)
    {
        // নতুন পণ্যে ছবি লাগবেই, বদলানোর সময় না দিলেও চলে
        $imageRule = $product ? 'nullable' : 'required';

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'description' => 'nullable|string|max:5000',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|gt:price',
            'stock' => 'required|integer|min:0',
            'sku' => ['nullable', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($product?->id)],
            'badge' => 'nullable|string|max:20',
            'sizes' => 'nullable|string|max:255',
            'colors' => 'nullable|array|max:8',
            'colors.*' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'image' => [$imageRule, 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gallery' => 'nullable|array|max:6',
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'old_price.gt' => 'The old price must be more than the current price',
            'sku.unique' => 'This SKU is already used by another product',
            'image.max' => 'The image must be 2 MB or smaller',
            'image.mimes' => 'The image must be a JPG, PNG or WebP file',
            'gallery.*.max' => 'Each extra image must be 2 MB or smaller',
            'gallery.*.mimes' => 'Extra images must be JPG, PNG or WebP files',
        ]);

        // আগের ছবি আর নতুন ছবি মিলিয়ে ৬টার বেশি হতে দেব না
        $existing = $product ? $product->images()->count() : 0;
        $newCount = count($request->file('gallery', []));

        if ($existing + $newCount > 6) {
            throw ValidationException::withMessages([
                'gallery' => 'A product can have up to 6 extra images',
            ]);
        }

        return $data;
    }

    private function save(Product $product, array $data, Request $request)
    {
        $product->category_id = $data['category_id'];
        $product->brand_id = $data['brand_id'] ?? null;
        $product->name = $data['name'];
        $product->description = $data['description'] ?? null;
        $product->price = $data['price'];
        $product->old_price = $data['old_price'] ?? null;
        $product->stock = $data['stock'];
        $product->sku = $data['sku'] ?? null;
        $product->badge = $data['badge'] ?? null;
        $product->sizes = $this->splitSizes($data['sizes'] ?? '');
        $product->colors = $data['colors'] ?? [];
        $product->is_featured = $request->boolean('is_featured');
        $product->is_active = $request->boolean('is_active');

        // slug শুধু নতুন পণ্যে বানাই, নাম বদলালেও পুরোনো লিংক ঠিক থাকে
        if (!$product->exists) {
            $product->slug = Slug::make($data['name'], 'products');
        }

        if ($request->hasFile('image')) {
            $this->removeImage($product->image);
            $product->image = $this->saveImage($request->file('image'));
        }

        $product->save();

        // গ্যালারির নতুন ছবিগুলো
        foreach ($request->file('gallery', []) as $file) {
            $product->images()->create(['path' => $this->saveImage($file)]);
        }
    }

    // "S, M, L" লেখাটাকে ['S', 'M', 'L'] তালিকা বানায়
    private function splitSizes(string $text): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $text))));
    }

    private function saveImage($file): string
    {
        $name = Str::random(20) . '.' . $file->extension();
        $file->move(public_path('uploads/products'), $name);

        return 'uploads/products/' . $name;
    }

    // শুধু আপলোড করা ছবি মুছি, টেমপ্লেটের নমুনা ছবি (assets/img) ছুঁই না
    private function removeImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            @unlink(public_path($path));
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'men' => 'Men',
            'women' => 'Women',
            'shoes' => 'Shoes',
            'bags' => 'Bags',
            'gadget' => 'Gadgets',
        ];

        foreach ($categories as $slug => $name) {
            Category::create(['name' => $name, 'slug' => $slug]);
        }

        foreach (['Urban', 'Stride', 'Luxa', 'Techy', 'Capco'] as $name) {
            Brand::create(['name' => $name, 'slug' => Str::slug($name)]);
        }

        // name, category, brand, price, old price, rating, image, badge, sizes, colors
        $products = [
            ['Classic Cotton T-Shirt', 'men', 'Urban', 2400, 3200, 4.5, 'p1.svg', 'Sale', ['S', 'M', 'L', 'XL'], ['#0f172a', '#ef4444', '#3b82f6']],
            ['Air Runner Sneakers', 'shoes', 'Stride', 8900, null, 5, 'p2.svg', 'New', ['39', '40', '41', '42', '43'], ['#0ea5e9', '#111827']],
            ['Leather Shoulder Bag', 'bags', 'Luxa', 12900, 15900, 4, 'p3.svg', 'Sale', ['One Size'], ['#f59e0b', '#78350f']],
            ['Smart Watch Series 6', 'gadget', 'Techy', 19900, null, 4.5, 'p4.svg', null, ['38mm', '42mm'], ['#10b981', '#334155']],
            ['Denim Jacket Slim Fit', 'men', 'Urban', 7400, 9500, 4, 'p5.svg', '-22%', ['S', 'M', 'L', 'XL'], ['#3b82f6', '#1e3a8a']],
            ['Sneakers Pro Edition', 'shoes', 'Stride', 11000, null, 4.5, 'p6.svg', 'Hot', ['40', '41', '42', '43', '44'], ['#ef4444', '#0f172a']],
            ['Baseball Cap Street', 'men', 'Capco', 1900, 2500, 3.5, 'p7.svg', 'Sale', ['One Size'], ['#8b5cf6', '#111827']],
            ['Smart Phone X20 Pro', 'gadget', 'Techy', 64900, 69900, 5, 'p8.svg', 'Top', ['128GB', '256GB'], ['#0f172a', '#64748b']],
            ['Basic Pullover Hoodie', 'women', 'Urban', 5400, null, 4, 'p9.svg', null, ['S', 'M', 'L'], ['#14b8a6', '#0f172a']],
            ['Canvas Tote Bag', 'bags', 'Luxa', 3400, 4400, 4.5, 'p10.svg', 'Sale', ['One Size'], ['#a855f7', '#f1f5f9']],
            ['Sport Watch Active', 'gadget', 'Techy', 14900, null, 4, 'p11.svg', 'New', ['S/M', 'L/XL'], ['#f43f5e', '#111827']],
            ['Canvas Casual Shoe', 'shoes', 'Stride', 5900, 7200, 3.5, 'p12.svg', '-18%', ['39', '40', '41', '42'], ['#64748b', '#0f172a']],
        ];

        foreach ($products as $i => $row) {
            [$name, $category, $brand, $price, $oldPrice, $rating, $image, $badge, $sizes, $colors] = $row;

            Product::create([
                'category_id' => Category::where('slug', $category)->value('id'),
                'brand_id' => Brand::where('name', $brand)->value('id'),
                'name' => $name,
                'slug' => Str::slug($name),
                'sku' => 'SM-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'description' => 'Comfortable, durable and designed for everyday use.',
                'price' => $price,
                'old_price' => $oldPrice,
                'badge' => $badge,
                'rating' => $rating,
                'stock' => 20,
                'image' => 'assets/img/' . $image,
                'sizes' => $sizes,
                'colors' => $colors,
                'is_featured' => $i < 8,
            ]);
        }
    }
}

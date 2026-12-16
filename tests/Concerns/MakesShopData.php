<?php

namespace Tests\Concerns;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

trait MakesShopData
{
    protected function makeUser(array $values = []): User
    {
        $user = new User();
        $user->name = $values['name'] ?? 'Test User';
        $user->email = $values['email'] ?? Str::random(8) . '@example.com';
        $user->phone = '01700000000';
        $user->role = $values['role'] ?? 'customer';
        $user->password = Hash::make('password');
        $user->save();

        return $user;
    }

    protected function makeProduct(array $values = []): Product
    {
        $category = Category::firstOrCreate(['slug' => 'test'], ['name' => 'Test']);
        $name = 'Product ' . Str::random(6);

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => $name,
            'slug' => Str::slug($name),
            'price' => 1000,
            'stock' => 10,
            'image' => 'assets/img/p1.svg',
        ], $values));
    }

    // কার্টে একটা পণ্য আগে থেকে রাখা অবস্থা (সেশনের ডেটা)
    protected function cartWith(Product $product, int $qty = 1, array $extra = []): array
    {
        return array_merge([
            'cart' => [
                $product->id . '||' => [
                    'product_id' => $product->id,
                    'size' => null,
                    'color' => null,
                    'qty' => $qty,
                ],
            ],
        ], $extra);
    }

    protected function makeOrder(User $user, array $values = []): Order
    {
        return Order::create(array_merge([
            'order_number' => 'T' . Str::upper(Str::random(8)),
            'user_id' => $user->id,
            'name' => 'Test User',
            'email' => $user->email,
            'phone' => '01700000000',
            'address' => 'Test Road',
            'city' => 'Dhaka',
            'shipping_zone' => 'dhaka',
            'subtotal' => 1000,
            'total' => 1060,
        ], $values));
    }
}

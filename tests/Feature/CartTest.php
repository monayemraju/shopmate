<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesShopData;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase, MakesShopData;

    public function test_a_product_can_be_added_to_the_cart()
    {
        $product = $this->makeProduct();

        $this->postJson('/cart/add', ['product_id' => $product->id, 'qty' => 2])
            ->assertOk()
            ->assertJson(['count' => 2]);
    }

    public function test_quantity_is_limited_by_stock()
    {
        $product = $this->makeProduct(['stock' => 3]);

        $this->postJson('/cart/add', ['product_id' => $product->id, 'qty' => 5])
            ->assertOk()
            ->assertJson(['count' => 3]);
    }

    public function test_an_out_of_stock_product_cannot_be_added()
    {
        $product = $this->makeProduct(['stock' => 0]);

        $this->postJson('/cart/add', ['product_id' => $product->id])
            ->assertStatus(422);
    }

    public function test_a_hidden_product_cannot_be_added()
    {
        $product = $this->makeProduct(['is_active' => false]);

        $this->postJson('/cart/add', ['product_id' => $product->id])
            ->assertNotFound();
    }

    public function test_cart_page_shows_the_total_from_database_prices()
    {
        $product = $this->makeProduct(['price' => 1500]);

        $this->withSession($this->cartWith($product, 2))
            ->get('/cart')
            ->assertOk()
            ->assertSee('3,000');
    }

    public function test_quantity_can_be_changed_but_not_above_stock()
    {
        $product = $this->makeProduct(['stock' => 4]);
        $key = $product->id . '||';

        $this->withSession($this->cartWith($product, 1))
            ->post('/cart/update', ['key' => $key, 'qty' => 3])
            ->assertSessionHas('cart.' . $key . '.qty', 3);

        $this->withSession($this->cartWith($product, 1))
            ->post('/cart/update', ['key' => $key, 'qty' => 9])
            ->assertSessionHas('cart.' . $key . '.qty', 4);
    }

    public function test_an_item_can_be_removed()
    {
        $product = $this->makeProduct();

        $this->withSession($this->cartWith($product, 2))
            ->post('/cart/remove', ['key' => $product->id . '||'])
            ->assertSessionMissing('cart.' . $product->id . '||');
    }
}

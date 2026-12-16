<?php

namespace Tests\Feature;

use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesShopData;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase, MakesShopData;

    private function orderWith($user, $product, string $status)
    {
        $order = $this->makeOrder($user, ['status' => $status]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 1000,
            'qty' => 1,
            'total' => 1000,
        ]);
    }

    public function test_only_customers_with_a_delivered_order_can_review()
    {
        $user = $this->makeUser();
        $product = $this->makeProduct();

        $this->actingAs($user)
            ->post('/product/' . $product->slug . '/review', ['rating' => 5])
            ->assertSessionHas('error');

        $this->orderWith($user, $product, 'pending');

        $this->actingAs($user)
            ->post('/product/' . $product->slug . '/review', ['rating' => 5])
            ->assertSessionHas('error');

        $this->assertEquals(0, Review::count());
    }

    public function test_a_verified_buyer_can_review_and_the_rating_is_updated()
    {
        $user = $this->makeUser();
        $product = $this->makeProduct();
        $this->orderWith($user, $product, 'delivered');

        $this->actingAs($user)
            ->post('/product/' . $product->slug . '/review', ['rating' => 4, 'comment' => 'Good'])
            ->assertRedirect('/product/' . $product->slug);

        $this->assertEquals(1, Review::count());
        $this->assertEquals(1, $product->fresh()->reviews_count);
        $this->assertEquals(4, $product->fresh()->rating);
    }

    public function test_reviewing_again_updates_the_old_review()
    {
        $user = $this->makeUser();
        $product = $this->makeProduct();
        $this->orderWith($user, $product, 'delivered');

        $this->actingAs($user)->post('/product/' . $product->slug . '/review', ['rating' => 5]);
        $this->actingAs($user)->post('/product/' . $product->slug . '/review', ['rating' => 2]);

        $this->assertEquals(1, Review::count());
        $this->assertEquals(2, $product->fresh()->rating);
    }

    public function test_rating_must_be_between_one_and_five()
    {
        $user = $this->makeUser();
        $product = $this->makeProduct();
        $this->orderWith($user, $product, 'delivered');

        $this->actingAs($user)
            ->post('/product/' . $product->slug . '/review', ['rating' => 6])
            ->assertSessionHasErrors('rating');
    }
}

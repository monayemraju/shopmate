<?php

namespace Tests\Feature;

use App\Mail\OrderPlaced;
use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\MakesShopData;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase, MakesShopData;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();

        // দোকানের সেটিংস টেস্টে নিজের মতো ঠিক করে নিচ্ছি, যাতে আপনার আসল সেটিংসে টেস্ট না ভাঙে
        config([
            'shop.shipping_dhaka' => 60,
            'shop.shipping_outside' => 120,
            'shop.free_shipping_over' => 100000,
            'shop.tax_rate' => 0,
        ]);
    }

    private function data(array $extra = []): array
    {
        return array_merge([
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'phone' => '01712345678',
            'address' => 'House 1, Road 2',
            'city' => 'Dhaka',
            'zone' => 'dhaka',
            'payment_method' => 'cod',
            'agree' => '1',
        ], $extra);
    }

    public function test_guests_are_sent_to_login()
    {
        $this->get('/checkout')->assertRedirect(route('login'));
    }

    public function test_empty_cart_goes_back_to_the_cart_page()
    {
        $this->actingAs($this->makeUser())
            ->get('/checkout')
            ->assertRedirect('/cart');
    }

    public function test_an_order_is_created_and_stock_is_reduced()
    {
        $user = $this->makeUser();
        $product = $this->makeProduct(['price' => 1500, 'stock' => 5]);

        $response = $this->actingAs($user)
            ->withSession($this->cartWith($product, 2))
            ->post('/checkout', $this->data());

        $order = Order::first();

        $response->assertRedirect('/orders/' . $order->order_number);
        $this->assertEquals(3000, $order->subtotal);
        $this->assertEquals(60, $order->shipping);
        $this->assertEquals(3060, $order->total);
        $this->assertEquals(3, $product->fresh()->stock);
        $this->assertEquals(1, $order->items()->count());
        $response->assertSessionMissing('cart');

        Mail::assertSent(OrderPlaced::class);
    }

    public function test_delivery_charge_depends_on_the_area()
    {
        $user = $this->makeUser();
        $product = $this->makeProduct(['price' => 1000]);

        $this->actingAs($user)
            ->withSession($this->cartWith($product))
            ->post('/checkout', $this->data(['zone' => 'outside']));

        $this->assertEquals(120, Order::first()->shipping);
    }

    public function test_price_cannot_be_changed_from_the_form()
    {
        $user = $this->makeUser();
        $product = $this->makeProduct(['price' => 1500]);

        $this->actingAs($user)
            ->withSession($this->cartWith($product, 2))
            ->post('/checkout', $this->data(['price' => 1, 'subtotal' => 1, 'total' => 1]));

        $this->assertEquals(3000, Order::first()->subtotal);
    }

    public function test_order_is_refused_when_stock_is_not_enough()
    {
        $user = $this->makeUser();
        $product = $this->makeProduct(['stock' => 5]);
        $session = $this->cartWith($product, 2);

        $product->update(['stock' => 1]);

        $this->actingAs($user)
            ->withSession($session)
            ->post('/checkout', $this->data())
            ->assertSessionHas('error');

        $this->assertEquals(0, Order::count());
        $this->assertEquals(1, $product->fresh()->stock);
    }

    public function test_invalid_phone_number_is_rejected()
    {
        $user = $this->makeUser();
        $product = $this->makeProduct();

        $this->actingAs($user)
            ->withSession($this->cartWith($product))
            ->post('/checkout', $this->data(['phone' => '12345']))
            ->assertSessionHasErrors('phone');

        $this->assertEquals(0, Order::count());
    }

    public function test_coupon_discount_is_saved_on_the_order()
    {
        Coupon::create(['code' => 'TEN', 'type' => 'percent', 'value' => 10]);
        $user = $this->makeUser();
        $product = $this->makeProduct(['price' => 1000]);

        $this->actingAs($user)
            ->withSession($this->cartWith($product, 2, ['coupon' => 'TEN']))
            ->post('/checkout', $this->data());

        $order = Order::first();

        $this->assertEquals(200, $order->discount);
        $this->assertSame('TEN', $order->coupon_code);
        $this->assertEquals(1860, $order->total);
        $this->assertEquals(1, Coupon::first()->used_count);
    }

    public function test_online_payment_is_refused_when_the_gateway_is_not_set_up()
    {
        config(['services.aamarpay.store_id' => null]);
        $user = $this->makeUser();
        $product = $this->makeProduct();

        $this->actingAs($user)
            ->withSession($this->cartWith($product))
            ->post('/checkout', $this->data(['payment_method' => 'online']))
            ->assertSessionHas('error');

        $this->assertEquals(0, Order::count());
    }

    public function test_online_order_sends_the_customer_to_the_gateway()
    {
        config([
            'services.aamarpay.store_id' => 'aamarpaytest',
            'services.aamarpay.signature_key' => 'test-key',
            'services.aamarpay.sandbox' => true,
        ]);

        Http::fake([
            'sandbox.aamarpay.com/*' => Http::response([
                'result' => 'true',
                'payment_url' => 'https://pay.example.test/go',
            ]),
        ]);

        $user = $this->makeUser();
        $product = $this->makeProduct();

        $response = $this->actingAs($user)
            ->withSession($this->cartWith($product))
            ->post('/checkout', $this->data(['payment_method' => 'online']));

        $order = Order::first();

        $response->assertRedirect('https://pay.example.test/go');
        $this->assertSame('online', $order->payment_method);
        $this->assertSame('pending', $order->payment_status);
        $this->assertStringStartsWith($order->order_number, $order->transaction_id);
    }

    public function test_a_customer_cannot_open_another_customers_order()
    {
        $owner = $this->makeUser();
        $other = $this->makeUser();
        $order = $this->makeOrder($owner);

        $this->actingAs($owner)->get('/orders/' . $order->order_number)->assertOk();
        $this->actingAs($other)->get('/orders/' . $order->order_number)->assertNotFound();
    }
}

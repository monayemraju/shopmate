<?php

namespace Tests\Feature;

use App\Mail\OrderStatusChanged;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\MakesShopData;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase, MakesShopData;

    public function test_guests_are_sent_to_login()
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_customers_cannot_open_the_admin_panel()
    {
        $this->actingAs($this->makeUser())->get('/admin')->assertForbidden();
    }

    public function test_admins_can_open_the_admin_panel()
    {
        $admin = $this->makeUser(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/orders')->assertOk();
        $this->actingAs($admin)->get('/admin/products')->assertOk();
    }

    public function test_cancelling_an_order_returns_the_stock()
    {
        Mail::fake();

        $admin = $this->makeUser(['role' => 'admin']);
        $product = $this->makeProduct(['stock' => 5]);
        $order = $this->makeOrder($this->makeUser());
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 1000,
            'qty' => 2,
            'total' => 2000,
        ]);

        $this->actingAs($admin)->post('/admin/orders/' . $order->id, [
            'status' => 'cancelled',
            'payment_status' => 'pending',
        ]);

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertEquals(7, $product->fresh()->stock);
        Mail::assertSent(OrderStatusChanged::class);
    }

    public function test_a_cancelled_order_cannot_be_changed_again()
    {
        Mail::fake();

        $admin = $this->makeUser(['role' => 'admin']);
        $product = $this->makeProduct(['stock' => 5]);
        $order = $this->makeOrder($this->makeUser(), ['status' => 'cancelled']);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 1000,
            'qty' => 2,
            'total' => 2000,
        ]);

        $this->actingAs($admin)
            ->post('/admin/orders/' . $order->id, ['status' => 'delivered', 'payment_status' => 'pending'])
            ->assertSessionHas('error');

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertEquals(5, $product->fresh()->stock);
    }

    public function test_delivering_a_cash_on_delivery_order_marks_it_as_paid()
    {
        Mail::fake();

        $admin = $this->makeUser(['role' => 'admin']);
        $order = $this->makeOrder($this->makeUser());

        $this->actingAs($admin)->post('/admin/orders/' . $order->id, [
            'status' => 'delivered',
            'payment_status' => 'pending',
        ]);

        $this->assertSame('paid', $order->fresh()->payment_status);
    }
}

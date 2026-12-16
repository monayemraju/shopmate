<?php

namespace Tests\Feature;

use App\Models\Coupon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesShopData;
use Tests\TestCase;

class CouponTest extends TestCase
{
    use RefreshDatabase, MakesShopData;

    private function coupon(array $values = []): Coupon
    {
        return Coupon::create(array_merge([
            'code' => 'TEST',
            'type' => 'percent',
            'value' => 10,
        ], $values));
    }

    public function test_percent_discount_is_calculated()
    {
        $this->assertEquals(200, $this->coupon()->discountFor(2000));
    }

    public function test_percent_discount_respects_the_maximum()
    {
        $coupon = $this->coupon(['max_discount' => 150]);

        $this->assertEquals(150, $coupon->discountFor(2000));
    }

    public function test_fixed_discount_never_exceeds_the_subtotal()
    {
        $coupon = $this->coupon(['type' => 'fixed', 'value' => 500]);

        $this->assertEquals(300, $coupon->discountFor(300));
    }

    public function test_minimum_order_is_checked()
    {
        $coupon = $this->coupon(['min_order' => 1000]);

        $this->assertNotNull($coupon->check(500));
        $this->assertNull($coupon->check(1500));
    }

    public function test_expired_coupon_is_rejected()
    {
        $coupon = $this->coupon(['expires_at' => now()->subDay()->toDateString()]);

        $this->assertSame('This coupon has expired', $coupon->check(1000));
    }

    public function test_coupon_still_works_on_its_last_day()
    {
        $coupon = $this->coupon(['expires_at' => now()->toDateString()]);

        $this->assertNull($coupon->check(1000));
    }

    public function test_coupon_that_has_not_started_is_rejected()
    {
        $coupon = $this->coupon(['starts_at' => now()->addDay()->toDateString()]);

        $this->assertSame('This coupon is not active yet', $coupon->check(1000));
    }

    public function test_inactive_coupon_is_rejected()
    {
        $coupon = $this->coupon(['is_active' => false]);

        $this->assertSame('This coupon is not active', $coupon->check(1000));
    }

    public function test_usage_limit_is_enforced()
    {
        $coupon = $this->coupon(['max_uses' => 1, 'used_count' => 1]);

        $this->assertSame('This coupon has been fully used', $coupon->check(1000));
    }

    public function test_a_customer_can_use_a_coupon_only_once()
    {
        $user = $this->makeUser();
        $coupon = $this->coupon();
        $this->makeOrder($user, ['coupon_code' => 'TEST']);

        $this->assertSame('You have already used this coupon', $coupon->check(1000, $user));
    }

    public function test_a_cancelled_order_does_not_count_as_a_use()
    {
        $user = $this->makeUser();
        $coupon = $this->coupon();
        $this->makeOrder($user, ['coupon_code' => 'TEST', 'status' => 'cancelled']);

        $this->assertNull($coupon->check(1000, $user));
    }

    public function test_coupon_can_be_applied_in_the_cart()
    {
        $this->coupon(['code' => 'WELCOME10']);
        $product = $this->makeProduct(['price' => 1000]);

        $this->withSession($this->cartWith($product, 2))
            ->post('/cart/coupon', ['code' => 'welcome10'])
            ->assertSessionHas('coupon', 'WELCOME10');
    }

    public function test_unknown_coupon_is_rejected_in_the_cart()
    {
        $product = $this->makeProduct();

        $this->withSession($this->cartWith($product))
            ->post('/cart/coupon', ['code' => 'NOPE'])
            ->assertSessionHas('error', 'This coupon code is not valid')
            ->assertSessionMissing('coupon');
    }

    public function test_cart_page_shows_the_discount()
    {
        $this->coupon(['code' => 'WELCOME10']);
        $product = $this->makeProduct(['price' => 1000]);

        $this->withSession($this->cartWith($product, 2, ['coupon' => 'WELCOME10']))
            ->get('/cart')
            ->assertSee('Discount (WELCOME10)')
            ->assertSee('-৳200');
    }

        public function test_percent_discount_keeps_two_decimals()
    {
        $coupon = $this->coupon(['value' => 15]);

        $this->assertEquals(149.85, $coupon->discountFor(999));
    }
}

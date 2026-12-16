<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\MakesShopData;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase, MakesShopData;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.aamarpay.store_id' => 'aamarpaytest',
            'services.aamarpay.signature_key' => 'test-key',
            'services.aamarpay.sandbox' => true,
        ]);
    }

    private function onlineOrder(): Order
    {
        return $this->makeOrder($this->makeUser(), [
            'payment_method' => 'online',
            'transaction_id' => 'TX-1',
            'total' => 1060,
        ]);
    }

    private function gatewayReplies(array $data, int $status = 200): void
    {
        Http::fake(['sandbox.aamarpay.com/*' => Http::response($data, $status)]);
    }

    public function test_a_verified_payment_marks_the_order_as_paid()
    {
        $order = $this->onlineOrder();
        $this->gatewayReplies(['pay_status' => 'Successful', 'mer_txnid' => 'TX-1', 'amount_bdt' => '1060.00']);

        $this->post('/payment/success', ['mer_txnid' => 'TX-1'])
            ->assertRedirect('/orders/' . $order->order_number . '?payment=paid');

        $this->assertSame('paid', $order->fresh()->payment_status);
    }

    public function test_a_wrong_amount_does_not_mark_the_order_as_paid()
    {
        $order = $this->onlineOrder();
        $this->gatewayReplies(['pay_status' => 'Successful', 'mer_txnid' => 'TX-1', 'amount_bdt' => '10.00']);

        $this->post('/payment/success', ['mer_txnid' => 'TX-1'])
            ->assertRedirect('/orders/' . $order->order_number . '?payment=unconfirmed');

        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_a_failed_payment_is_marked_as_failed()
    {
        $order = $this->onlineOrder();
        $this->gatewayReplies(['pay_status' => 'Failed', 'mer_txnid' => 'TX-1', 'amount_bdt' => '1060.00']);

        $this->post('/payment/success', ['mer_txnid' => 'TX-1'])
            ->assertRedirect('/orders/' . $order->order_number . '?payment=failed');

        $this->assertSame('failed', $order->fresh()->payment_status);
    }

    public function test_the_order_stays_unpaid_when_the_gateway_cannot_be_reached()
    {
        $order = $this->onlineOrder();
        $this->gatewayReplies(['error' => 'down'], 500);

        $this->post('/payment/success', ['mer_txnid' => 'TX-1'])
            ->assertRedirect('/orders/' . $order->order_number . '?payment=unconfirmed');

        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_an_unknown_transaction_is_ignored()
    {
        $this->post('/payment/success', ['mer_txnid' => 'NOPE'])->assertRedirect('/');
    }

    public function test_cancel_keeps_the_order_unpaid()
    {
        $order = $this->onlineOrder();

        $this->post('/payment/cancel', ['mer_txnid' => 'TX-1'])
            ->assertRedirect('/orders/' . $order->order_number . '?payment=cancelled');

        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_fail_marks_the_order_as_failed()
    {
        $order = $this->onlineOrder();

        $this->post('/payment/fail', ['mer_txnid' => 'TX-1']);

        $this->assertSame('failed', $order->fresh()->payment_status);
    }
}

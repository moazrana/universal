<?php

namespace Tests\Feature;

use App\Mail\NewOrderAdminMail;
use App\Mail\OrderConfirmationMail;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SafepayWebhookTest extends TestCase
{
    use RefreshDatabase;

    private const WEBHOOK_SECRET = 'test-webhook-secret';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'payments.safepay.enabled' => true,
            'payments.safepay.environment' => 'sandbox',
            'payments.safepay.apiKey' => 'test-api-key',
            'payments.safepay.v1Secret' => 'test-v1-secret',
            'payments.safepay.webhookSecret' => self::WEBHOOK_SECRET,
        ]);
    }

    private function makeAwaitingPaymentOrder(float $total = 1200.00): Order
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create(['stock_quantity' => 10]);

        $order = Order::create([
            'order_number' => 'MTC-2026-00001',
            'status' => 'awaiting_payment',
            'subtotal' => $total,
            'shipping_cost' => 0,
            'tax' => 0,
            'discount' => 0,
            'total' => $total,
            'currency' => 'PKR',
            'payment_method' => 'safepay',
            'payment_status' => 'unpaid',
            'billing_address' => ['email' => 'customer@example.com', 'phone' => '03001234567'],
            'shipping_address' => ['line1' => 'Street 1', 'city' => 'Lahore', 'province' => 'Punjab', 'country' => 'PK', 'phone' => '03001234567'],
            'placed_at' => now(),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'sku' => $product->sku,
            'unit_price' => $total,
            'quantity' => 1,
            'line_total' => $total,
        ]);

        $order->payments()->create([
            'gateway' => 'safepay',
            'status' => 'pending',
            'amount' => $total,
        ]);

        return $order;
    }

    private function signedPayload(array $data): array
    {
        $payload = ['event' => 'tracker.completed', 'data' => $data];
        $body = json_encode($payload);
        // Mirrors Safepay\Verify::webhook(): HMAC-SHA512 over the `data` object only.
        $signature = hash_hmac('sha512', json_encode($data, JSON_UNESCAPED_SLASHES), self::WEBHOOK_SECRET);

        return [$body, $signature];
    }

    public function test_valid_webhook_marks_order_paid_and_decrements_stock(): void
    {
        Mail::fake();
        $order = $this->makeAwaitingPaymentOrder();
        $product = $order->items->first()->product;

        [$body, $signature] = $this->signedPayload([
            'order_id' => $order->order_number,
            'tracker' => 'trk_123',
            'amount' => (float) $order->total,
            'state' => 'TRACKER_ENDED',
        ]);

        $response = $this->call('POST', route('webhooks.safepay'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_SFPY_SIGNATURE' => $signature,
        ], $body);

        $response->assertNoContent();

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('processing', $order->status);
        $this->assertSame(9, $product->fresh()->stock_quantity);
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'gateway' => 'safepay', 'status' => 'paid', 'gateway_txn_id' => 'trk_123']);
        Mail::assertSent(OrderConfirmationMail::class);
        Mail::assertSent(NewOrderAdminMail::class);
    }

    public function test_duplicate_webhook_is_idempotent(): void
    {
        Mail::fake();
        $order = $this->makeAwaitingPaymentOrder();
        $product = $order->items->first()->product;

        [$body, $signature] = $this->signedPayload([
            'order_id' => $order->order_number,
            'tracker' => 'trk_123',
            'amount' => (float) $order->total,
            'state' => 'TRACKER_ENDED',
        ]);

        $headers = ['CONTENT_TYPE' => 'application/json', 'HTTP_X_SFPY_SIGNATURE' => $signature];

        $this->call('POST', route('webhooks.safepay'), [], [], [], $headers, $body)->assertNoContent();
        $this->call('POST', route('webhooks.safepay'), [], [], [], $headers, $body)->assertNoContent();

        $this->assertSame(9, $product->fresh()->stock_quantity);
        Mail::assertSent(OrderConfirmationMail::class, 1);
        Mail::assertSent(NewOrderAdminMail::class, 1);
    }

    public function test_webhook_with_invalid_signature_is_rejected(): void
    {
        $order = $this->makeAwaitingPaymentOrder();

        [$body] = $this->signedPayload([
            'order_id' => $order->order_number,
            'tracker' => 'trk_123',
            'amount' => (float) $order->total,
            'state' => 'TRACKER_ENDED',
        ]);

        $response = $this->call('POST', route('webhooks.safepay'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_SFPY_SIGNATURE' => 'not-the-right-signature',
        ], $body);

        $response->assertStatus(400);
        $this->assertSame('unpaid', $order->fresh()->payment_status);
    }

    public function test_webhook_with_mismatched_amount_is_rejected(): void
    {
        $order = $this->makeAwaitingPaymentOrder(total: 1200.00);

        [$body, $signature] = $this->signedPayload([
            'order_id' => $order->order_number,
            'tracker' => 'trk_123',
            'amount' => 1.00,
            'state' => 'TRACKER_ENDED',
        ]);

        $response = $this->call('POST', route('webhooks.safepay'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_SFPY_SIGNATURE' => $signature,
        ], $body);

        $response->assertStatus(422);
        $this->assertSame('unpaid', $order->fresh()->payment_status);
    }

    public function test_webhook_for_unknown_order_returns_404(): void
    {
        [$body, $signature] = $this->signedPayload([
            'order_id' => 'MTC-2026-99999',
            'tracker' => 'trk_123',
            'amount' => 100.0,
            'state' => 'TRACKER_ENDED',
        ]);

        $response = $this->call('POST', route('webhooks.safepay'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_SFPY_SIGNATURE' => $signature,
        ], $body);

        $response->assertStatus(404);
    }
}

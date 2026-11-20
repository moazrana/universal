<?php

namespace Tests\Feature;

use App\Mail\NewOrderAdminMail;
use App\Mail\OrderConfirmationMail;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function checkoutPayload(array $overrides = []): array
    {
        return array_merge([
            'email' => 'guest@example.com',
            'phone' => '03001234567',
            'shipping_line1' => 'Street 1',
            'shipping_city' => 'Lahore',
            'shipping_province' => 'punjab',
            'payment_method' => 'cod',
        ], $overrides);
    }

    public function test_customer_can_check_out_with_cash_on_delivery(): void
    {
        Mail::fake();

        $customer = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create(['stock_quantity' => 10]);

        $this->actingAs($customer)->post(route('cart.items.store'), ['product_id' => $product->id, 'quantity' => 2]);

        $response = $this->actingAs($customer)->post(route('checkout.store'), $this->checkoutPayload());

        $this->assertDatabaseHas('orders', [
            'payment_method' => 'cod',
            'status' => 'pending',
            'payment_status' => 'cod_pending',
        ]);
        $this->assertDatabaseHas('payments', ['gateway' => 'cod', 'status' => 'cod_pending']);
        $this->assertSame(8, $product->fresh()->stock_quantity);

        $response->assertRedirect();
        Mail::assertSent(OrderConfirmationMail::class, fn ($mail) => $mail->hasTo('guest@example.com'));
        Mail::assertSent(NewOrderAdminMail::class, fn ($mail) => $mail->hasTo(config('mail.order_notification_address')));

        $order = Order::firstOrFail();
        $html = (new NewOrderAdminMail($order))->render();
        $this->assertStringContainsString($order->order_number, $html);
        $this->assertStringContainsString('03001234567', $html);
        $this->assertStringContainsString(route('admin.orders.show', $order), $html);
    }

    public function test_cod_checkout_empties_the_cart(): void
    {
        Mail::fake();

        $customer = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create(['stock_quantity' => 10]);

        $this->actingAs($customer)->post(route('cart.items.store'), ['product_id' => $product->id, 'quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), $this->checkoutPayload());

        $this->actingAs($customer)->get(route('cart.index'))->assertSee('cart is empty', false);
    }

    public function test_checkout_snapshots_the_chosen_variation_and_decrements_its_stock(): void
    {
        Mail::fake();

        $customer = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create(['is_active' => true, 'stock_quantity' => 0]);

        $attribute = $product->productAttributes()->create(['name' => 'Size', 'sort_order' => 0]);
        $small = $attribute->values()->create(['value' => 'Small', 'sort_order' => 0]);

        $variation = $product->variations()->create([
            'sku' => 'VAR-S', 'price' => 400, 'stock_quantity' => 5,
            'stock_status' => 'in_stock', 'manage_stock' => true, 'is_active' => true, 'sort_order' => 0,
        ]);
        $variation->attributeValues()->sync([$small->id]);
        $product->update(['has_variations' => true]);

        $this->actingAs($customer)->post(route('cart.items.store'), [
            'product_id' => $product->id, 'product_variation_id' => $variation->id, 'quantity' => 2,
        ]);

        $this->actingAs($customer)->post(route('checkout.store'), $this->checkoutPayload());

        $this->assertDatabaseHas('order_items', [
            'product_variation_id' => $variation->id,
            'variation_label' => 'Size: Small',
            'sku' => 'VAR-S',
            'unit_price' => 400,
            'quantity' => 2,
        ]);

        // The variation's own stock decremented, not the base product's.
        $this->assertSame(3, $variation->fresh()->stock_quantity);
        $this->assertSame(0, $product->fresh()->stock_quantity);
    }

    public function test_safepay_is_rejected_when_not_enabled(): void
    {
        config(['payments.safepay.enabled' => false]);

        $customer = User::factory()->create();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create(['stock_quantity' => 10]);
        $this->actingAs($customer)->post(route('cart.items.store'), ['product_id' => $product->id, 'quantity' => 1]);

        $response = $this->actingAs($customer)->post(route('checkout.store'), $this->checkoutPayload(['payment_method' => 'safepay']));

        $response->assertSessionHasErrors('payment_method');
    }
}

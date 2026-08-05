<?php

namespace Tests\Feature;

use App\Mail\OrderConfirmationMail;
use App\Models\Category;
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
        Mail::assertQueued(OrderConfirmationMail::class);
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

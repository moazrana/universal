<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private function makeOrder(array $attributes = []): Order
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create();

        $order = Order::create(array_merge([
            'order_number' => 'MTC-2026-00001',
            'status' => 'pending',
            'subtotal' => 1000,
            'shipping_cost' => 200,
            'tax' => 0,
            'discount' => 0,
            'total' => 1200,
            'currency' => 'PKR',
            'payment_method' => 'cod',
            'payment_status' => 'cod_pending',
            'billing_address' => ['email' => 'customer@example.com', 'phone' => '03001234567'],
            'shipping_address' => ['line1' => 'Street 1', 'city' => 'Lahore', 'province' => 'Punjab', 'country' => 'PK', 'phone' => '03001234567'],
            'placed_at' => now(),
        ], $attributes));

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'sku' => $product->sku,
            'unit_price' => 1000,
            'quantity' => 1,
            'line_total' => 1000,
        ]);

        return $order;
    }

    private function admin(): User
    {
        Role::findOrCreate('admin');
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        return $admin;
    }

    public function test_guest_cannot_access_admin_orders(): void
    {
        $order = $this->makeOrder();

        $this->get('/admin/orders')->assertRedirect('/root');
        $this->get(route('admin.orders.show', $order))->assertRedirect('/root');
    }

    public function test_customer_without_role_is_forbidden_from_admin_orders(): void
    {
        $customer = User::factory()->create();
        $order = $this->makeOrder();

        $this->actingAs($customer)->get(route('admin.orders.show', $order))->assertForbidden();
    }

    public function test_admin_can_list_and_filter_orders(): void
    {
        $admin = $this->admin();
        $this->makeOrder(['order_number' => 'MTC-2026-00001', 'status' => 'pending']);
        $this->makeOrder(['order_number' => 'MTC-2026-00002', 'status' => 'completed']);

        $response = $this->actingAs($admin)->get(route('admin.orders.index', ['status' => 'completed']));

        $response->assertOk();
        $response->assertSee('MTC-2026-00002');
        $response->assertDontSee('MTC-2026-00001');
    }

    public function test_admin_can_search_orders_by_order_number(): void
    {
        $admin = $this->admin();
        $this->makeOrder(['order_number' => 'MTC-2026-00001']);
        $this->makeOrder(['order_number' => 'MTC-2026-00002']);

        $response = $this->actingAs($admin)->get(route('admin.orders.index', ['q' => 'MTC-2026-00002']));

        $response->assertOk();
        $response->assertSee('MTC-2026-00002');
        $response->assertDontSee('MTC-2026-00001');
    }

    public function test_order_urls_use_a_random_public_id_not_the_numeric_id(): void
    {
        $order = $this->makeOrder();

        $this->assertMatchesRegularExpression('/^[0-9A-HJKMNP-TV-Z]{26}$/', $order->public_id);
        $this->assertStringEndsWith('/admin/orders/'.$order->public_id, route('admin.orders.show', $order));
        $this->assertStringEndsWith('/checkout/confirmation/'.$order->public_id, route('checkout.confirmation', $order));

        $admin = $this->admin();
        $this->actingAs($admin)->get(route('admin.orders.show', $order))->assertOk()->assertSee($order->order_number);
        // Links already sent out with the old numeric id keep working.
        $this->actingAs($admin)->get('/admin/orders/'.$order->id)->assertOk()->assertSee($order->order_number);
    }

    public function test_confirmation_page_still_needs_the_buyer_session_with_the_public_id(): void
    {
        $order = $this->makeOrder();

        $this->get(route('checkout.confirmation', $order))->assertForbidden();
    }

    public function test_admin_can_view_order_detail(): void
    {
        $admin = $this->admin();
        $order = $this->makeOrder();

        $response = $this->actingAs($admin)->get(route('admin.orders.show', $order));

        $response->assertOk();
        $response->assertSee($order->order_number);
        $response->assertSee('customer@example.com');
    }

    public function test_admin_can_update_order_status_and_note(): void
    {
        $admin = $this->admin();
        $order = $this->makeOrder();

        $response = $this->actingAs($admin)->patch(route('admin.orders.update', $order), [
            'status' => 'shipped',
            'payment_status' => 'cod_pending',
            'admin_note' => 'Dispatched via Leopards.',
        ]);

        $response->assertRedirect(route('admin.orders.show', $order));
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'shipped',
            'admin_note' => 'Dispatched via Leopards.',
        ]);
    }

    public function test_marking_cod_order_paid_updates_the_payment_record(): void
    {
        $admin = $this->admin();
        $order = $this->makeOrder();
        $order->payments()->create([
            'gateway' => 'cod',
            'status' => 'cod_pending',
            'amount' => $order->total,
        ]);

        $this->actingAs($admin)->patch(route('admin.orders.update', $order), [
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'gateway' => 'cod',
            'status' => 'paid',
        ]);
    }

    public function test_admin_can_print_invoice(): void
    {
        $admin = $this->admin();
        $order = $this->makeOrder();

        $response = $this->actingAs($admin)->get(route('admin.orders.invoice', $order));

        $response->assertOk();
        $response->assertSee($order->order_number);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $admin = $this->admin();
        $order = $this->makeOrder();

        $response = $this->actingAs($admin)->patch(route('admin.orders.update', $order), [
            'status' => 'not-a-real-status',
            'payment_status' => 'unpaid',
        ]);

        $response->assertSessionHasErrors('status');
    }
}

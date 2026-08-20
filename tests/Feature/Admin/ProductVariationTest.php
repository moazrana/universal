<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProductVariationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        Role::findOrCreate('admin');
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        return $admin;
    }

    private function productPayload(array $overrides = []): array
    {
        return array_merge([
            'category_id' => Category::factory()->create()->id,
            'name' => 'Lab Glass Bottle',
            'sku' => 'BTL-BASE',
            'price' => 100,
            'stock_quantity' => 0,
            'stock_status' => 'in_stock',
        ], $overrides);
    }

    public function test_guest_cannot_create_products(): void
    {
        $this->post(route('admin.products.store'), $this->productPayload())->assertRedirect('/root');
    }

    public function test_admin_can_create_a_product_with_variations(): void
    {
        $admin = $this->admin();

        $payload = $this->productPayload([
            'attributes' => [
                ['name' => 'Size', 'values' => ['Small', 'Large']],
            ],
            'variations' => [
                [
                    'attribute_value_indexes' => [0],
                    'sku' => 'BTL-S',
                    'price' => 450,
                    'stock_quantity' => 20,
                    'stock_status' => 'in_stock',
                    'manage_stock' => 1,
                    'is_active' => 1,
                ],
                [
                    'attribute_value_indexes' => [1],
                    'sku' => 'BTL-L',
                    'price' => 750,
                    'stock_quantity' => 10,
                    'stock_status' => 'in_stock',
                    'manage_stock' => 1,
                    'is_active' => 1,
                ],
            ],
        ]);

        $response = $this->actingAs($admin)->post(route('admin.products.store'), $payload);

        $product = Product::where('sku', 'BTL-BASE')->firstOrFail();
        $response->assertRedirect(route('admin.products.edit', $product));

        $this->assertTrue($product->fresh()->has_variations);
        $this->assertCount(2, $product->variations);
        $this->assertDatabaseHas('product_variations', ['sku' => 'BTL-S', 'price' => 450]);
        $this->assertDatabaseHas('product_variations', ['sku' => 'BTL-L', 'price' => 750]);
        $this->assertSame('Size: Small', $product->variations()->where('sku', 'BTL-S')->first()->label());
    }

    public function test_removing_a_variation_row_on_update_deletes_it(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create();

        $this->actingAs($admin)->put(route('admin.products.update', $product), $this->productPayload([
            'category_id' => $category->id,
            'sku' => $product->sku,
            'attributes' => [
                ['name' => 'Size', 'values' => ['Small', 'Large']],
            ],
            'variations' => [
                ['attribute_value_indexes' => [0], 'sku' => 'BTL-S', 'price' => 450, 'stock_quantity' => 20, 'stock_status' => 'in_stock', 'manage_stock' => 1, 'is_active' => 1],
                ['attribute_value_indexes' => [1], 'sku' => 'BTL-L', 'price' => 750, 'stock_quantity' => 10, 'stock_status' => 'in_stock', 'manage_stock' => 1, 'is_active' => 1],
            ],
        ]));

        $this->assertCount(2, $product->fresh()->variations);
        $smallVariationId = $product->variations()->where('sku', 'BTL-S')->firstOrFail()->id;

        // Resubmit with only the "Small" variation and its attribute value present.
        $this->actingAs($admin)->put(route('admin.products.update', $product), $this->productPayload([
            'category_id' => $category->id,
            'sku' => $product->sku,
            'attributes' => [
                ['name' => 'Size', 'values' => ['Small']],
            ],
            'variations' => [
                ['id' => $smallVariationId, 'attribute_value_indexes' => [0], 'sku' => 'BTL-S', 'price' => 450, 'stock_quantity' => 20, 'stock_status' => 'in_stock', 'manage_stock' => 1, 'is_active' => 1],
            ],
        ]));

        $product->refresh();
        $this->assertCount(1, $product->variations);
        // Soft-deleted, not hard-deleted — order_items.product_variation_id
        // is nullOnDelete, but a row that's still soft-deletable keeps
        // historical order references resolvable via withTrashed().
        $this->assertSoftDeleted('product_variations', ['sku' => 'BTL-L']);
    }

    public function test_a_product_without_variations_is_unaffected(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('admin.products.store'), $this->productPayload());

        $product = Product::where('sku', 'BTL-BASE')->firstOrFail();
        $response->assertRedirect(route('admin.products.edit', $product));
        $this->assertFalse($product->has_variations);
        $this->assertCount(0, $product->variations);
    }
}

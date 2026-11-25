<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads(): void
    {
        $this->get('/')->assertStatus(200);
    }

    public function test_home_page_shows_up_to_five_categories_including_imported_subcategories(): void
    {
        $equipment = Category::factory()->create(['name' => 'Laboratory Equipment', 'parent_id' => null]);
        Category::factory()->create(['name' => 'Glassware', 'parent_id' => null]);

        foreach (['Lab Chemicals', 'Lab Consumables', 'Physics Apparatus'] as $name) {
            $sub = Category::factory()->create(['name' => $name, 'parent_id' => $equipment->id]);
            Product::factory()->for($sub)->create(['is_active' => true]);
        }

        $empty = Category::factory()->create(['name' => 'Empty Subcategory', 'parent_id' => $equipment->id]);
        $hidden = Category::factory()->create(['name' => 'Hidden Category', 'parent_id' => null, 'is_active' => false]);

        $response = $this->get('/')->assertOk();

        foreach (['Laboratory Equipment', 'Glassware', 'Lab Chemicals', 'Lab Consumables', 'Physics Apparatus'] as $name) {
            $response->assertSee($name);
        }
        $response->assertDontSee($empty->name);
        $response->assertDontSee($hidden->name);
        $this->assertCount(5, $response->viewData('categories'));
    }

    public function test_shop_page_lists_active_products(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create(['is_active' => true, 'name' => 'Visible Product']);
        Product::factory()->for($category)->create(['is_active' => false, 'name' => 'Hidden Product']);

        $response = $this->get('/shop');

        $response->assertStatus(200);
        $response->assertSee('Visible Product');
        $response->assertDontSee('Hidden Product');
    }

    public function test_category_page_scopes_to_category_and_children(): void
    {
        $parent = Category::factory()->create();
        $child = Category::factory()->create(['parent_id' => $parent->id]);
        $other = Category::factory()->create();

        $inChild = Product::factory()->for($child)->create(['is_active' => true, 'name' => 'Child Product']);
        Product::factory()->for($other)->create(['is_active' => true, 'name' => 'Other Category Product']);

        $response = $this->get(route('category.show', $parent));

        $response->assertStatus(200);
        $response->assertSee('Child Product');
        $response->assertDontSee('Other Category Product');
    }

    public function test_product_page_shows_restricted_notice(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create([
            'is_active' => true,
            'is_restricted' => true,
        ]);

        $response = $this->get(route('product.show', $product));

        $response->assertStatus(200);
        $response->assertSee('Restricted item', false);
    }

    public function test_search_finds_product_by_sku(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create(['is_active' => true, 'sku' => 'UNIQUE-SKU-123', 'name' => 'Searchable Item']);

        $response = $this->get('/search?q=UNIQUE-SKU-123');

        $response->assertStatus(200);
        $response->assertSee('Searchable Item');
    }

    public function test_guest_cannot_access_admin_catalog(): void
    {
        $this->get('/admin/products')->assertRedirect('/root');
    }

    public function test_customer_without_role_is_forbidden_from_admin_catalog(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get('/admin/products')->assertForbidden();
    }

    public function test_admin_can_create_a_category(): void
    {
        Role::findOrCreate('admin');
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'New Test Category',
            'is_active' => 1,
        ]);

        $response->assertRedirect('/admin/categories');
        $this->assertDatabaseHas('categories', ['name' => 'New Test Category', 'slug' => 'new-test-category']);
    }

    private function productWithVariations(): Product
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create(['is_active' => true, 'price' => 500]);

        $attribute = $product->productAttributes()->create(['name' => 'Size', 'sort_order' => 0]);
        $small = $attribute->values()->create(['value' => 'Small', 'sort_order' => 0]);
        $large = $attribute->values()->create(['value' => 'Large', 'sort_order' => 1]);

        $variationSmall = $product->variations()->create([
            'sku' => 'VAR-S', 'price' => 400, 'stock_quantity' => 10,
            'stock_status' => 'in_stock', 'manage_stock' => true, 'is_active' => true, 'sort_order' => 0,
        ]);
        $variationSmall->attributeValues()->sync([$small->id]);

        $variationLarge = $product->variations()->create([
            'sku' => 'VAR-L', 'price' => 600, 'stock_quantity' => 5,
            'stock_status' => 'in_stock', 'manage_stock' => true, 'is_active' => true, 'sort_order' => 1,
        ]);
        $variationLarge->attributeValues()->sync([$large->id]);

        $product->update(['has_variations' => true]);

        return $product->fresh();
    }

    public function test_product_page_shows_variation_picker_and_price_range(): void
    {
        $product = $this->productWithVariations();

        $response = $this->get(route('product.show', $product));

        $response->assertStatus(200);
        $response->assertSee('Size');
        $response->assertSee('Small');
        $response->assertSee('Large');
        $response->assertSee('400.00', false);
        $response->assertSee('600.00', false);
    }

    public function test_product_card_shows_a_price_range_for_variation_products(): void
    {
        $product = $this->productWithVariations();

        $response = $this->get('/shop');

        $response->assertStatus(200);
        $response->assertSee('From');
        $response->assertSee('400.00', false);
    }
}

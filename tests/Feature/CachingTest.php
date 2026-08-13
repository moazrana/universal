<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CachingTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_reflects_a_newly_featured_product_after_cache_bust(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create(['is_active' => true, 'is_featured' => true, 'name' => 'First Featured']);

        $this->get('/')->assertSee('First Featured');

        // Saving a new product must bust the cached featured list (Product::saved hook).
        Product::factory()->for($category)->create(['is_active' => true, 'is_featured' => true, 'name' => 'Second Featured']);

        $this->get('/')->assertSee('Second Featured');
    }

    public function test_shop_facets_reflect_a_new_brand_after_cache_bust(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create(['is_active' => true]);

        $this->get('/shop')->assertDontSee('Brand New Instruments');

        $brand = Brand::create(['name' => 'Brand New Instruments']);
        Product::factory()->for($category)->for($brand)->create(['is_active' => true]);

        $this->get('/shop')->assertSee('Brand New Instruments');
    }

    public function test_related_products_reflect_changes_after_cache_bust(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create(['is_active' => true]);

        $this->get(route('product.show', $product))->assertDontSee('Newly Related Item');

        Product::factory()->for($category)->create(['is_active' => true, 'name' => 'Newly Related Item']);

        $this->get(route('product.show', $product))->assertSee('Newly Related Item');
    }

    public function test_category_rename_is_reflected_immediately(): void
    {
        $category = Category::factory()->create(['name' => 'Old Category Name', 'is_active' => true]);

        $this->get('/')->assertSee('Old Category Name');

        $category->update(['name' => 'Renamed Category']);

        $this->get('/')->assertSee('Renamed Category')->assertDontSee('Old Category Name');
    }
}

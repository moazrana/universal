<?php

namespace Tests\Feature\Admin;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProductFilterTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        Role::findOrCreate('admin');
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        return $admin;
    }

    private function listing(array $query = [])
    {
        return $this->actingAs($this->admin())->get(route('admin.products.index', $query));
    }

    public function test_index_lists_all_products_without_filters(): void
    {
        Product::factory()->create(['name' => 'Glass Beaker']);
        Product::factory()->create(['name' => 'Digital Balance']);

        $this->listing()
            ->assertOk()
            ->assertSee('Glass Beaker')
            ->assertSee('Digital Balance')
            ->assertSee('2 products');
    }

    public function test_search_matches_name_and_sku(): void
    {
        Product::factory()->create(['name' => 'Glass Beaker', 'sku' => 'GB-100']);
        Product::factory()->create(['name' => 'Digital Balance', 'sku' => 'DB-200']);

        $this->listing(['q' => 'beaker'])->assertSee('Glass Beaker')->assertDontSee('Digital Balance');
        $this->listing(['q' => 'DB-200'])->assertSee('Digital Balance')->assertDontSee('Glass Beaker');
    }

    public function test_category_filter_includes_sub_categories(): void
    {
        $glassware = Category::factory()->create(['name' => 'Glassware']);
        $beakers = Category::factory()->create(['name' => 'Beakers', 'parent_id' => $glassware->id]);
        $instruments = Category::factory()->create(['name' => 'Instruments']);

        Product::factory()->for($beakers)->create(['name' => 'Glass Beaker']);
        Product::factory()->for($glassware)->create(['name' => 'Test Tube']);
        Product::factory()->for($instruments)->create(['name' => 'Digital Balance']);

        $this->listing(['category' => $glassware->id])
            ->assertSee('Glass Beaker')
            ->assertSee('Test Tube')
            ->assertDontSee('Digital Balance');
    }

    public function test_brand_stock_status_and_active_filters(): void
    {
        $brand = Brand::create(['name' => 'Borosil']);

        Product::factory()->create(['name' => 'Branded Flask', 'brand_id' => $brand->id]);
        Product::factory()->create(['name' => 'Sold Out Pipette', 'stock_status' => 'out_of_stock']);
        Product::factory()->create(['name' => 'Hidden Burette', 'is_active' => false]);

        $this->listing(['brand' => $brand->id])->assertSee('Branded Flask')->assertDontSee('Sold Out Pipette');
        $this->listing(['stock_status' => 'out_of_stock'])->assertSee('Sold Out Pipette')->assertDontSee('Branded Flask');
        $this->listing(['active' => '0'])->assertSee('Hidden Burette')->assertDontSee('Branded Flask');
        $this->listing(['active' => '1'])->assertSee('Branded Flask')->assertDontSee('Hidden Burette');
    }

    public function test_images_filter(): void
    {
        $withPhoto = Product::factory()->create(['name' => 'Photographed Beaker']);
        $withPhoto->images()->create(['path' => 'products/beaker.jpg', 'alt_text' => 'Beaker', 'sort_order' => 0]);
        Product::factory()->create(['name' => 'Unphotographed Funnel']);

        $this->listing(['images' => 'without'])->assertSee('Unphotographed Funnel')->assertDontSee('Photographed Beaker');
        $this->listing(['images' => 'with'])->assertSee('Photographed Beaker')->assertDontSee('Unphotographed Funnel');
    }

    public function test_price_range_and_sort(): void
    {
        Product::factory()->create(['name' => 'Cheap Spatula', 'price' => 150]);
        Product::factory()->create(['name' => 'Mid Hotplate', 'price' => 5000]);
        Product::factory()->create(['name' => 'Pricey Centrifuge', 'price' => 90000]);

        $this->listing(['price_min' => 1000, 'price_max' => 10000])
            ->assertSee('Mid Hotplate')
            ->assertDontSee('Cheap Spatula')
            ->assertDontSee('Pricey Centrifuge');

        $this->listing(['sort' => 'price_desc'])
            ->assertSeeInOrder(['Pricey Centrifuge', 'Mid Hotplate', 'Cheap Spatula']);
    }

    public function test_invalid_filter_values_are_ignored(): void
    {
        Product::factory()->create(['name' => 'Glass Beaker']);

        $this->listing(['stock_status' => 'bogus', 'category' => 999999, 'sort' => 'drop table'])
            ->assertOk()
            ->assertSee('Glass Beaker');
    }

    public function test_filters_persist_in_pagination_links(): void
    {
        Product::factory()->count(25)->create(['stock_status' => 'on_backorder']);

        $this->listing(['stock_status' => 'on_backorder'])
            ->assertSee('stock_status=on_backorder&amp;page=2', false);
    }

    public function test_guests_cannot_view_the_listing(): void
    {
        $this->get(route('admin.products.index'))->assertRedirect();
    }
}

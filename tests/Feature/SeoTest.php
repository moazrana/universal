<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_index_lists_the_three_child_sitemaps(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('content-type', 'text/xml; charset=utf-8');
        $response->assertSee(route('sitemap.products'), false);
        $response->assertSee(route('sitemap.categories'), false);
        $response->assertSee(route('sitemap.pages'), false);
    }

    public function test_product_sitemap_lists_active_products_only(): void
    {
        $category = Category::factory()->create();
        $visible = Product::factory()->for($category)->create(['is_active' => true]);
        $hidden = Product::factory()->for($category)->create(['is_active' => false]);

        $response = $this->get('/sitemap-products.xml');

        $response->assertOk();
        $response->assertSee(route('product.show', $visible), false);
        $response->assertDontSee(route('product.show', $hidden), false);
    }

    public function test_category_sitemap_lists_active_categories_only(): void
    {
        $visible = Category::factory()->create(['is_active' => true]);
        $hidden = Category::factory()->create(['is_active' => false]);

        $response = $this->get('/sitemap-categories.xml');

        $response->assertOk();
        $response->assertSee(route('category.show', $visible), false);
        $response->assertDontSee(route('category.show', $hidden), false);
    }

    public function test_pages_sitemap_includes_home_shop_and_faq(): void
    {
        $response = $this->get('/sitemap-pages.xml');

        $response->assertOk();
        $response->assertSee(route('home'), false);
        $response->assertSee(route('shop'), false);
        $response->assertSee(route('faq'), false);
    }

    public function test_robots_txt_points_sitemap_at_the_current_host(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertSee('Disallow: /admin');
        $response->assertSee('Sitemap: '.route('sitemap.index'));
        $response->assertDontSee('marshaltrading.test');
    }

    public function test_page_titles_use_the_public_brand_not_app_name(): void
    {
        config(['app.name' => 'MTCES']);

        $response = $this->get('/shop');

        $response->assertOk();
        $response->assertSee('| Universal Scientific Supply Company</title>', false);
        $response->assertDontSee('MTCES');
    }

    public function test_llms_txt_is_reachable_and_mentions_the_business(): void
    {
        $response = $this->get('/llms.txt');

        $response->assertOk();
        $response->assertSee('Universal Scientific Supply Company');
    }

    public function test_llms_txt_counts_include_subcategory_products_and_list_subcategories(): void
    {
        $parent = Category::factory()->create(['name' => 'Lab Gear', 'is_active' => true]);
        $child = Category::factory()->create(['name' => 'Lab Balances', 'parent_id' => $parent->id, 'is_active' => true]);
        Product::factory()->count(2)->create(['category_id' => $parent->id, 'is_active' => true]);
        Product::factory()->count(3)->create(['category_id' => $child->id, 'is_active' => true]);
        Cache::forget('llms.txt');

        $response = $this->get('/llms.txt');

        $response->assertOk();
        $response->assertSee('Lab Gear]('.route('category.show', $parent).') — 5 products', false);
        $response->assertSee('Lab Balances]('.route('category.show', $child).') — 3 products', false);
    }

    public function test_faq_page_renders_with_faqpage_json_ld(): void
    {
        $response = $this->get(route('faq'));

        $response->assertOk();
        $response->assertSee('FAQPage', false);
        $response->assertSee('What do chemical purity grades', false);
    }

    public function test_homepage_store_json_ld_leaves_out_unconfirmed_location_facts(): void
    {
        config(['business.latitude' => null, 'business.longitude' => null, 'business.hours.days' => []]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('"@type":"Store"', false);
        $response->assertSee('"telephone":"+924237360606"', false);
        $response->assertDontSee('GeoCoordinates', false);
        $response->assertDontSee('OpeningHoursSpecification', false);
    }

    public function test_homepage_store_json_ld_includes_configured_address_hours_and_map(): void
    {
        config([
            'business.address.street' => '12 Test Road',
            'business.latitude' => '31.57',
            'business.longitude' => '74.31',
            'business.map_url' => 'https://maps.app.goo.gl/example',
            'business.hours.days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
            'business.hours.opens' => '09:30',
            'business.hours.closes' => '19:00',
            'business.same_as' => ['https://www.facebook.com/example'],
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('"streetAddress":"12 Test Road"', false);
        $response->assertSee('GeoCoordinates', false);
        $response->assertSee('"hasMap":"https://maps.app.goo.gl/example"', false);
        $response->assertSee('OpeningHoursSpecification', false);
        $response->assertSee('"sameAs":["https://www.facebook.com/example"]', false);
        // Footer shows the same facts to visitors.
        $response->assertSee('12 Test Road, Lahore');
        $response->assertSee('Mon–Sat, 09:30–19:00');
    }

    public function test_shop_canonical_ignores_filter_and_sort_params(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create(['is_active' => true]);

        $response = $this->get('/shop?price_min=100&sort=price_asc&in_stock=1');

        $response->assertOk();
        $response->assertSee('<link rel="canonical" href="'.route('shop').'">', false);
    }

    public function test_shop_canonical_keeps_page_number(): void
    {
        $category = Category::factory()->create();
        Product::factory(20)->for($category)->create(['is_active' => true]);

        $response = $this->get('/shop?page=2&sort=name');

        $response->assertOk();
        $response->assertSee('<link rel="canonical" href="'.route('shop').'?page=2">', false);
    }

    public function test_category_canonical_ignores_filter_params(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create(['is_active' => true]);

        $response = $this->get(route('category.show', $category).'?price_max=500');

        $response->assertOk();
        $response->assertSee('<link rel="canonical" href="'.route('category.show', $category).'">', false);
    }

    public function test_unknown_url_renders_the_custom_404_page(): void
    {
        $category = Category::factory()->create(['name' => 'Analytical Balances', 'is_active' => true]);

        $response = $this->get('/this-page-does-not-exist');

        $response->assertStatus(404);
        $response->assertSee('Page not found');
        $response->assertSee('Analytical Balances');
    }
}

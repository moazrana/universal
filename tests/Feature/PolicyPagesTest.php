<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PolicyPagesTest extends TestCase
{
    use RefreshDatabase;

    public static function policyPages(): array
    {
        return [
            'privacy' => ['/privacy-policy', 'Privacy Policy'],
            'terms' => ['/terms', 'Terms &amp; Conditions'],
            'returns' => ['/returns-policy', 'Returns &amp; Refunds'],
            'delivery' => ['/delivery-policy', 'Delivery &amp; Shipping'],
        ];
    }

    #[DataProvider('policyPages')]
    public function test_policy_page_renders_with_its_own_title_and_canonical(string $path, string $heading): void
    {
        $response = $this->get($path);

        $response->assertOk();
        $response->assertSee('<h1', false);
        $response->assertSee($heading, false);
        $response->assertSee('<link rel="canonical" href="'.url($path).'">', false);
        $response->assertSee('<meta name="robots" content="index, follow">', false);
    }

    public function test_footer_links_to_every_policy_page(): void
    {
        $response = $this->get('/faq');

        foreach (['policies.privacy', 'policies.terms', 'policies.returns', 'policies.delivery'] as $name) {
            $response->assertSee('href="'.route($name).'"', false);
        }
    }

    public function test_delivery_policy_lists_rates_from_shipping_config(): void
    {
        config([
            'shipping.free_shipping_threshold' => 20000,
            'shipping.zone_rates' => ['punjab' => 300],
            'shipping.default_rate' => 550,
        ]);

        $response = $this->get('/delivery-policy');

        $response->assertSee('PKR 20,000');
        $response->assertSee('Punjab: PKR 300');
        $response->assertSee('Anywhere else in Pakistan: PKR 550');
    }

    public function test_returns_policy_states_agreed_terms(): void
    {
        $response = $this->get('/returns-policy');

        $response->assertSee('within 48 hours of delivery');
        $response->assertSee('photo or video proof');
        $response->assertSee('returned within 14 days of delivery');
        $response->assertSee('we refund within 14 days');
    }

    public function test_pages_sitemap_includes_policy_pages(): void
    {
        $response = $this->get('/sitemap-pages.xml');

        $response->assertOk();
        $response->assertSee(route('policies.privacy'), false);
        $response->assertSee(route('policies.delivery'), false);
    }

    public function test_pages_use_default_share_image_and_open_graph_tags(): void
    {
        $response = $this->get('/faq');

        $response->assertSee('<meta property="og:type" content="website">', false);
        $response->assertSee('<meta property="og:title" content="Frequently Asked Questions', false);
        $response->assertSee('<meta property="og:image" content="'.asset('images/og-default.png').'">', false);
        $response->assertSee('<meta name="twitter:card" content="summary_large_image">', false);
    }

    public function test_product_page_shares_product_image_and_price(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create(['is_active' => true]);
        $product->images()->create(['path' => 'products/beaker.jpg', 'alt_text' => 'Glass beaker 250 mL', 'sort_order' => 0]);

        $response = $this->get(route('product.show', $product));

        $response->assertOk();
        $response->assertSee('<meta property="og:type" content="product">', false);
        $response->assertSee('<meta property="og:image" content="'.asset('storage/products/beaker.jpg').'">', false);
        $response->assertSee('<meta property="og:image:alt" content="Glass beaker 250 mL">', false);
        $response->assertSee('<meta property="product:price:currency" content="PKR">', false);
    }
}

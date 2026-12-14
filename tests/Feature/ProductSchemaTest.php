<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSchemaTest extends TestCase
{
    use RefreshDatabase;

    private function productJsonLd(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $matches);

        foreach ($matches[1] as $json) {
            $data = json_decode($json, true);
            if (($data['@type'] ?? null) === 'Product') {
                return $data;
            }
        }

        $this->fail('No Product JSON-LD found');
    }

    public function test_product_offer_has_seller_shipping_and_return_policy(): void
    {
        $category = Category::factory()->create(['name' => 'Glassware']);
        $product = Product::factory()->for($category)->create([
            'is_active' => true,
            'price' => 1200,
            'sale_price' => null,
            'specifications' => ['Capacity' => '250 ml', 'Material' => 'Borosilicate 3.3'],
        ]);

        $data = $this->productJsonLd($this->get(route('product.show', $product))->assertOk()->getContent());

        $this->assertSame('Glassware', $data['category']);
        $this->assertSame('https://schema.org/NewCondition', $data['offers']['itemCondition']);
        $this->assertSame(route('home').'#business', $data['offers']['seller']['@id']);
        $this->assertSame(14, $data['offers']['hasMerchantReturnPolicy']['merchantReturnDays']);

        $punjab = collect($data['offers']['shippingDetails'])->firstWhere('shippingDestination.addressRegion', 'PB');
        $this->assertEquals(250, $punjab['shippingRate']['value']);
        $this->assertCount(7, $data['offers']['shippingDetails']);

        $this->assertContains(['@type' => 'PropertyValue', 'name' => 'Capacity', 'value' => '250 ml'], $data['additionalProperty']);
    }

    public function test_shipping_is_free_in_schema_above_the_free_delivery_threshold(): void
    {
        $product = Product::factory()->for(Category::factory())->create([
            'is_active' => true,
            'price' => 20000,
            'sale_price' => null,
        ]);

        $data = $this->productJsonLd($this->get(route('product.show', $product))->getContent());

        foreach ($data['offers']['shippingDetails'] as $details) {
            $this->assertEquals(0, $details['shippingRate']['value']);
        }
    }

    public function test_product_page_links_to_whatsapp_order_and_its_category(): void
    {
        config(['business.whatsapp.number' => '923001234567', 'business.whatsapp.display' => '0300 1234567']);
        $category = Category::factory()->create(['name' => 'Glassware']);
        $product = Product::factory()->for($category)->create(['is_active' => true, 'name' => 'Beaker 250ml']);

        $response = $this->get(route('product.show', $product));

        $response->assertSee('https://wa.me/923001234567?text=', false);
        $response->assertSee('Order or ask on WhatsApp');
        $response->assertSee('See all Glassware');
    }

    public function test_whatsapp_buttons_are_hidden_when_no_number_is_set(): void
    {
        config(['business.whatsapp.number' => '']);
        $product = Product::factory()->create(['is_active' => true]);

        $response = $this->get(route('product.show', $product));

        $response->assertOk();
        $response->assertDontSee('wa.me', false);
        $response->assertDontSee('Order or ask on WhatsApp');
    }

    public function test_category_page_has_item_list_json_ld_and_footer_links_categories(): void
    {
        $category = Category::factory()->create(['name' => 'Glassware', 'is_active' => true, 'description' => null]);
        $product = Product::factory()->for($category)->create(['is_active' => true]);

        $response = $this->get(route('category.show', $category));

        $response->assertOk();
        $response->assertSee('"@type":"CollectionPage"', false);
        $response->assertSee('"@type":"ItemList"', false);
        $response->assertSee(json_encode(route('product.show', $product), JSON_UNESCAPED_SLASHES), false);
        $response->assertSee('Ordering Glassware from');
        $response->assertSee('Buy glassware online from');

        // Sitewide footer link to the top-level category.
        $this->get(route('faq'))->assertSee('href="'.route('category.show', $category).'"', false);
    }

    public function test_llms_txt_includes_delivery_and_returns_facts(): void
    {
        $response = $this->get('/llms.txt');

        $response->assertOk();
        $response->assertSee('dispatch in 1-3 working days');
        $response->assertSee('unopened items within 14 days');
        $response->assertSee(route('policies.returns'));
    }
}

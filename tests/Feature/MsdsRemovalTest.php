<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MsdsRemovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_pages_do_not_mention_msds(): void
    {
        $product = Product::factory()->for(Category::factory())->create([
            'is_active' => true,
            'cas_number' => '67-56-1',
        ]);

        foreach (['/', '/faq', '/llms.txt', '/product/'.$product->slug] as $url) {
            $this->get($url)->assertOk()->assertDontSee('MSDS');
        }
    }

    public function test_command_strips_msds_wording_from_stored_text(): void
    {
        $category = Category::factory()->create([
            'description' => 'AR and HPLC-grade solvents and reagents, with MSDS provided on request.',
        ]);
        $product = Product::factory()->for($category)->create([
            'description' => "HPLC-grade methanol for chromatography.\n\nMSDS available on request. Genuine Merck product.",
        ]);

        $this->artisan('content:remove-msds')->assertSuccessful();

        $this->assertSame('AR and HPLC-grade solvents and reagents.', $category->fresh()->description);
        $this->assertSame("HPLC-grade methanol for chromatography.\n\nGenuine Merck product.", $product->fresh()->description);
    }
}

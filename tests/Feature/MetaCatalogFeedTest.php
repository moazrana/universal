<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MetaCatalogFeedTest extends TestCase
{
    use RefreshDatabase;

    private function feedRows(): array
    {
        $response = $this->get(route('feeds.meta-catalog'));
        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $lines = array_map('str_getcsv', array_filter(explode("\n", trim($response->getContent()))));
        $header = array_shift($lines);

        return array_map(fn ($line) => array_combine($header, $line), $lines);
    }

    public function test_feed_lists_active_products_with_photos_in_meta_format(): void
    {
        $category = Category::factory()->create(['name' => 'Glassware']);
        $product = Product::factory()->for($category)->create([
            'is_active' => true, 'sku' => 'BKR-250', 'name' => 'Beaker 250ml',
            'price' => 1200, 'sale_price' => 999, 'stock_status' => 'in_stock',
        ]);
        $product->images()->create(['path' => 'products/beaker.jpg', 'alt_text' => 'Beaker', 'sort_order' => 0]);
        $product->images()->create(['path' => 'products/beaker-2.jpg', 'alt_text' => 'Beaker side', 'sort_order' => 1]);

        $noPhoto = Product::factory()->for($category)->create(['is_active' => true, 'sku' => 'NO-PHOTO']);
        $hidden = Product::factory()->for($category)->create(['is_active' => false, 'sku' => 'HIDDEN']);
        $hidden->images()->create(['path' => 'products/x.jpg', 'alt_text' => 'X', 'sort_order' => 0]);

        $rows = $this->feedRows();

        $this->assertCount(1, $rows);
        $row = $rows[0];
        $this->assertSame('BKR-250', $row['id']);
        $this->assertSame('Beaker 250ml', $row['title']);
        $this->assertSame('in stock', $row['availability']);
        $this->assertSame('new', $row['condition']);
        $this->assertSame('1200.00 PKR', $row['price']);
        $this->assertSame('999.00 PKR', $row['sale_price']);
        $this->assertSame(route('product.show', $product), $row['link']);
        $this->assertStringEndsWith('storage/products/beaker.jpg', $row['image_link']);
        $this->assertStringEndsWith('storage/products/beaker-2.jpg', $row['additional_image_link']);
        $this->assertSame('Glassware', $row['product_type']);
        $this->assertSame('Universal Scientific Supply Company', $row['brand']);
    }

    public function test_variable_products_get_one_row_per_variation(): void
    {
        $product = Product::factory()->for(Category::factory())->create(['is_active' => true, 'sku' => 'FLASK', 'name' => 'Flask', 'price' => 500]);
        $product->images()->create(['path' => 'products/flask.jpg', 'alt_text' => 'Flask', 'sort_order' => 0]);
        $attribute = $product->productAttributes()->create(['name' => 'Size', 'sort_order' => 0]);
        $small = $attribute->values()->create(['value' => '100ml', 'sort_order' => 0]);
        $variation = $product->variations()->create([
            'sku' => 'FLASK-100', 'price' => 400, 'stock_quantity' => 0,
            'stock_status' => 'in_stock', 'manage_stock' => true, 'is_active' => true, 'sort_order' => 0,
        ]);
        $variation->attributeValues()->sync([$small->id]);
        $product->update(['has_variations' => true]);

        $rows = $this->feedRows();

        $this->assertCount(1, $rows);
        $this->assertSame('FLASK-100', $rows[0]['id']);
        $this->assertSame('FLASK', $rows[0]['item_group_id']);
        $this->assertSame('Flask - 100ml', $rows[0]['title']);
        $this->assertSame('400.00 PKR', $rows[0]['price']);
        $this->assertSame('out of stock', $rows[0]['availability']);
    }
}

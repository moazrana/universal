<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProductImportTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        Role::findOrCreate('admin');
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        return $admin;
    }

    private function jsonFile(array $rows): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('products.json', json_encode($rows));
    }

    private function pngBytes(): string
    {
        $image = imagecreatetruecolor(4, 4);
        ob_start();
        imagepng($image);

        return (string) ob_get_clean();
    }

    public function test_guest_cannot_open_the_import_page(): void
    {
        $this->get(route('admin.products.import'))->assertRedirect('/root');
    }

    public function test_admin_sees_the_import_results_table(): void
    {
        Category::create(['name' => 'Laboratory Equipment', 'is_active' => true]);

        $this->actingAs($this->admin())
            ->followingRedirects()
            ->post(route('admin.products.import.store'), [
                'file' => $this->jsonFile([['category' => 'Laboratory Equipment', 'name' => 'Water Bath', 'sku' => 'WB-4', 'price' => 30000]]),
            ])
            ->assertOk()
            ->assertSee('1 created, 0 skipped, 0 failed.')
            ->assertSee('WB-4');
    }

    public function test_customer_without_a_role_cannot_import(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('admin.products.import.store'), ['file' => $this->jsonFile([['name' => 'X']])])
            ->assertForbidden();
    }

    public function test_admin_imports_products_with_images_and_new_category(): void
    {
        Storage::fake('public');
        Http::fake(['https://93.184.216.34/*' => Http::response($this->pngBytes(), 200, ['Content-Type' => 'image/png'])]);

        $parent = Category::create(['name' => 'Laboratory Equipment', 'is_active' => true]);

        $response = $this->actingAs($this->admin())->post(route('admin.products.import.store'), [
            'file' => $this->jsonFile([[
                'category' => 'Instruments',
                'name' => 'Digital pH Meter PHS-3C',
                'sku' => 'MTC-PH-PHS3C',
                'short_description' => 'Benchtop pH meter.',
                'price' => 27000,
                'stock_quantity' => 10,
                'specifications' => ['Model' => 'PHS-3C'],
                'weight_grams' => 2000,
                'image_url' => 'https://93.184.216.34/ph.png',
                'image_alt' => 'Digital pH Meter PHS-3C',
            ]]),
        ]);

        $response->assertRedirect(route('admin.products.import'));
        $response->assertSessionHas('importResults', fn ($results) => $results[0]['status'] === 'created' && $results[0]['image'] === 'added');

        $product = Product::where('sku', 'MTC-PH-PHS3C')->firstOrFail();
        $this->assertSame(10, $product->stock_quantity);
        $this->assertSame(['Model' => 'PHS-3C'], $product->specifications);
        $this->assertSame('Instruments', $product->category->name);
        $this->assertSame($parent->id, $product->category->parent_id);

        $image = $product->images()->firstOrFail();
        $this->assertTrue($image->is_primary);
        $this->assertSame('Digital pH Meter PHS-3C', $image->alt_text);
        Storage::disk('public')->assertExists($image->path);
    }

    public function test_existing_sku_is_skipped_and_invalid_rows_are_reported(): void
    {
        $category = Category::create(['name' => 'Laboratory Equipment', 'is_active' => true]);
        Product::create(['category_id' => $category->id, 'name' => 'Old', 'sku' => 'DUP-1', 'price' => 100]);

        $response = $this->actingAs($this->admin())->post(route('admin.products.import.store'), [
            'file' => $this->jsonFile([
                ['category' => 'Laboratory Equipment', 'name' => 'New name', 'sku' => 'DUP-1', 'price' => 200],
                ['category' => 'Laboratory Equipment', 'name' => 'No price', 'sku' => 'NOPRICE'],
            ]),
        ]);

        $response->assertSessionHas('importResults', fn ($results) => $results[0]['status'] === 'skipped' && $results[1]['status'] === 'failed');
        $this->assertSame('Old', Product::where('sku', 'DUP-1')->value('name'));
        $this->assertDatabaseMissing('products', ['sku' => 'NOPRICE']);
    }

    public function test_existing_product_without_images_gets_the_image_but_is_otherwise_unchanged(): void
    {
        Storage::fake('public');
        Http::fake(['https://93.184.216.34/*' => Http::response($this->pngBytes(), 200, ['Content-Type' => 'image/png'])]);

        $category = Category::create(['name' => 'Laboratory Equipment', 'is_active' => true]);
        $bare = Product::create(['category_id' => $category->id, 'name' => 'Spatula Steel', 'sku' => 'SPAT-1', 'price' => 110]);
        $withPhoto = Product::create(['category_id' => $category->id, 'name' => 'Vortex Mixer', 'sku' => 'VTX-1', 'price' => 25000]);
        $withPhoto->images()->create(['path' => 'products/existing.png', 'alt_text' => 'Vortex', 'is_primary' => true, 'sort_order' => 0]);

        $response = $this->actingAs($this->admin())->post(route('admin.products.import.store'), [
            'file' => $this->jsonFile([
                ['category' => 'Laboratory Equipment', 'name' => 'Renamed', 'sku' => 'SPAT-1', 'price' => 999, 'image_url' => 'https://93.184.216.34/spatula.png', 'image_alt' => 'Steel spatula'],
                ['category' => 'Laboratory Equipment', 'name' => 'Vortex Mixer', 'sku' => 'VTX-1', 'price' => 25000, 'image_url' => 'https://93.184.216.34/vortex.png'],
            ]),
        ]);

        $response->assertSessionHas('importResults', fn ($results) => $results[0]['status'] === 'skipped' && $results[0]['image'] === 'added'
            && $results[1]['status'] === 'skipped' && $results[1]['image'] === 'none');

        $bare->refresh();
        $this->assertSame('Spatula Steel', $bare->name);
        $this->assertEquals(110, $bare->price);
        $this->assertSame('Steel spatula', $bare->images()->firstOrFail()->alt_text);
        $this->assertSame(1, $withPhoto->images()->count());
        Http::assertSentCount(1);
    }

    public function test_image_from_a_private_address_is_refused_but_product_is_kept(): void
    {
        Http::fake();
        Category::create(['name' => 'Laboratory Equipment', 'is_active' => true]);

        $response = $this->actingAs($this->admin())->post(route('admin.products.import.store'), [
            'file' => $this->jsonFile([[
                'category' => 'Laboratory Equipment',
                'name' => 'Vortex Mixer',
                'sku' => 'VTX-1',
                'price' => 25000,
                'image_url' => 'https://127.0.0.1/secret.png',
            ]]),
        ]);

        $response->assertSessionHas('importResults', fn ($results) => $results[0]['status'] === 'created' && $results[0]['image'] === 'failed');
        Http::assertNothingSent();
    }

    public function test_file_that_is_not_a_json_list_is_rejected(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.products.import.store'), [
                'file' => UploadedFile::fake()->createWithContent('products.json', '{"name": "x"}'),
            ])
            ->assertSessionHasErrors('file');
    }
}

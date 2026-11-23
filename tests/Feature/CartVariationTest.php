<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartVariationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: Product, 1: ProductVariation, 2: ProductVariation}
     */
    private function productWithVariations(): array
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create(['is_active' => true, 'price' => 500]);

        $attribute = $product->productAttributes()->create(['name' => 'Size', 'sort_order' => 0]);
        $small = $attribute->values()->create(['value' => 'Small', 'sort_order' => 0]);
        $large = $attribute->values()->create(['value' => 'Large', 'sort_order' => 1]);

        $variationSmall = $product->variations()->create([
            'sku' => 'VAR-S', 'price' => 400, 'stock_quantity' => 3,
            'stock_status' => 'in_stock', 'manage_stock' => true, 'is_active' => true, 'sort_order' => 0,
        ]);
        $variationSmall->attributeValues()->sync([$small->id]);

        $variationLarge = $product->variations()->create([
            'sku' => 'VAR-L', 'price' => 600, 'stock_quantity' => 5,
            'stock_status' => 'in_stock', 'manage_stock' => true, 'is_active' => true, 'sort_order' => 1,
        ]);
        $variationLarge->attributeValues()->sync([$large->id]);

        $product->update(['has_variations' => true]);

        return [$product->fresh(), $variationSmall, $variationLarge];
    }

    public function test_product_page_gives_the_picker_each_variations_price(): void
    {
        [$product, , $large] = $this->productWithVariations();
        $large->update(['sale_price' => 550]);

        $this->get(route('product.show', $product))
            ->assertOk()
            ->assertSee('variation-selected', false)
            ->assertSee('salePrice', false)
            ->assertSee('onSale', false);
    }

    public function test_a_variation_must_be_chosen_for_a_product_that_has_variations(): void
    {
        [$product] = $this->productWithVariations();
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->post(route('cart.items.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $response->assertSessionHasErrors('product_variation_id');
    }

    public function test_adding_two_different_variations_creates_two_cart_lines(): void
    {
        [$product, $small, $large] = $this->productWithVariations();
        $customer = User::factory()->create();

        $this->actingAs($customer)->post(route('cart.items.store'), [
            'product_id' => $product->id, 'product_variation_id' => $small->id, 'quantity' => 1,
        ]);
        $this->actingAs($customer)->post(route('cart.items.store'), [
            'product_id' => $product->id, 'product_variation_id' => $large->id, 'quantity' => 1,
        ]);

        $cart = Cart::where('user_id', $customer->id)->firstOrFail();
        $this->assertCount(2, $cart->items);
        $this->assertEqualsCanonicalizing([400.0, 600.0], $cart->items->map(fn ($i) => $i->unitPrice())->all());
    }

    public function test_variation_stock_limit_is_enforced_independently_of_the_product(): void
    {
        [$product, $small] = $this->productWithVariations();
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->post(route('cart.items.store'), [
            'product_id' => $product->id, 'product_variation_id' => $small->id, 'quantity' => 4,
        ]);

        $response->assertSessionHasErrors('quantity');
    }
}

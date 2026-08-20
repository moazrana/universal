<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductVariation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductVariation>
 */
class ProductVariationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'sku' => strtoupper($this->faker->unique()->bothify('VAR-####??')),
            'price' => $this->faker->randomFloat(2, 100, 50000),
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'stock_status' => 'in_stock',
            'manage_stock' => true,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}

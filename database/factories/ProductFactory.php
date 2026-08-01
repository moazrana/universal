<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => ucfirst($this->faker->unique()->words(3, true)),
            'sku' => strtoupper($this->faker->unique()->bothify('SKU-####??')),
            'price' => $this->faker->randomFloat(2, 100, 50000),
            'currency' => 'PKR',
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'stock_status' => 'in_stock',
            'manage_stock' => true,
            'is_active' => true,
            'is_featured' => false,
            'is_restricted' => false,
            'requires_end_use_declaration' => false,
        ];
    }
}

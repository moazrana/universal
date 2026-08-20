<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductAttributeValue;
use Illuminate\Support\Facades\DB;

class ProductVariationService
{
    /**
     * Replace a product's attributes/values and upsert its variations, all
     * resubmitted in full from the admin product form each save.
     *
     * @param  array<int, array{name: string, values: array<int, string>}>  $attributeRows
     * @param  array<int, array{id?: int, attribute_value_indexes: array<int, int>, sku: string, price: float, sale_price?: float|null, stock_quantity: int, stock_status: string, manage_stock: bool, is_active: bool}>  $variationRows
     */
    public function sync(Product $product, array $attributeRows, array $variationRows): void
    {
        DB::transaction(function () use ($product, $attributeRows, $variationRows) {
            // attribute_value_indexes on each variation row refers to the
            // position of the value within the flattened list of attribute
            // rows/values as submitted by the form — resolve those to real
            // ProductAttributeValue ids as we (re)create them.
            $product->productAttributes()->delete();

            $valueIdsByIndex = [];
            $flatIndex = 0;

            foreach ($attributeRows as $attrSort => $attributeRow) {
                $name = trim($attributeRow['name'] ?? '');
                $values = array_values(array_filter(array_map('trim', $attributeRow['values'] ?? [])));

                if ($name === '' || empty($values)) {
                    continue;
                }

                $attribute = $product->productAttributes()->create([
                    'name' => $name,
                    'sort_order' => $attrSort,
                ]);

                foreach ($values as $valueSort => $value) {
                    $attributeValue = $attribute->values()->create([
                        'value' => $value,
                        'sort_order' => $valueSort,
                    ]);

                    $valueIdsByIndex[$flatIndex] = $attributeValue->id;
                    $flatIndex++;
                }
            }

            $submittedVariationIds = [];

            foreach ($variationRows as $sort => $row) {
                $attributeValueIds = collect($row['attribute_value_indexes'] ?? [])
                    ->map(fn (int $index) => $valueIdsByIndex[$index] ?? null)
                    ->filter()
                    ->values();

                if ($attributeValueIds->isEmpty()) {
                    continue;
                }

                $variation = $product->variations()->updateOrCreate(
                    ['id' => $row['id'] ?? null],
                    [
                        'sku' => $row['sku'],
                        'price' => $row['price'],
                        'sale_price' => $row['sale_price'] ?? null,
                        'stock_quantity' => $row['stock_quantity'],
                        'stock_status' => $row['stock_status'],
                        'manage_stock' => $row['manage_stock'],
                        'is_active' => $row['is_active'],
                        'sort_order' => $sort,
                    ]
                );

                $variation->attributeValues()->sync($attributeValueIds);

                $submittedVariationIds[] = $variation->id;
            }

            // Anything not resubmitted was removed by the admin — safe to
            // delete: order_items.product_variation_id is nullOnDelete, so
            // historical orders keep their variation_label snapshot.
            $product->variations()->whereNotIn('id', $submittedVariationIds)->delete();

            $product->update(['has_variations' => ! empty($submittedVariationIds)]);
        });
    }
}

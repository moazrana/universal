<?php

namespace App\Http\Requests\Admin\Concerns;

use App\Models\ProductVariation;
use Illuminate\Validation\Validator;

/**
 * Shared attribute/variation rule set + cross-row SKU uniqueness check for
 * StoreProductRequest and UpdateProductRequest — kept as a trait rather than
 * duplicated inline because (unlike the simple spec_keys/spec_values rules)
 * the SKU-uniqueness check needs an `after` validator hook, not just a
 * static rules array.
 */
trait ValidatesProductVariations
{
    protected function variationRules(): array
    {
        return [
            'attributes' => ['nullable', 'array'],
            'attributes.*.name' => ['nullable', 'string', 'max:255'],
            'attributes.*.values' => ['nullable', 'array'],
            'attributes.*.values.*' => ['nullable', 'string', 'max:255'],

            'variations' => ['nullable', 'array'],
            'variations.*.id' => ['nullable', 'integer'],
            'variations.*.attribute_value_indexes' => ['required', 'array', 'min:1'],
            'variations.*.attribute_value_indexes.*' => ['integer'],
            'variations.*.sku' => ['required', 'string', 'max:255'],
            'variations.*.price' => ['required', 'numeric', 'min:0'],
            'variations.*.sale_price' => ['nullable', 'numeric', 'min:0'],
            'variations.*.stock_quantity' => ['required', 'integer', 'min:0'],
            'variations.*.stock_status' => ['required', 'in:in_stock,out_of_stock,on_backorder,made_to_order'],
            'variations.*.manage_stock' => ['boolean'],
            'variations.*.is_active' => ['boolean'],
        ];
    }

    protected function validateVariationSkusAreUnique(Validator $validator): void
    {
        $rows = $this->input('variations', []);
        $seen = [];

        foreach ($rows as $index => $row) {
            $sku = trim($row['sku'] ?? '');

            if ($sku === '') {
                continue;
            }

            $normalized = strtolower($sku);

            if (isset($seen[$normalized])) {
                $validator->errors()->add("variations.{$index}.sku", 'Variation SKUs must be unique.');

                continue;
            }
            $seen[$normalized] = true;

            $exists = ProductVariation::where('sku', $sku)
                ->when($row['id'] ?? null, fn ($q, $id) => $q->whereKeyNot($id))
                ->exists();

            if ($exists) {
                $validator->errors()->add("variations.{$index}.sku", 'This SKU is already used by another variation.');
            }
        }
    }
}

<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ValidatesProductVariations;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateProductRequest extends FormRequest
{
    use ValidatesProductVariations;

    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('product'));
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(fn (Validator $v) => $this->validateVariationSkusAreUnique($v));
    }

    public function rules(): array
    {
        $product = $this->route('product');

        return [
            ...$this->variationRules(),
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],

            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($product->id)],
            'sku' => ['required', 'string', 'max:255', Rule::unique('products', 'sku')->ignore($product->id)],

            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],

            'price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lt:price'],

            'stock_quantity' => ['required', 'integer', 'min:0'],
            'stock_status' => ['required', 'in:in_stock,out_of_stock,on_backorder,made_to_order'],
            'manage_stock' => ['boolean'],
            'unit' => ['nullable', 'string', 'max:255'],

            'cas_number' => ['nullable', 'string', 'max:255'],
            'chemical_formula' => ['nullable', 'string', 'max:255'],
            'purity_grade' => ['nullable', 'string', 'max:255'],
            'hazard_class' => ['nullable', 'string', 'max:255'],
            'is_restricted' => ['boolean'],
            'requires_end_use_declaration' => ['boolean'],
            'msds_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],

            'spec_keys' => ['nullable', 'array'],
            'spec_keys.*' => ['nullable', 'string', 'max:255'],
            'spec_values' => ['nullable', 'array'],
            'spec_values.*' => ['nullable', 'string', 'max:255'],

            'weight_grams' => ['nullable', 'integer', 'min:0'],
            'length_mm' => ['nullable', 'integer', 'min:0'],
            'width_mm' => ['nullable', 'integer', 'min:0'],
            'height_mm' => ['nullable', 'integer', 'min:0'],

            'meta_title' => ['nullable', 'string', 'max:60'],
            'meta_description' => ['nullable', 'string', 'max:155'],
            'canonical_url' => ['nullable', 'url', 'max:255'],

            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'sale_price' => 'discounted price',
        ];
    }
}

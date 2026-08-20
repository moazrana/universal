<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'exists:products,id'],
            'product_variation_id' => ['nullable', 'integer', 'exists:product_variations,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $product = Product::find($this->input('product_id'));

            if (! $product) {
                return;
            }

            $variationId = $this->input('product_variation_id');

            if ($product->has_variations && ! $variationId) {
                $validator->errors()->add('product_variation_id', 'Please choose an option before adding to cart.');

                return;
            }

            if ($variationId && ! $product->variations()->whereKey($variationId)->exists()) {
                $validator->errors()->add('product_variation_id', 'That option is not available for this product.');
            }
        });
    }
}

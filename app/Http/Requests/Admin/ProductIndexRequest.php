<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductIndexRequest extends FormRequest
{
    public const STOCK_STATUSES = ['in_stock', 'out_of_stock', 'on_backorder', 'made_to_order'];

    public const SORTS = [
        'name' => 'Name (A–Z)',
        'newest' => 'Newest first',
        'price_asc' => 'Price: low to high',
        'price_desc' => 'Price: high to low',
        'stock_asc' => 'Stock: lowest first',
    ];

    public function authorize(): bool
    {
        return $this->user()->can('viewAny', Product::class);
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'brand' => ['nullable', 'integer', 'exists:brands,id'],
            'stock_status' => ['nullable', Rule::in(self::STOCK_STATUSES)],
            'active' => ['nullable', Rule::in(['1', '0'])],
            'images' => ['nullable', Rule::in(['with', 'without'])],
            'price_min' => ['nullable', 'numeric', 'min:0'],
            'price_max' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', Rule::in(array_keys(self::SORTS))],
        ];
    }

    /**
     * Invalid filter values are dropped rather than bouncing the admin back,
     * since this is a GET listing page.
     */
    protected function failedValidation(Validator $validator): void
    {
        $this->replace(collect($this->query())->except($validator->errors()->keys())->all());
    }

    /**
     * @return array<string, string>
     */
    public function filters(): array
    {
        return array_filter(
            $this->only(array_keys($this->rules())),
            fn ($value) => $value !== null && $value !== ''
        );
    }
}

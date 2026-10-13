<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ImportProductsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Product::class);
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimetypes:application/json,text/plain', 'max:2048'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $rows = $this->rows();

            if (! is_array($rows) || ! array_is_list($rows) || $rows === []) {
                $v->errors()->add('file', 'The file must contain a JSON list of products.');
            } elseif (count($rows) > 200) {
                $v->errors()->add('file', 'Import at most 200 products at a time.');
            }
        });
    }

    /**
     * @return array<int, mixed>|null
     */
    public function rows(): ?array
    {
        $decoded = json_decode((string) file_get_contents($this->file('file')->getRealPath()), true);

        return is_array($decoded) ? $decoded : null;
    }
}

<?php

namespace App\Http\Requests\Admin;

use App\Models\Redirect;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRedirectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Redirect::class);
    }

    public function rules(): array
    {
        return [
            'from_path' => ['required', 'string', 'max:255'],
            'to_path' => ['required', 'string', 'max:255'],
            'status_code' => ['required', Rule::in([301, 302])],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['from_path' => Redirect::normalize((string) $this->input('from_path', ''))]);
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (Redirect::where('from_path', $this->input('from_path'))->exists()) {
                $validator->errors()->add('from_path', 'A redirect for this path already exists.');
            }

            if ($this->input('from_path') === $this->input('to_path')) {
                $validator->errors()->add('to_path', 'The destination can\'t be the same as the source path.');
            }
        });
    }
}

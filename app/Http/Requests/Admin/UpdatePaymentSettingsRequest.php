<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePaymentSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'safepay_enabled' => ['boolean'],
            'safepay_environment' => ['required', Rule::in(['sandbox', 'production'])],
            'safepay_api_key' => ['nullable', 'string', 'max:255'],
            'safepay_v1_secret' => ['nullable', 'string', 'max:255'],
            'safepay_webhook_secret' => ['nullable', 'string', 'max:255'],
        ];
    }
}

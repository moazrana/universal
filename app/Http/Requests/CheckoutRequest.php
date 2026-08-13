<?php

namespace App\Http\Requests;

use App\Services\Payments\PaymentSettings;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],

            'shipping_line1' => ['required', 'string', 'max:255'],
            'shipping_line2' => ['nullable', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:255'],
            'shipping_province' => ['required', 'string', 'max:255'],
            'shipping_postal_code' => ['nullable', 'string', 'max:20'],

            'payment_method' => ['required', Rule::in($this->availablePaymentMethods())],

            'customer_note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.in' => 'That payment method is not available — please select Cash on Delivery.',
        ];
    }

    private function availablePaymentMethods(): array
    {
        return array_filter([
            'cod',
            PaymentSettings::safepayEnabled() ? 'safepay' : null,
        ]);
    }
}

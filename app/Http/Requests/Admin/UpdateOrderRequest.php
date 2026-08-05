<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('order'));
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                'pending', 'awaiting_payment', 'paid', 'processing',
                'shipped', 'completed', 'cancelled', 'refunded', 'on_hold',
            ])],
            'payment_status' => ['required', Rule::in(['unpaid', 'paid', 'failed', 'refunded', 'cod_pending'])],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ];
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePaymentSettingsRequest;
use App\Models\Setting;
use App\Services\Payments\PaymentSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentSettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.payments', [
            'safepay' => PaymentSettings::safepayFormState(),
        ]);
    }

    public function update(UpdatePaymentSettingsRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Setting::put('safepay_enabled', $request->boolean('safepay_enabled'));
        Setting::put('safepay_environment', $data['safepay_environment']);

        foreach (['safepay_api_key', 'safepay_v1_secret', 'safepay_webhook_secret'] as $secretField) {
            if (filled($data[$secretField] ?? null)) {
                Setting::put($secretField, $data[$secretField]);
            }
        }

        return redirect()->route('admin.settings.payments.edit')->with('status', 'Payment settings updated.');
    }
}

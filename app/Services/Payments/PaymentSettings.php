<?php

namespace App\Services\Payments;

use App\Models\Setting;

/**
 * Reads payment-gateway config with admin-set DB values (Setting, encrypted
 * at rest) taking priority over .env/config defaults. Lets an admin flip the
 * active gateway and rotate keys from /admin/settings/payments without a
 * deploy, per spec §12.2 ("select active gateway(s) in admin").
 */
class PaymentSettings
{
    public static function safepayEnabled(): bool
    {
        $stored = Setting::get('safepay_enabled');

        return $stored !== null ? (bool) $stored : (bool) config('payments.safepay.enabled');
    }

    public static function safepayConfig(): array
    {
        return [
            'environment' => Setting::get('safepay_environment') ?? config('payments.safepay.environment'),
            'apiKey' => Setting::get('safepay_api_key') ?? config('payments.safepay.apiKey'),
            'v1Secret' => Setting::get('safepay_v1_secret') ?? config('payments.safepay.v1Secret'),
            'webhookSecret' => Setting::get('safepay_webhook_secret') ?? config('payments.safepay.webhookSecret'),
        ];
    }

    /**
     * Values for the admin settings form. Secrets are reported only as
     * "present or not" — never rendered back into HTML.
     */
    public static function safepayFormState(): array
    {
        return [
            'enabled' => self::safepayEnabled(),
            'environment' => Setting::get('safepay_environment') ?? config('payments.safepay.environment'),
            'has_api_key' => filled(Setting::get('safepay_api_key') ?? config('payments.safepay.apiKey')),
            'has_v1_secret' => filled(Setting::get('safepay_v1_secret') ?? config('payments.safepay.v1Secret')),
            'has_webhook_secret' => filled(Setting::get('safepay_webhook_secret') ?? config('payments.safepay.webhookSecret')),
        ];
    }
}

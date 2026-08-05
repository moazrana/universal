<?php

return [

    /*
    |--------------------------------------------------------------------
    | Safepay
    |--------------------------------------------------------------------
    |
    | getsafepay/safepay-php hosted checkout (cards + JazzCash + EasyPaisa
    | via their aggregator). Requires a merchant account — see spec §12.1.
    | Keys live in .env only; there is no admin-panel gateway settings UI
    | yet (spec §7 flags that as a later Settings feature).
    |
    */
    'safepay' => [
        'enabled' => (bool) env('SAFEPAY_ENABLED', false),
        'environment' => env('SAFEPAY_ENVIRONMENT', 'sandbox'),
        'apiKey' => env('SAFEPAY_API_KEY'),
        'v1Secret' => env('SAFEPAY_V1_SECRET'),
        'webhookSecret' => env('SAFEPAY_WEBHOOK_SECRET'),
    ],

];

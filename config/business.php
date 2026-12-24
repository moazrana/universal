<?php

/*
|--------------------------------------------------------------------------
| Business identity (NAP + local SEO facts)
|--------------------------------------------------------------------------
|
| One place for the shop's name/address/phone, opening hours, map pin and
| social profiles, used by the footer, the LocalBusiness JSON-LD, product
| Offer seller data and llms.txt. Anything left empty is simply left out
| of the page and the structured data: a missing field is better than a
| made-up one (Google treats wrong NAP data as a negative local signal).
|
| Defaults below are Universal Scientific Supply Company's details from its
| letterhead (2026-12-14), plus WhatsApp 0331 4815098 and public email
| sales@universalscienceco.com (Moaz, 2026-12-24). Founding year, opening
| hours, map pin and coordinates are not known yet, so they default to empty and are
| left off the site until set. BUSINESS_* .env vars override everything.
| Keep them identical to the Google Business Profile once one exists.
|
*/

return [
    // Short descriptor shown under the name in the header and on the logo.
    'tagline' => env('BUSINESS_TAGLINE', 'Laboratory & Clinical Supplies'),

    // Prefix for generated order numbers, e.g. USS-2026-00001.
    'order_prefix' => env('BUSINESS_ORDER_PREFIX', 'USS'),

    'phone' => [
        'display' => env('BUSINESS_PHONE_DISPLAY', '042-37360606'),
        'e164' => env('BUSINESS_PHONE_E164', '+924237360606'),
    ],

    // Left empty, every WhatsApp button/link is hidden.
    'whatsapp' => [
        'display' => env('BUSINESS_WHATSAPP_DISPLAY', '0331 4815098'),
        // International format without "+" — what wa.me links expect.
        'number' => env('BUSINESS_WHATSAPP_NUMBER', '923314815098'),
    ],

    'email' => env('BUSINESS_EMAIL', 'sales@universalscienceco.com'),

    // Year founded, e.g. 1995. Left empty, no "since …" claims are shown.
    'founded' => env('BUSINESS_FOUNDED', ''),

    'address' => [
        'street' => env('BUSINESS_STREET', 'First Floor, Heera Centre, Abkari Road, Anarkali'),
        'locality' => env('BUSINESS_CITY', 'Lahore'),
        'region' => env('BUSINESS_REGION', 'Punjab'),
        'postal_code' => env('BUSINESS_POSTAL_CODE', '54000'),
        'country' => 'PK',
    ],

    // Exact shop coordinates (from the Google Maps pin). Left empty, no geo
    // block is emitted — a city-centre guess would point Maps at the wrong
    // place.
    'latitude' => env('BUSINESS_LATITUDE', ''),
    'longitude' => env('BUSINESS_LONGITUDE', ''),

    // Google Maps link to the shop / Business Profile ("Share" → copy link).
    'map_url' => env('BUSINESS_MAP_URL', ''),

    // Opening hours, e.g. BUSINESS_DAYS="Monday,Tuesday,Wednesday,Thursday,Friday,Saturday"
    // BUSINESS_OPENS=09:30 BUSINESS_CLOSES=19:00. All three are needed.
    'hours' => [
        'days' => array_values(array_filter(array_map('trim', explode(',', (string) env('BUSINESS_DAYS', ''))))),
        'opens' => env('BUSINESS_OPENS', ''),
        'closes' => env('BUSINESS_CLOSES', ''),
    ],

    // Real, live profile URLs only (Google Business Profile, Facebook page,
    // LinkedIn, etc.), comma-separated in BUSINESS_SAME_AS.
    'same_as' => array_values(array_filter(array_map('trim', explode(',', (string) env('BUSINESS_SAME_AS', ''))))),

    // Topics the business is an authority on — feeds `knowsAbout` in the
    // LocalBusiness JSON-LD, which AI answer engines use to match the shop to
    // questions like "where to buy lab glassware in Lahore".
    'knows_about' => [
        'Laboratory glassware',
        'Laboratory equipment',
        'Clinical and diagnostic laboratory supplies',
        'Laboratory chemicals and reagents',
        'Analytical and research grade chemicals',
        'Scientific instruments for school, college and university labs',
        'Pharmaceutical and food testing laboratory supplies',
    ],
];

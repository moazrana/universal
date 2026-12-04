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
| Defaults below are the shop's confirmed details (Moaz, 2026-12-04; the
| pin is the Google Maps place for Marshal Trading Corporation). BUSINESS_*
| .env vars override them. Keep them identical to the Google Business Profile.
|
*/

return [
    'phone' => [
        'display' => '+92 42 3743 4321',
        'e164' => '+924237434321',
    ],

    'whatsapp' => [
        'display' => '0331 4815098',
        // International format without "+" — what wa.me links expect.
        'number' => '923314815098',
    ],

    'email' => 'sales@mtradeco.com',

    'founded' => '1986',

    'address' => [
        'street' => env('BUSINESS_STREET', '32 Abkari Road, New Anarkali'),
        'locality' => env('BUSINESS_CITY', 'Lahore'),
        'region' => env('BUSINESS_REGION', 'Punjab'),
        'postal_code' => env('BUSINESS_POSTAL_CODE', '54000'),
        'country' => 'PK',
    ],

    // Exact shop coordinates (from the Google Maps pin). Left empty, no geo
    // block is emitted — a city-centre guess would point Maps at the wrong
    // place.
    'latitude' => env('BUSINESS_LATITUDE', '31.5733511'),
    'longitude' => env('BUSINESS_LONGITUDE', '74.3114701'),

    // Google Maps link to the shop / Business Profile ("Share" → copy link).
    'map_url' => env('BUSINESS_MAP_URL', 'https://maps.app.goo.gl/4hBw1SE4mWmBfEGT8'),

    // Opening hours, e.g. BUSINESS_DAYS="Monday,Tuesday,Wednesday,Thursday,Friday,Saturday"
    // BUSINESS_OPENS=09:30 BUSINESS_CLOSES=19:00. All three are needed.
    'hours' => [
        'days' => array_values(array_filter(array_map('trim', explode(',', (string) env('BUSINESS_DAYS', 'Monday,Tuesday,Wednesday,Thursday,Friday,Saturday'))))),
        'opens' => env('BUSINESS_OPENS', '10:00'),
        'closes' => env('BUSINESS_CLOSES', '18:00'),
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
        'Laboratory chemicals and reagents',
        'Analytical and research grade chemicals',
        'Scientific instruments for school, college and university labs',
        'Pharmaceutical and food testing laboratory supplies',
    ],
];

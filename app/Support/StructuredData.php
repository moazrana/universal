<?php

namespace App\Support;

/**
 * Builds the schema.org JSON-LD that's shared between pages: the sitewide
 * LocalBusiness (Store) node, and the shipping/returns/seller data that every
 * product Offer carries. Everything is read from config/business.php and
 * config/shipping.php, so the structured data can't drift from what the
 * footer and the policy pages tell visitors.
 */
class StructuredData
{
    /**
     * ISO 3166-2:PK subdivision codes for the zone keys in config/shipping.php
     * — Google's OfferShippingDetails wants region codes, not names.
     */
    private const REGION_CODES = [
        'punjab' => 'PB',
        'sindh' => 'SD',
        'islamabad' => 'IS',
        'islamabad capital territory' => 'IS',
        'khyber pakhtunkhwa' => 'KP',
        'balochistan' => 'BA',
        'gilgit-baltistan' => 'GB',
        'azad jammu and kashmir' => 'JK',
    ];

    // Matches the Delivery & Shipping policy (dispatch 1–3, delivery 2–5 working days).
    private const HANDLING_DAYS = [1, 3];

    private const TRANSIT_DAYS = [2, 5];

    // Matches the Returns & Refunds policy (unopened items within 14 days).
    private const RETURN_DAYS = 14;

    public static function businessId(): string
    {
        return route('home').'#business';
    }

    /**
     * The sitewide Store node. Unknown facts (street, hours, coordinates,
     * profiles) are omitted rather than guessed.
     */
    public static function localBusiness(): array
    {
        $address = array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => config('business.address.street'),
            'addressLocality' => config('business.address.locality'),
            'addressRegion' => config('business.address.region'),
            'postalCode' => config('business.address.postal_code'),
            'addressCountry' => config('business.address.country'),
        ]);

        $node = [
            '@context' => 'https://schema.org',
            '@type' => 'Store',
            '@id' => self::businessId(),
            'name' => config('app.brand'),
            'description' => 'Laboratory and clinical supplies: scientific equipment, glassware and chemicals supplier in Lahore, Pakistan, serving universities, hospitals, clinical and research labs, schools and industrial QC labs'
                .(config('business.founded') ? ' since '.config('business.founded') : '').'.',
            'url' => route('home'),
            'logo' => asset('images/logo-full.svg'),
            'image' => asset('images/og-default.png'),
            'telephone' => config('business.phone.e164'),
            'email' => config('business.email'),
            'address' => $address,
            'areaServed' => ['@type' => 'Country', 'name' => 'Pakistan'],
            'currenciesAccepted' => 'PKR',
            'paymentAccepted' => 'Cash on Delivery',
            'knowsAbout' => config('business.knows_about'),
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    'contactType' => 'sales',
                    'telephone' => config('business.phone.e164'),
                    'email' => config('business.email'),
                    'areaServed' => 'PK',
                    'availableLanguage' => ['English', 'Urdu'],
                ],
            ],
        ];

        if (config('business.founded')) {
            $node['foundingDate'] = config('business.founded');
        }

        if (self::hasWhatsApp()) {
            $node['contactPoint'][] = [
                '@type' => 'ContactPoint',
                'contactType' => 'customer support',
                'telephone' => '+'.config('business.whatsapp.number'),
                'url' => self::whatsAppUrl(),
                'areaServed' => 'PK',
                'availableLanguage' => ['English', 'Urdu'],
            ];
        }

        if (config('business.latitude') && config('business.longitude')) {
            $node['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => (float) config('business.latitude'),
                'longitude' => (float) config('business.longitude'),
            ];
        }

        if ($mapUrl = config('business.map_url')) {
            $node['hasMap'] = $mapUrl;
        }

        if (self::hasOpeningHours()) {
            $node['openingHoursSpecification'] = [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => config('business.hours.days'),
                'opens' => config('business.hours.opens'),
                'closes' => config('business.hours.closes'),
            ];
        }

        if ($sameAs = config('business.same_as')) {
            $node['sameAs'] = $sameAs;
        }

        return $node;
    }

    /**
     * Seller, condition, shipping and return-policy fields for a product
     * Offer. Google flags these as missing on merchant listings when absent.
     */
    public static function offerExtras(float $price): array
    {
        return [
            'itemCondition' => 'https://schema.org/NewCondition',
            'priceValidUntil' => now()->addYear()->endOfYear()->toDateString(),
            'seller' => ['@id' => self::businessId()],
            'shippingDetails' => self::shippingDetails($price),
            'hasMerchantReturnPolicy' => self::returnPolicy(),
        ];
    }

    public static function shippingDetails(float $price): array
    {
        $free = $price >= (float) config('shipping.free_shipping_threshold');

        $deliveryTime = [
            '@type' => 'ShippingDeliveryTime',
            'handlingTime' => [
                '@type' => 'QuantitativeValue',
                'minValue' => self::HANDLING_DAYS[0],
                'maxValue' => self::HANDLING_DAYS[1],
                'unitCode' => 'DAY',
            ],
            'transitTime' => [
                '@type' => 'QuantitativeValue',
                'minValue' => self::TRANSIT_DAYS[0],
                'maxValue' => self::TRANSIT_DAYS[1],
                'unitCode' => 'DAY',
            ],
        ];

        $details = [];
        $seen = [];

        foreach (config('shipping.zone_rates') as $zone => $rate) {
            $code = self::REGION_CODES[strtolower($zone)] ?? null;

            if (! $code || isset($seen[$code])) {
                continue;
            }

            $seen[$code] = true;
            $details[] = [
                '@type' => 'OfferShippingDetails',
                'shippingRate' => [
                    '@type' => 'MonetaryAmount',
                    'value' => $free ? 0 : (float) $rate,
                    'currency' => 'PKR',
                ],
                'shippingDestination' => [
                    '@type' => 'DefinedRegion',
                    'addressCountry' => 'PK',
                    'addressRegion' => $code,
                ],
                'deliveryTime' => $deliveryTime,
            ];
        }

        return $details;
    }

    public static function returnPolicy(): array
    {
        return [
            '@type' => 'MerchantReturnPolicy',
            'applicableCountry' => 'PK',
            'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
            'merchantReturnDays' => self::RETURN_DAYS,
            'returnMethod' => 'https://schema.org/ReturnByMail',
            'returnFees' => 'https://schema.org/ReturnShippingFees',
            'merchantReturnLink' => route('policies.returns'),
        ];
    }

    public static function hasOpeningHours(): bool
    {
        return config('business.hours.days') && config('business.hours.opens') && config('business.hours.closes');
    }

    /**
     * "Mon–Sat, 09:30–19:00" for the footer, or null when hours aren't set.
     */
    public static function openingHoursLine(): ?string
    {
        if (! self::hasOpeningHours()) {
            return null;
        }

        $days = collect(config('business.hours.days'))->map(fn ($day) => substr($day, 0, 3));
        $label = $days->count() > 2 ? $days->first().'–'.$days->last() : $days->implode(', ');

        return $label.', '.config('business.hours.opens').'–'.config('business.hours.closes');
    }

    public static function addressLine(): string
    {
        return collect([
            config('business.address.street'),
            config('business.address.locality'),
            config('business.address.postal_code'),
            'Pakistan',
        ])->filter()->implode(', ');
    }

    public static function hasWhatsApp(): bool
    {
        return (bool) config('business.whatsapp.number');
    }

    /**
     * "email x, call y, or WhatsApp z" — only the channels that are set.
     */
    public static function contactSentence(): string
    {
        $parts = array_values(array_filter([
            config('business.email') ? 'email '.config('business.email') : null,
            config('business.phone.display') ? 'call '.config('business.phone.display') : null,
            self::hasWhatsApp() ? 'WhatsApp '.config('business.whatsapp.display') : null,
        ]));

        if (count($parts) < 2) {
            return implode('', $parts);
        }

        $last = array_pop($parts);

        return implode(', ', $parts).(count($parts) > 1 ? ',' : '').' or '.$last;
    }

    public static function whatsAppUrl(?string $message = null): string
    {
        $url = 'https://wa.me/'.config('business.whatsapp.number');

        return $message ? $url.'?text='.rawurlencode($message) : $url;
    }
}

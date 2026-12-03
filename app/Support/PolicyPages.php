<?php

namespace App\Support;

/**
 * Content for the storefront policy pages (privacy, terms, returns, delivery).
 *
 * Each page is a list of sections; a section has a heading, paragraphs and
 * an optional bullet list. Kept as plain text (escaped on render) so the copy
 * can be edited here without touching markup.
 */
class PolicyPages
{
    public const LAST_UPDATED = '3 December 2026';

    /**
     * @return array{title: string, heading: string, description: string, intro: string, sections: array<int, array{heading: string, paragraphs?: array<int, string>, bullets?: array<int, string>}>}|null
     */
    public static function find(string $key): ?array
    {
        return match ($key) {
            'privacy' => self::privacy(),
            'terms' => self::terms(),
            'returns' => self::returns(),
            'delivery' => self::delivery(),
            default => null,
        };
    }

    /**
     * Footer/sitemap listing: route name => link text.
     *
     * @return array<string, string>
     */
    public static function links(): array
    {
        return [
            'policies.delivery' => 'Delivery & shipping',
            'policies.returns' => 'Returns & refunds',
            'policies.privacy' => 'Privacy policy',
            'policies.terms' => 'Terms & conditions',
        ];
    }

    private static function contactLine(): string
    {
        return 'email sales@mtradeco.com, call +92 42 3743 4321, or WhatsApp 0331 4815098';
    }

    private static function privacy(): array
    {
        $brand = config('app.brand');

        return [
            'title' => 'Privacy Policy | '.$brand,
            'heading' => 'Privacy Policy',
            'description' => "How {$brand} collects, uses and protects the personal information you share when you order or contact us.",
            'intro' => "{$brand} (\"we\", \"us\") runs this website to sell laboratory equipment, glassware and chemicals in Pakistan. This policy explains what personal information we collect, why, and the choices you have.",
            'sections' => [
                [
                    'heading' => 'Information we collect',
                    'bullets' => [
                        'Order details: your name, email address, phone number, delivery address, and the products you order.',
                        'Account details, if you create an account: your name, email address and a securely hashed password.',
                        'Messages you send us through the contact form, email or WhatsApp.',
                        'Basic technical data needed to run the site, such as your IP address and browser type in our server logs.',
                    ],
                ],
                [
                    'heading' => 'How we use it',
                    'bullets' => [
                        'To process, deliver and support your orders, including order confirmation emails and invoices.',
                        'To reply to your questions and quotation requests.',
                        'To keep the website secure and prevent fraud or abuse.',
                        'To meet our legal, tax and accounting obligations.',
                    ],
                    'paragraphs' => [
                        'We do not sell or rent your personal information to anyone.',
                    ],
                ],
                [
                    'heading' => 'Payments',
                    'paragraphs' => [
                        'Online payments are processed directly by our payment gateway (Safepay). Your card or wallet details are entered on the gateway\'s secure page, and we never see or store them. For Cash on Delivery orders, payment is collected by the courier.',
                    ],
                ],
                [
                    'heading' => 'Who we share it with',
                    'paragraphs' => [
                        'We share only what is needed to complete your order: your name, phone number and delivery address with our courier partners, and order and payment details with our payment gateway. We may also disclose information when required by Pakistani law or a lawful request from authorities.',
                    ],
                ],
                [
                    'heading' => 'Cookies',
                    'paragraphs' => [
                        'We use only the cookies the site needs to work, such as keeping your cart and login session and protecting forms against forgery. We do not use advertising cookies.',
                    ],
                ],
                [
                    'heading' => 'How long we keep it',
                    'paragraphs' => [
                        'We keep order records for as long as needed for accounting, tax and warranty purposes. Contact-form messages and account details are kept until they are no longer needed or you ask us to delete them.',
                    ],
                ],
                [
                    'heading' => 'Your choices',
                    'paragraphs' => [
                        'You can ask us for a copy of the personal information we hold about you, or ask us to correct or delete it, where we are not required to keep it by law. To do so, '.self::contactLine().'.',
                    ],
                ],
            ],
        ];
    }

    private static function terms(): array
    {
        $brand = config('app.brand');

        return [
            'title' => 'Terms & Conditions | '.$brand,
            'heading' => 'Terms & Conditions',
            'description' => "The terms that apply when you browse and buy laboratory equipment and chemicals from {$brand}.",
            'intro' => "These terms apply to every order placed on this website with {$brand}, Lahore, Pakistan. By placing an order you agree to them.",
            'sections' => [
                [
                    'heading' => 'Products and information',
                    'paragraphs' => [
                        'We describe products as accurately as we can, but images may be illustrative and packaging or appearance can vary by batch or manufacturer. Please check specifications, grades and compatibility before ordering, and ask us if anything is unclear.',
                    ],
                ],
                [
                    'heading' => 'Prices',
                    'paragraphs' => [
                        'All prices are in Pakistani Rupees (PKR). Shipping is calculated at checkout as described in our Delivery & Shipping policy. Prices can change without notice, but the price shown when you place your order is the price you pay. If a product is listed at a clearly wrong price, we will contact you before dispatch and you may cancel for a full refund.',
                    ],
                ],
                [
                    'heading' => 'Orders',
                    'paragraphs' => [
                        'Your order is confirmed when you receive our order confirmation email. We may cancel an order, with a full refund of anything paid, if an item is out of stock, discontinued, mispriced, or if we cannot verify the order. For institutional or bulk orders, we can issue a formal quotation on request.',
                    ],
                ],
                [
                    'heading' => 'Payment',
                    'paragraphs' => [
                        'We accept Cash on Delivery and, where enabled at checkout, online payment through our payment gateway. Online payments must be confirmed by the gateway before an order is treated as paid.',
                    ],
                ],
                [
                    'heading' => 'Safe use of laboratory products',
                    'paragraphs' => [
                        'Our products are intended for laboratory, educational, research and industrial use by people trained to use them. You are responsible for handling, storing, using and disposing of products safely and lawfully, following the manufacturer\'s instructions and any safety data sheet (MSDS/SDS). Some chemicals may require additional verification before dispatch.',
                    ],
                ],
                [
                    'heading' => 'Delivery, returns and warranty',
                    'paragraphs' => [
                        'Delivery is covered by our Delivery & Shipping policy, and returns and refunds by our Returns & Refunds policy. Equipment carries the manufacturer\'s warranty where one applies.',
                    ],
                ],
                [
                    'heading' => 'Liability',
                    'paragraphs' => [
                        'To the extent permitted by law, our liability for any order is limited to the amount you paid for the products concerned. We are not liable for indirect losses, or for losses caused by incorrect handling or use of a product.',
                    ],
                ],
                [
                    'heading' => 'Governing law',
                    'paragraphs' => [
                        'These terms are governed by the laws of Pakistan, and the courts of Lahore have jurisdiction over any dispute.',
                    ],
                ],
                [
                    'heading' => 'Changes and contact',
                    'paragraphs' => [
                        'We may update these terms from time to time; the version on this page when you order applies to that order. Questions? '.ucfirst(self::contactLine()).'.',
                    ],
                ],
            ],
        ];
    }

    private static function returns(): array
    {
        $brand = config('app.brand');

        return [
            'title' => 'Returns & Refunds Policy | '.$brand,
            'heading' => 'Returns & Refunds',
            'description' => "How to report damaged or wrong items and return products bought from {$brand}, and how refunds are paid.",
            'intro' => 'We want every order to arrive correct and in good condition. If something is wrong, contact us quickly and we will put it right.',
            'sections' => [
                [
                    'heading' => 'Damaged, faulty, wrong or missing items',
                    'paragraphs' => [
                        'Please check your parcel when it arrives. If an item is broken, faulty, not what you ordered, or missing, tell us within 48 hours of delivery with your order number and photo or video proof of the item and its packaging. Reports made after 48 hours, or without photo or video proof, cannot be accepted. Once your report is confirmed, we will replace or refund the item and cover the return shipping.',
                    ],
                ],
                [
                    'heading' => 'Changed your mind',
                    'paragraphs' => [
                        'Unused equipment and unopened items in their original, undamaged packaging can be returned within 14 days of delivery. Contact us first to arrange the return. In this case the return shipping is paid by you, and the original delivery charge is not refunded.',
                    ],
                ],
                [
                    'heading' => 'Items we cannot take back',
                    'paragraphs' => [
                        'For safety and quality reasons, the following cannot be returned unless they arrived damaged, faulty or wrong:',
                    ],
                    'bullets' => [
                        'Chemicals and reagents once the seal has been opened.',
                        'Consumables and glassware that have been used.',
                        'Items ordered specially for you or cut/made to your specification.',
                    ],
                ],
                [
                    'heading' => 'Refunds',
                    'paragraphs' => [
                        'Once we receive and check a returned item, we refund within 14 days. Online payments are refunded to the original payment method; Cash on Delivery orders are refunded by bank transfer or mobile wallet to an account you provide.',
                    ],
                ],
                [
                    'heading' => 'Warranty',
                    'paragraphs' => [
                        'Instruments that carry a manufacturer\'s warranty are covered under its terms. Contact us and we will help arrange the repair or replacement.',
                    ],
                ],
                [
                    'heading' => 'How to start a return',
                    'paragraphs' => [
                        ucfirst(self::contactLine()).', with your order number.',
                    ],
                ],
            ],
        ];
    }

    private static function delivery(): array
    {
        $brand = config('app.brand');
        $threshold = number_format((float) config('shipping.free_shipping_threshold'));

        $rates = collect(config('shipping.zone_rates'))
            // "islamabad" and "islamabad capital territory" share a rate; list once.
            ->reject(fn ($rate, $zone) => $zone === 'islamabad capital territory')
            ->map(fn ($rate, $zone) => ucwords(str_replace(' and ', ' & ', $zone), ' -').': PKR '.number_format((float) $rate))
            ->values()
            ->push('Anywhere else in Pakistan: PKR '.number_format((float) config('shipping.default_rate')))
            ->all();

        return [
            'title' => 'Delivery & Shipping Policy | '.$brand,
            'heading' => 'Delivery & Shipping',
            'description' => "Nationwide delivery across Pakistan from {$brand}, Lahore: shipping rates, free delivery over PKR {$threshold}, and delivery times.",
            'intro' => 'We deliver laboratory equipment, glassware and chemicals to every province of Pakistan from our base in Lahore.',
            'sections' => [
                [
                    'heading' => 'Shipping charges',
                    'paragraphs' => [
                        "Delivery is free on orders of PKR {$threshold} or more. Below that, a flat charge applies based on the delivery province, and is shown at checkout before you place your order:",
                    ],
                    'bullets' => $rates,
                ],
                [
                    'heading' => 'Delivery times',
                    'paragraphs' => [
                        'In-stock items are usually dispatched within 1 to 3 working days of your order being confirmed, and most deliveries arrive 2 to 5 working days after dispatch, depending on the city. We will contact you if an item needs longer, for example when it is ordered in for you.',
                    ],
                ],
                [
                    'heading' => 'Cash on Delivery',
                    'paragraphs' => [
                        'For Cash on Delivery orders, please have the exact amount ready to pay the courier. We may call to confirm larger COD orders before dispatch.',
                    ],
                ],
                [
                    'heading' => 'Packing and checking your parcel',
                    'paragraphs' => [
                        'Glassware and instruments are packed to travel safely. Please check your parcel on arrival, and report any damage within 48 hours, with photo or video proof, as described in our Returns & Refunds policy.',
                    ],
                ],
                [
                    'heading' => 'Chemicals',
                    'paragraphs' => [
                        'Some chemicals are subject to courier or regulatory restrictions and may need extra verification or a different shipping method. We will contact you if this applies to your order.',
                    ],
                ],
                [
                    'heading' => 'Bulk and institutional orders',
                    'paragraphs' => [
                        'For large, heavy or institutional orders, '.self::contactLine().' and we will arrange delivery and a quotation.',
                    ],
                ],
            ],
        ];
    }
}

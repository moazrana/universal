<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Support\StructuredData;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class LlmsTxtController extends Controller
{
    public function index(): Response
    {
        $body = Cache::remember('llms.txt', 3600, fn () => $this->render());

        return response($body, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    private function render(): string
    {
        $categories = Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->withCount(['products' => fn ($query) => $query->where('is_active', true)])
            ->with(['children' => fn ($query) => $query
                ->where('is_active', true)
                ->withCount(['products' => fn ($query) => $query->where('is_active', true)])
                ->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();

        $lines = [
            '# '.config('app.brand'),
            '',
            '> '.config('business.tagline').': scientific laboratory equipment, glassware and chemicals supplier based in Lahore, Pakistan, serving universities, hospitals, clinical and research labs, and QC/industrial labs.',
            '',
            '## Facts',
            ...(config('business.founded') ? ['- Founded: '.config('business.founded')] : []),
            '- Location: '.StructuredData::addressLine(),
            ...(StructuredData::openingHoursLine() ? ['- Opening hours: '.StructuredData::openingHoursLine().' (Pakistan time)'] : []),
            ...(config('business.map_url') ? ['- Map: '.config('business.map_url')] : []),
            '- Contact: '.collect([
                config('business.email'),
                config('business.phone.display') ? config('business.phone.display').' (landline)' : null,
                StructuredData::hasWhatsApp() ? 'WhatsApp '.config('business.whatsapp.display') : null,
            ])->filter()->implode(', '),
            '- Customers: individual researchers and students, plus universities, hospitals, research institutes, and industrial/QC labs (B2B and B2C, guest checkout available)',
            '- Delivery: nationwide across Pakistan; dispatch in 1-3 working days, delivery in 2-5 working days; free delivery on orders over PKR '.number_format((float) config('shipping.free_shipping_threshold')),
            '- Returns: unopened items within 14 days; damaged or wrong items reported within 48 hours with photo/video proof are replaced or refunded',
            '- Quotations: institutions can send a full item list by email or phone for a single quotation',
            '- Payment methods: Cash on Delivery on every order; online payment via Safepay where enabled',
            '',
            '## Categories',
        ];

        foreach ($categories as $category) {
            // The category page lists its own products plus its subcategories' products,
            // so the count here has to include them too or it badly undercounts.
            $total = $category->products_count + $category->children->sum('products_count');
            $lines[] = "- [{$category->name}](".route('category.show', $category).") — {$total} products";

            foreach ($category->children as $child) {
                $lines[] = "  - [{$child->name}](".route('category.show', $child).") — {$child->products_count} products";
            }
        }

        $lines[] = '';
        $lines[] = '## Key pages';
        $lines[] = '- [Shop all products]('.route('shop').')';
        $lines[] = '- [Frequently asked questions]('.route('faq').')';
        $lines[] = '- [Delivery & shipping policy]('.route('policies.delivery').')';
        $lines[] = '- [Returns & refunds policy]('.route('policies.returns').')';
        $lines[] = '- [XML sitemap]('.route('sitemap.index').')';

        return implode("\n", $lines)."\n";
    }
}

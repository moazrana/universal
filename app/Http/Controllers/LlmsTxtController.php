<?php

namespace App\Http\Controllers;

use App\Models\Category;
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
            '> Scientific laboratory equipment and chemicals supplier based in Lahore, Pakistan, serving universities, hospitals, research institutions, and QC/industrial labs since 1986.',
            '',
            '## Facts',
            '- Founded: 1986',
            '- Location: Lahore, Pakistan',
            '- Contact: sales@mtradeco.com, +92 42 3743 4321 (landline), WhatsApp +92 331 4815098',
            '- Customers: individual researchers and students, plus universities, hospitals, research institutes, and industrial/QC labs (B2B and B2C, guest checkout available)',
            '- Delivery: nationwide across Pakistan',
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
        $lines[] = '- [XML sitemap]('.route('sitemap.index').')';

        return implode("\n", $lines)."\n";
    }
}

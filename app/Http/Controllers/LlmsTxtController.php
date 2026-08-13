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
            ->orderBy('sort_order')
            ->get();

        $lines = [
            '# '.config('app.name'),
            '',
            '> Scientific laboratory equipment and chemicals supplier based in Lahore, Pakistan, serving universities, hospitals, research institutions, and QC/industrial labs since 1986.',
            '',
            '## Facts',
            '- Founded: 1986',
            '- Location: Lahore, Pakistan',
            '- Contact: info@marshaltrading.test, +92 42 3743 4321 (landline), WhatsApp +92 331 4815098',
            '- Customers: individual researchers and students, plus universities, hospitals, research institutes, and industrial/QC labs (B2B and B2C, guest checkout available)',
            '- Delivery: nationwide across Pakistan',
            '- Payment methods: Cash on Delivery; online payment (cards, JazzCash, EasyPaisa) where enabled',
            '- MSDS/SDS provided for chemical products where available',
            '',
            '## Categories',
        ];

        foreach ($categories as $category) {
            $lines[] = "- [{$category->name}](".route('category.show', $category).") — {$category->products_count} products";
        }

        $lines[] = '';
        $lines[] = '## Key pages';
        $lines[] = '- [Shop all products]('.route('shop').')';
        $lines[] = '- [Frequently asked questions]('.route('faq').')';
        $lines[] = '- [XML sitemap]('.route('sitemap.index').')';

        return implode("\n", $lines)."\n";
    }
}

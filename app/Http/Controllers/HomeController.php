<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\Cache\TagCache;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const HOME_CATEGORY_LIMIT = 5;

    public function index(): View
    {
        $featured = TagCache::remember(
            ['products'],
            'home.featured',
            3600,
            fn () => Product::active()->featured()->with(['primaryImage', 'variations'])->latest()->take(8)->get()
        );

        $categories = TagCache::remember(
            ['categories'],
            'home.categories.v2',
            3600,
            // Up to 5 categories: top-level ones first, then the sub-categories
            // with the most active products (e.g. categories the product import
            // created under "Laboratory Equipment"). Empty sub-categories are skipped.
            fn () => Category::where('is_active', true)
                ->withCount(['products' => fn ($query) => $query->active()])
                ->where(fn ($query) => $query->whereNull('parent_id')->orWhereHas('products', fn ($products) => $products->active()))
                ->orderByRaw('parent_id IS NULL DESC')
                ->orderBy('sort_order')
                ->orderByDesc('products_count')
                ->orderBy('name')
                ->take(self::HOME_CATEGORY_LIMIT)
                ->get()
        );

        return view('home', compact('featured', 'categories'));
    }
}

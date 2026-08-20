<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\Cache\TagCache;
use Illuminate\View\View;

class HomeController extends Controller
{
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
            'home.categories',
            3600,
            fn () => Category::whereNull('parent_id')->where('is_active', true)->orderBy('sort_order')->take(8)->get()
        );

        return view('home', compact('featured', 'categories'));
    }
}

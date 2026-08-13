<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featured = Cache::tags(['products'])->remember(
            'home.featured',
            3600,
            fn () => Product::active()->featured()->with('primaryImage')->latest()->take(8)->get()
        );

        $categories = Cache::tags(['categories'])->remember(
            'home.categories',
            3600,
            fn () => Category::whereNull('parent_id')->where('is_active', true)->orderBy('sort_order')->take(8)->get()
        );

        return view('home', compact('featured', 'categories'));
    }
}

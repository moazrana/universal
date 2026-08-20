<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $term = trim((string) $request->input('q', ''));

        $products = collect();

        if ($term !== '') {
            $products = Product::active()
                ->where(function ($query) use ($term) {
                    $query->whereFullText(
                        ['name', 'short_description', 'description', 'sku', 'cas_number'],
                        $term,
                        ['mode' => 'boolean']
                    )
                        ->orWhere('sku', 'like', "%{$term}%")
                        ->orWhere('cas_number', 'like', "%{$term}%");
                })
                ->with(['primaryImage', 'variations'])
                ->paginate(12)
                ->withQueryString();
        }

        return view('shop.search', ['products' => $products, 'term' => $term]);
    }
}

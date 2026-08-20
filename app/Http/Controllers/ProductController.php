<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\Cache\TagCache;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load([
            'images', 'category', 'brand', 'productAttributes.values',
            'variations' => fn ($q) => $q->active()->with('attributeValues.attribute'),
        ]);
        $product->incrementQuietly('views_count');

        $related = TagCache::remember(
            ['products'],
            "product.{$product->id}.related",
            3600,
            fn () => Product::active()
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->with(['primaryImage', 'variations'])
                ->limit(4)
                ->get()
        );

        $breadcrumbs = $this->breadcrumbs($product);

        return view('shop.product', compact('product', 'related', 'breadcrumbs'));
    }

    public function msds(Product $product): Response
    {
        abort_unless($product->is_active && $product->msds_file, 404);

        return Storage::disk('local')->download($product->msds_file, $product->sku.'-msds.pdf');
    }

    private function breadcrumbs(Product $product): array
    {
        $chain = [];
        $category = $product->category;

        while ($category) {
            $chain[] = $category;
            $category = $category->parent;
        }

        $chain = array_reverse($chain);

        $trail = [['name' => 'Home', 'url' => route('home')]];

        /** @var Category $cat */
        foreach ($chain as $cat) {
            $trail[] = ['name' => $cat->name, 'url' => route('category.show', $cat)];
        }

        $trail[] = ['name' => $product->name, 'url' => route('product.show', $product)];

        return $trail;
    }
}

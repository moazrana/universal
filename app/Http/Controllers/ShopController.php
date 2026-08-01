<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()->active();

        return $this->render($request, $query, null);
    }

    public function category(Request $request, Category $category): View
    {
        abort_unless($category->is_active, 404);

        $categoryIds = $category->children()->pluck('id')->push($category->id);

        $query = Product::query()->active()->whereIn('category_id', $categoryIds);

        return $this->render($request, $query, $category);
    }

    private function render(Request $request, Builder $query, ?Category $category): View
    {
        $scopeIds = (clone $query)->pluck('id');

        $brands = Brand::whereHas('products', fn (Builder $q) => $q->whereIn('id', $scopeIds))
            ->orderBy('name')
            ->get();

        $purityGrades = Product::whereIn('id', $scopeIds)->whereNotNull('purity_grade')->distinct()->pluck('purity_grade')->sort()->values();
        $hazardClasses = Product::whereIn('id', $scopeIds)->whereNotNull('hazard_class')->distinct()->pluck('hazard_class')->sort()->values();

        if ($request->filled('brand')) {
            $query->whereIn('brand_id', (array) $request->input('brand'));
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', (float) $request->input('price_min'));
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', (float) $request->input('price_max'));
        }

        if ($request->boolean('in_stock')) {
            $query->where('stock_status', 'in_stock');
        }

        if ($request->filled('purity_grade')) {
            $query->where('purity_grade', $request->input('purity_grade'));
        }

        if ($request->filled('hazard_class')) {
            $query->where('hazard_class', $request->input('hazard_class'));
        }

        match ($request->input('sort')) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, price) asc'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) desc'),
            'name' => $query->orderBy('name'),
            default => $query->latest(),
        };

        $products = $query->with(['primaryImage', 'brand'])->paginate(12)->withQueryString();

        $categories = Category::whereNull('parent_id')->where('is_active', true)->orderBy('sort_order')->get();

        return view('shop.index', [
            'products' => $products,
            'category' => $category,
            'categories' => $categories,
            'brands' => $brands,
            'purityGrades' => $purityGrades,
            'hazardClasses' => $hazardClasses,
            'breadcrumbs' => $this->breadcrumbs($category),
        ]);
    }

    private function breadcrumbs(?Category $category): array
    {
        $trail = [['name' => 'Home', 'url' => route('home')]];

        if (! $category) {
            $trail[] = ['name' => 'Shop', 'url' => route('shop')];

            return $trail;
        }

        $chain = [];
        $node = $category;

        while ($node) {
            $chain[] = $node;
            $node = $node->parent;
        }

        foreach (array_reverse($chain) as $cat) {
            $trail[] = ['name' => $cat->name, 'url' => route('category.show', $cat)];
        }

        return $trail;
    }
}

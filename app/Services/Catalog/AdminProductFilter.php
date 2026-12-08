<?php

namespace App\Services\Catalog;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

class AdminProductFilter
{
    /**
     * Build the admin product listing query from validated filters.
     *
     * @param  array<string, string>  $filters
     */
    public function query(array $filters): Builder
    {
        $query = Product::query()->with(['category', 'brand'])->withCount('images');

        if ($term = trim($filters['q'] ?? '')) {
            $like = '%'.addcslashes($term, '\\%_').'%';

            $query->where(function (Builder $query) use ($like) {
                $query->where('name', 'like', $like)
                    ->orWhere('sku', 'like', $like)
                    ->orWhereHas('variations', fn (Builder $query) => $query->where('sku', 'like', $like));
            });
        }

        if (! empty($filters['category'])) {
            $query->whereIn('category_id', $this->categoryWithDescendants((int) $filters['category']));
        }

        if (! empty($filters['brand'])) {
            $query->where('brand_id', (int) $filters['brand']);
        }

        if (! empty($filters['stock_status'])) {
            $query->where('stock_status', $filters['stock_status']);
        }

        if (isset($filters['active'])) {
            $query->where('is_active', $filters['active'] === '1');
        }

        if (($filters['images'] ?? null) === 'with') {
            $query->has('images');
        } elseif (($filters['images'] ?? null) === 'without') {
            $query->doesntHave('images');
        }

        $min = isset($filters['price_min']) ? (float) $filters['price_min'] : null;
        $max = isset($filters['price_max']) ? (float) $filters['price_max'] : null;

        if ($min !== null && $max !== null && $min > $max) {
            [$min, $max] = [$max, $min];
        }

        if ($min !== null) {
            $query->where('price', '>=', $min);
        }

        if ($max !== null) {
            $query->where('price', '<=', $max);
        }

        match ($filters['sort'] ?? 'name') {
            'newest' => $query->latest('id'),
            'price_asc' => $query->orderBy('price')->orderBy('name'),
            'price_desc' => $query->orderByDesc('price')->orderBy('name'),
            'stock_asc' => $query->orderBy('stock_quantity')->orderBy('name'),
            default => $query->orderBy('name'),
        };

        return $query;
    }

    /**
     * A parent category filter should also match products filed under its sub-categories.
     *
     * @return array<int, int>
     */
    private function categoryWithDescendants(int $categoryId): array
    {
        $ids = [$categoryId];
        $frontier = [$categoryId];

        while ($frontier) {
            $frontier = Category::whereIn('parent_id', $frontier)
                ->whereNotIn('id', $ids)
                ->pluck('id')
                ->all();
            $ids = array_merge($ids, $frontier);
        }

        return $ids;
    }
}

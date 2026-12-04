<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariation;
use App\Services\Cache\TagCache;
use Illuminate\Http\Response;

/**
 * Product data feed for Meta Commerce Manager (WhatsApp Business catalog,
 * Facebook/Instagram shops). Commerce Manager fetches this URL on a
 * schedule, so the WhatsApp catalog follows site prices, stock and photos
 * without manual edits.
 *
 * Only active products with at least one photo are listed — Meta rejects
 * items without image_link. Variable products get one row per active
 * variation, grouped by item_group_id.
 *
 * Field reference: https://developers.facebook.com/docs/commerce-platform/catalog/fields/
 */
class MetaCatalogFeedController extends Controller
{
    private const COLUMNS = [
        'id', 'title', 'description', 'availability', 'condition', 'price', 'sale_price',
        'link', 'image_link', 'additional_image_link', 'brand', 'product_type', 'item_group_id',
    ];

    public function index(): Response
    {
        $csv = TagCache::remember(['products', 'categories'], 'feeds.meta-catalog', 3600, fn () => $this->render());

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Robots-Tag' => 'noindex',
        ]);
    }

    private function render(): string
    {
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, self::COLUMNS);

        Product::query()
            ->active()
            ->whereHas('images')
            ->with([
                'images', 'brand', 'category.parent',
                'variations' => fn ($q) => $q->active()->with('attributeValues.attribute'),
            ])
            ->orderBy('id')
            ->chunk(200, function ($products) use ($handle) {
                foreach ($products as $product) {
                    foreach ($this->rows($product) as $row) {
                        fputcsv($handle, array_map(fn ($column) => $row[$column] ?? '', self::COLUMNS));
                    }
                }
            });

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv;
    }

    private function rows(Product $product): array
    {
        $images = $product->images->map->url()->values();
        $category = $product->category;

        $base = [
            'description' => $this->description($product),
            'condition' => 'new',
            'link' => route('product.show', $product),
            'image_link' => $images->first(),
            'additional_image_link' => $images->slice(1, 10)->implode(','),
            'brand' => $product->brand?->name ?: config('app.brand'),
            'product_type' => $category
                ? collect([$category->parent?->name, $category->name])->filter()->implode(' > ')
                : '',
        ];

        if ($product->has_variations && $product->variations->isNotEmpty()) {
            return $product->variations->map(fn (ProductVariation $variation) => $base + [
                'id' => $variation->sku,
                'item_group_id' => $product->sku,
                'title' => $this->title($product->name.' - '.$variation->attributeValues->pluck('value')->implode(', ')),
                'availability' => $variation->inStock() ? 'in stock' : 'out of stock',
                'price' => $this->money($variation->price),
                'sale_price' => $variation->isOnSale() ? $this->money($variation->sale_price) : '',
            ])->all();
        }

        return [$base + [
            'id' => $product->sku,
            'title' => $this->title($product->name),
            'availability' => $product->stock_status === 'in_stock' ? 'in stock' : 'out of stock',
            'price' => $this->money($product->price),
            'sale_price' => $product->isOnSale() ? $this->money($product->sale_price) : '',
        ]];
    }

    private function title(string $title): string
    {
        // Meta's limit is 200 characters; ~65 shows in the WhatsApp catalog.
        return str($title)->squish()->limit(150, '')->value();
    }

    private function description(Product $product): string
    {
        $text = $product->short_description ?: $product->description;

        return str($text ?: $product->name)->squish()->limit(5000, '')->value();
    }

    private function money(mixed $amount): string
    {
        return number_format((float) $amount, 2, '.', '').' PKR';
    }
}

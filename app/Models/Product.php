<?php

namespace App\Models;

use App\Services\Cache\TagCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'price',
        'sale_price',
        'has_variations',
        'currency',
        'stock_quantity',
        'stock_status',
        'manage_stock',
        'unit',
        'cas_number',
        'chemical_formula',
        'purity_grade',
        'hazard_class',
        'is_restricted',
        'requires_end_use_declaration',
        'msds_file',
        'specifications',
        'weight_grams',
        'length_mm',
        'width_mm',
        'height_mm',
        'meta_title',
        'meta_description',
        'canonical_url',
        'is_active',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'has_variations' => 'boolean',
            'manage_stock' => 'boolean',
            'is_restricted' => 'boolean',
            'requires_end_use_declaration' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'specifications' => 'array',
            'views_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (! $product->slug) {
                $product->slug = $product->uniqueSlug($product->name);
            }
        });

        static::saved(fn () => TagCache::flush(['products']));
        static::deleted(fn () => TagCache::flush(['products']));
    }

    protected function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;

        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function productAttributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class)->orderBy('sort_order');
    }

    public function variations(): HasMany
    {
        return $this->hasMany(ProductVariation::class)->orderBy('sort_order');
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    public function scopeSearch(Builder $query, string $term): void
    {
        $query->whereFullText(
            ['name', 'short_description', 'description', 'sku', 'cas_number'],
            $term
        );
    }

    public function currentPrice(): string
    {
        return $this->sale_price ?? $this->price;
    }

    public function isOnSale(): bool
    {
        return $this->sale_price !== null && $this->sale_price < $this->price;
    }

    /**
     * @return array{min: string, max: string}
     */
    public function priceRange(): array
    {
        if (! $this->has_variations) {
            $price = $this->currentPrice();

            return ['min' => $price, 'max' => $price];
        }

        $prices = $this->variations->where('is_active', true)->map(fn (ProductVariation $v) => (float) $v->currentPrice());

        if ($prices->isEmpty()) {
            $price = $this->currentPrice();

            return ['min' => $price, 'max' => $price];
        }

        return [
            'min' => number_format($prices->min(), 2, '.', ''),
            'max' => number_format($prices->max(), 2, '.', ''),
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

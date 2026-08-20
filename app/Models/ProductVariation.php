<?php

namespace App\Models;

use App\Services\Cache\TagCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_id',
        'sku',
        'price',
        'sale_price',
        'stock_quantity',
        'stock_status',
        'manage_stock',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'manage_stock' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => TagCache::flush(['products']));
        static::deleted(fn () => TagCache::flush(['products']));
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function attributeValues(): BelongsToMany
    {
        return $this->belongsToMany(ProductAttributeValue::class, 'product_variation_attribute_value')
            ->join('product_attributes', 'product_attributes.id', '=', 'product_attribute_values.product_attribute_id')
            ->orderBy('product_attributes.sort_order')
            ->select('product_attribute_values.*');
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function currentPrice(): string
    {
        return $this->sale_price ?? $this->price;
    }

    public function isOnSale(): bool
    {
        return $this->sale_price !== null && $this->sale_price < $this->price;
    }

    public function inStock(): bool
    {
        if (! $this->manage_stock) {
            return $this->stock_status === 'in_stock';
        }

        return $this->stock_status === 'in_stock' && $this->stock_quantity > 0;
    }

    /**
     * Human-readable snapshot, e.g. "Size: 500ml, Color: Amber" — used on
     * order line items so the combination survives even if the variation
     * (or its attribute values) is later edited or deleted.
     */
    public function label(): string
    {
        return $this->attributeValues
            ->map(fn (ProductAttributeValue $value) => "{$value->attribute->name}: {$value->value}")
            ->implode(', ');
    }
}

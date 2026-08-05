<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'coupon_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function subtotal(): float
    {
        return (float) $this->items->sum(fn (CartItem $item) => $item->lineTotal());
    }

    public function itemCount(): int
    {
        return (int) $this->items->sum('quantity');
    }

    public function discount(): float
    {
        if (! $this->coupon || ! $this->coupon->isValid($this->subtotal())) {
            return 0.0;
        }

        return $this->coupon->discountFor($this->subtotal());
    }

    public function hasRestrictedItems(): bool
    {
        return $this->items->contains(fn (CartItem $item) => $item->product->is_restricted);
    }

    public function totalWeightGrams(): int
    {
        return (int) $this->items->sum(fn (CartItem $item) => ($item->product->weight_grams ?? 0) * $item->quantity);
    }
}

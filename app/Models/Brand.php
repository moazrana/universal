<?php

namespace App\Models;

use App\Services\Cache\TagCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'description',
    ];

    protected static function booted(): void
    {
        static::creating(function (Brand $brand) {
            if (! $brand->slug) {
                $brand->slug = $brand->uniqueSlug($brand->name);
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

        while (static::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

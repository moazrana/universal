<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Redirect extends Model
{
    protected $fillable = [
        'from_path',
        'to_path',
        'status_code',
    ];

    protected function casts(): array
    {
        return [
            'status_code' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Redirect $redirect) {
            $redirect->from_path = static::normalize($redirect->from_path);
        });
    }

    public static function normalize(string $path): string
    {
        return '/'.ltrim(rtrim(parse_url($path, PHP_URL_PATH) ?: $path, '/'), '/');
    }

    public static function target(string $path): ?self
    {
        return static::where('from_path', static::normalize($path))->first();
    }
}

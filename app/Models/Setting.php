<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return [
            // Every setting is encrypted at rest — this table holds payment
            // gateway keys alongside plain config, and there's no per-row
            // flag to split them, so encrypting everything is simplest and
            // satisfies spec §12.2's "keys encrypted in settings" for free.
            'value' => 'encrypted',
        ];
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::where('key', $key)->first()?->value ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}

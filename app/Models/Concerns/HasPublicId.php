<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Gives a model a random, non-sequential `public_id` (a ULID) and uses it in
 * URLs instead of the auto-increment id, so links like
 * /checkout/confirmation/{order} don't reveal or invite guessing of ids.
 *
 * Links already sent out with a numeric id (emails, bookmarks) still resolve;
 * the controllers' authorization checks apply either way.
 */
trait HasPublicId
{
    public static function bootHasPublicId(): void
    {
        static::creating(function (Model $model) {
            if (empty($model->public_id)) {
                $model->public_id = (string) Str::ulid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }

    public function resolveRouteBinding($value, $field = null)
    {
        if ($field === null && is_string($value) && ctype_digit($value)) {
            return $this->newQuery()->whereKey((int) $value)->first();
        }

        return parent::resolveRouteBinding($value, $field);
    }
}

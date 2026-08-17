<?php

namespace App\Services\Cache;

use Closure;
use Illuminate\Support\Facades\Cache;

/**
 * Tag-aware cache wrapper that degrades gracefully on stores that don't
 * support real tagging (database, file, array, ...).
 *
 * On Redis/Memcached (see CLAUDE.md: CACHE_STORE=redis in production) this
 * is a thin pass-through to Cache::tags(), so flush() only evicts the
 * tagged keys. On any other store — e.g. staging boxes running
 * CACHE_STORE=database — Cache::tags() throws
 * "This cache store does not support tagging.", so we fall back to a
 * versioned-key scheme instead: each tag has a version counter, every
 * remembered key is namespaced with the current version of its tags, and
 * flush() just bumps the counter. That orphans the old entries (they
 * expire naturally via their TTL) rather than deleting them outright, but
 * gives the same "everything tagged X is now stale" behaviour without
 * needing store-level tag support.
 */
class TagCache
{
    public static function remember(array $tags, string $key, int $ttl, Closure $callback): mixed
    {
        if (Cache::supportsTags()) {
            return Cache::tags($tags)->remember($key, $ttl, $callback);
        }

        return Cache::remember(static::versionedKey($tags, $key), $ttl, $callback);
    }

    public static function flush(array $tags): void
    {
        if (Cache::supportsTags()) {
            Cache::tags($tags)->flush();

            return;
        }

        foreach ($tags as $tag) {
            Cache::forever(static::versionKey($tag), static::tagVersion($tag) + 1);
        }
    }

    protected static function versionedKey(array $tags, string $key): string
    {
        $version = collect($tags)->map(fn (string $tag) => static::tagVersion($tag))->implode('.');

        return "tagcache.{$version}.{$key}";
    }

    protected static function tagVersion(string $tag): int
    {
        return (int) Cache::get(static::versionKey($tag), 1);
    }

    protected static function versionKey(string $tag): string
    {
        return "tagcache.version.{$tag}";
    }
}

<?php

namespace App\Support;

use Closure;
use DateTimeInterface;
use Illuminate\Support\Facades\Cache;

/**
 * Cache wrapper for API reads. Caching is skipped entirely when the
 * application runs in the local environment so data edits show up immediately,
 * and while an API sandbox is active so sandbox data never reaches shared keys.
 */
class ApiCache
{
    /**
     * @template TValue
     *
     * @param  Closure(): TValue  $callback
     * @param  DateTimeInterface|int|null  $ttl  null caches forever
     * @return TValue
     */
    public static function remember(string $key, Closure $callback, DateTimeInterface|int|null $ttl = null): mixed
    {
        if (! static::enabled()) {
            return $callback();
        }

        return $ttl === null
            ? Cache::rememberForever($key, $callback)
            : Cache::remember($key, $ttl, $callback);
    }

    public static function enabled(): bool
    {
        return ! app()->isLocal() && ! app(Sandbox::class)->active();
    }
}

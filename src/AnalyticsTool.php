<?php

namespace AnalyticsTool;

use Closure;

class AnalyticsTool
{
    /** @var Closure|null */
    protected static ?Closure $authCallback = null;

    public static function auth(Closure $callback): void
    {
        static::$authCallback = $callback;
    }

    public static function check(mixed $request): bool
    {
        if (static::$authCallback === null) {
            return app()->environment('local');
        }

        return (static::$authCallback)($request);
    }
}

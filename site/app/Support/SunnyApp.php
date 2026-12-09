<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Str;

final class SunnyApp
{
    public static function url(string $path = ''): string
    {
        return config('sunny.app_url') . '/' . ltrim($path, '/');
    }

    public static function resolve(string $url): string
    {
        if (Str::is(['/docs', '/docs/*', '/docs#*'], $url)) {
            return $url;
        }

        return str_starts_with($url, '/') ? self::url($url) : $url;
    }
}

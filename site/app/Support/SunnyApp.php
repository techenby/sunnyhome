<?php

declare(strict_types=1);

namespace App\Support;

final class SunnyApp
{
    public static function url(string $path = ''): string
    {
        return config('sunny.app_url') . '/' . ltrim($path, '/');
    }

    public static function resolve(string $url): string
    {
        if ($url === '/docs' || str_starts_with($url, '/docs/') || str_starts_with($url, '/docs#')) {
            return $url;
        }

        return str_starts_with($url, '/') ? self::url($url) : $url;
    }
}

<?php

namespace App\Support;

use DateTimeInterface;

class MediaUrl
{
    public static function storage(?string $path, DateTimeInterface|string|null $version = null): ?string
    {
        if (empty($path)) {
            return null;
        }

        $url = preg_match('~^https?://~i', $path)
            ? $path
            : asset('storage/' . ltrim($path, '/'));

        return self::versioned($url, $version);
    }

    public static function versioned(string $url, DateTimeInterface|string|null $version = null): string
    {
        if ($version === null || $version === '') {
            return $url;
        }

        if ($version instanceof DateTimeInterface) {
            $version = (string) $version->getTimestamp();
        } else {
            $version = trim((string) $version);
        }

        if ($version === '') {
            return $url;
        }

        if (preg_match('/(?:\\?|&)v=/i', $url)) {
            return $url;
        }

        return $url . (str_contains($url, '?') ? '&' : '?') . 'v=' . rawurlencode($version);
    }
}

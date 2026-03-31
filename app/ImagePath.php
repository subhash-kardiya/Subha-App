<?php

namespace App;

use Illuminate\Support\Str;

class ImagePath
{
    public static function resolve(?string $value, string $fallbackUrl): string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return $fallbackUrl;
        }

        if (str_starts_with($value, '//')) {
            return 'https:' . $value;
        }

        if (preg_match('/^www\./i', $value)) {
            return 'https://' . $value;
        }

        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        $normalized = ltrim($value, '/');

        if (str_starts_with($normalized, 'storage/')) {
            return asset($normalized);
        }

        return asset('storage/' . $normalized);
    }

    public static function placeholder(
        string $text,
        string $size = '400x400',
        string $background = 'E5E7EB',
        string $foreground = '374151'
    ): string {
        $label = trim(preg_replace('/\s+/', ' ', $text)) ?: 'Image';

        return sprintf(
            'https://placehold.co/%s/%s/%s?text=%s',
            $size,
            strtoupper($background),
            strtoupper($foreground),
            rawurlencode(Str::limit($label, 36, ''))
        );
    }

    public static function isRemote(?string $value): bool
    {
        $value = trim((string) $value);

        return $value !== '' && (
            filter_var($value, FILTER_VALIDATE_URL)
            || str_starts_with($value, '//')
            || preg_match('/^www\./i', $value)
        );
    }

    public static function storagePath(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '' || self::isRemote($value)) {
            return null;
        }

        $normalized = ltrim($value, '/');

        if (str_starts_with($normalized, 'storage/')) {
            return substr($normalized, strlen('storage/'));
        }

        return $normalized;
    }
}

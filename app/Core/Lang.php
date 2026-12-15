<?php

namespace App\Core;

class Lang
{
    public const SUPPORTED = ['en', 'fr'];
    public const DEFAULT = 'en';

    private static string $current = self::DEFAULT;

    /** @var array<string, array<string, string>> */
    private static array $strings = [];

    public static function set(string $lang): void
    {
        self::$current = in_array($lang, self::SUPPORTED, true) ? $lang : self::DEFAULT;
    }

    public static function current(): string
    {
        return self::$current;
    }

    public static function t(string $key, ?string $fallback = null): string
    {
        $strings = self::$strings[self::$current] ??= require __DIR__ . '/../Lang/' . self::$current . '.php';

        return $strings[$key] ?? $fallback ?? $key;
    }

    public static function url(string $path): string
    {
        if ($path === '/') {
            return '/' . self::$current;
        }

        return '/' . self::$current . $path;
    }

    public static function switchUrl(string $path, string $targetLang): string
    {
        return preg_replace('#^/(en|fr)(?=/|$)#', '/' . $targetLang, $path, 1);
    }

    public static function canonicalPath(string $path): string
    {
        if (self::languageFromPath($path) !== null) {
            return $path;
        }

        return $path === '/' ? '/en' : '/en' . $path;
    }

    public static function languageFromPath(string $path): ?string
    {
        if (preg_match('#^/(en|fr)(?:/|$)#', $path, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public static function formatDate(string $datetime): string
    {
        $locale = self::$current === 'fr' ? 'fr_FR' : 'en_GB';
        $formatter = new \IntlDateFormatter($locale, \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, null, null, 'd MMMM y');

        return $formatter->format(new \DateTimeImmutable($datetime));
    }
}

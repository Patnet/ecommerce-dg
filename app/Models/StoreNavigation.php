<?php

namespace App\Models;

use App\Core\Lang;

final class StoreNavigation
{
    public const GROUPS = [
        'menu' => 'Menu principal',
        'mega' => 'Sous-menu Boutique',
        'pages' => 'Footer · Pages',
        'support' => 'Footer · Service client',
        'legal' => 'Footer · Mentions légales',
        'categories' => 'Footer · Catégories',
    ];

    public static function links(string $group): array
    {
        $stored = Setting::get(self::key($group, Lang::current()));
        if ($stored !== null) {
            $links = json_decode($stored, true);
            if (is_array($links)) return $links;
        }

        $defaults = match ($group) {
            'menu' => [
                ['nav.home', '/'], ['nav.shop', '/boutique', true], ['nav.best_sellers', '/boutique'],
                ['nav.about', '/a-propos'], ['nav.contact_us', '/contact'],
            ],
            'pages' => [['nav.about', '/a-propos'], ['nav.faq', '/faq'], ['nav.contact_us', '/contact']],
            'support' => [
                ['footer.track_order', '/compte/commandes'], ['nav.my_account', '/compte'],
                ['nav.delivery', '/livraison'], ['nav.refund', '/retours'],
            ],
            'legal' => [['nav.privacy', '/confidentialite'], ['nav.terms', '/cgv']],
            default => [],
        };
        if (in_array($group, ['mega', 'categories'], true)) {
            return array_map(static fn (array $category): array => [
                'label' => Lang::t('category.' . $category['slug'], $category['name']),
                'url' => '/boutique?' . http_build_query(['categorie' => $category['slug']]),
                'mega' => false,
            ], Category::withProducts());
        }

        return array_map(static fn (array $entry): array => [
            'label' => $entry[0] === 'footer.track_order' ? EditorialContent::text($entry[0]) : Lang::t($entry[0]),
            'url' => $entry[1],
            'mega' => $entry[2] ?? false,
        ], $defaults);
    }

    public static function key(string $group, string $locale): string
    {
        return 'store_navigation_' . $group . '_' . $locale;
    }

    public static function validUrl(string $url): bool
    {
        if ($url === '' || strlen($url) > 500 || str_contains(rawurldecode($url), chr(92))
            || preg_match('/[\\x00-\\x20\\x7f]/', $url) || preg_match('/[\\x00-\\x1f\\x7f]/', rawurldecode($url))) {
            return false;
        }
        if (str_starts_with($url, '/')) {
            return !str_starts_with(rawurldecode($url), '//');
        }
        $parts = parse_url($url);
        return filter_var($url, FILTER_VALIDATE_URL) !== false && ($parts['scheme'] ?? '') === 'https'
            && !isset($parts['user']) && !isset($parts['pass']);
    }

    public static function href(string $url): string
    {
        if (!str_starts_with($url, '/')) return $url;
        $path = preg_replace('#^/(en|fr)(?=/|[?#]|$)#', '', $url) ?? $url;
        if ($path === '' || $path === '/') return Lang::url('/');
        if ($path[0] === '?' || $path[0] === '#') return Lang::url('/') . $path;
        if (preg_match('#^/[?#]#', $path)) return Lang::url('/') . substr($path, 1);
        return Lang::url($path);
    }
}

<?php

namespace App\Models;

final class SocialLinks
{
    public const NETWORKS = [
        'facebook' => ['Facebook', 'fa-facebook-f', ['facebook.com']],
        'instagram' => ['Instagram', 'fa-instagram', ['instagram.com']],
        'tiktok' => ['TikTok', 'fa-tiktok', ['tiktok.com']],
        'pinterest' => ['Pinterest', 'fa-pinterest-p', ['pinterest.com', 'pinterest.co.uk', 'pin.it']],
        'youtube' => ['YouTube', 'fa-youtube', ['youtube.com']],
    ];

    public static function valid(string $network, string $url): bool
    {
        if ($url === '') return true;
        if (!isset(self::NETWORKS[$network]) || !filter_var($url, FILTER_VALIDATE_URL)) return false;
        $parts = parse_url($url);
        if (($parts['scheme'] ?? null) !== 'https' || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
            return false;
        }
        $host = strtolower($parts['host'] ?? '');
        foreach (self::NETWORKS[$network][2] as $domain) {
            if ($host === $domain || str_ends_with($host, '.' . $domain)) return true;
        }
        return false;
    }

    public static function footer(): array
    {
        $links = [];
        foreach (self::NETWORKS as $network => [$name, $icon]) {
            $url = trim((string) Setting::get('social_' . $network, ''));
            if ($url !== '' && self::valid($network, $url)) {
                $links[] = [$name, $icon, $url];
            }
        }
        $whatsapp = preg_replace('/\D/', '', (string) Setting::get('contact_phone_tel', '+447466548996'));
        if ($whatsapp !== '') $links[] = ['WhatsApp', 'fa-whatsapp', 'https://wa.me/' . $whatsapp];
        return $links;
    }
}

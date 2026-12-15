<?php

namespace App\Core;

final class AdminTotp
{
    private const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    public static function required(): bool
    {
        return \App\Models\Setting::get('admin_totp_enabled', '1') !== '0';
    }

    public static function enrollmentQr(string $secret, string $email): string
    {
        $issuer = 'D&G Administration';
        $uri = 'otpauth://totp/' . rawurlencode($issuer) . ':' . rawurlencode($email) . '?'
            . http_build_query(['secret' => $secret, 'issuer' => $issuer], '', '&', PHP_QUERY_RFC3986);
        $renderer = new \BaconQrCode\Renderer\ImageRenderer(
            new \BaconQrCode\Renderer\RendererStyle\RendererStyle(224, 4),
            new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
        );
        $svg = (new \BaconQrCode\Writer($renderer))->writeString($uri);
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    public static function secret(): string
    {
        $bits = '';
        foreach (str_split(random_bytes(20)) as $byte) {
            $bits .= str_pad(decbin(ord($byte)), 8, '0', STR_PAD_LEFT);
        }
        $secret = '';
        foreach (str_split($bits, 5) as $group) {
            $secret .= self::ALPHABET[bindec($group)];
        }
        return $secret;
    }

    public static function matchingStep(string $secret, string $code, int $timestamp): ?int
    {
        if (!preg_match('/\A[A-Z2-7]{32}\z/', $secret) || !preg_match('/\A\d{6}\z/', $code)) {
            return null;
        }
        $bits = '';
        foreach (str_split($secret) as $symbol) {
            $bits .= str_pad(decbin(strpos(self::ALPHABET, $symbol)), 5, '0', STR_PAD_LEFT);
        }
        $key = '';
        foreach (str_split($bits, 8) as $byte) {
            $key .= chr(bindec($byte));
        }
        $current = intdiv($timestamp, 30);
        foreach ([$current, $current - 1, $current + 1] as $step) {
            $digest = hash_hmac('sha1', pack('J', $step), $key, true);
            $offset = ord($digest[19]) & 15;
            $value = unpack('N', substr($digest, $offset, 4))[1] & 0x7fffffff;
            if (hash_equals(sprintf('%06d', $value % 1000000), $code)) {
                return $step;
            }
        }
        return null;
    }
}

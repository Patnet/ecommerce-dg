<?php

namespace App\Models;

use App\Core\Database;

final class CountryActivity
{
    private static ?\GeoIp2\Database\Reader $geoReader = null;

    public static function record(string $event): void
    {
        if (!empty($_SESSION['admin_id'])) {
            return;
        }

        $country = self::detect($_SERVER);
        Database::connection()->prepare(
            'INSERT INTO storefront_country_activity (activity_day, country, event_type, event_count)
             VALUES (CURRENT_DATE, ?, ?, 1)
             ON DUPLICATE KEY UPDATE event_count = event_count + 1'
        )->execute([$country, $event]);
    }

    /**
     * Resolves a visitor's country from a trusted ingress header when one is
     * configured (never a spoofable browser header), falling back to a local
     * GeoLite2 IP lookup so country data works even without a GeoIP-aware
     * reverse proxy in front of the app.
     *
     * @param array<string, mixed> $server
     */
    public static function detect(array $server): string
    {
        $header = self::code($server['DG_VISITOR_COUNTRY'] ?? null);
        if ($header !== 'ZZ') {
            return $header;
        }

        $ip = $server['REMOTE_ADDR'] ?? null;
        if (!is_string($ip) || $ip === '') {
            return 'ZZ';
        }

        try {
            self::$geoReader ??= new \GeoIp2\Database\Reader(__DIR__ . '/../../storage/geoip/GeoLite2-Country.mmdb');

            return self::code(self::$geoReader->country($ip)->country->isoCode);
        } catch (\Throwable) {
            return 'ZZ';
        }
    }

    public static function code(?string $value): string
    {
        $country = strtoupper(trim($value ?? ''));
        if ($country === 'UK') {
            return 'GB';
        }
        return $country !== 'XX' && preg_match('/\A[A-Z]{2}\z/', $country) ? $country : 'ZZ';
    }

    public static function flagEmoji(string $code): string
    {
        if (!preg_match('/\A[A-Z]{2}\z/', $code)) {
            return '🏳️';
        }

        return mb_chr(0x1F1E6 + (ord($code[0]) - 65)) . mb_chr(0x1F1E6 + (ord($code[1]) - 65));
    }

    public static function breakdown(string $period, string $orderFilter, array $params): array
    {
        $db = Database::connection();
        $orderCountries = $db->prepare("SELECT JSON_UNQUOTE(JSON_EXTRACT(o.shipping_address, '$.country')) AS country,
            COUNT(*) AS order_count FROM orders o WHERE $orderFilter GROUP BY country");
        $orderCountries->execute($params);
        $rows = [];
        foreach ($orderCountries->fetchAll() as $row) {
            $code = self::code($row['country']);
            $rows[$code]['orders'] = ($rows[$code]['orders'] ?? 0) + (int) $row['order_count'];
        }

        $filter = $period === 'all' ? '' : ' WHERE activity_day >= CURRENT_DATE - INTERVAL ? DAY';
        $activity = $db->prepare("SELECT country, event_type, SUM(event_count) AS total
            FROM storefront_country_activity $filter GROUP BY country, event_type");
        $activity->execute($params);
        foreach ($activity->fetchAll() as $row) {
            $rows[$row['country']][$row['event_type']] = (int) $row['total'];
        }

        uasort($rows, static fn (array $a, array $b): int => [
            $b['orders'] ?? 0, $b['visit'] ?? 0,
        ] <=> [
            $a['orders'] ?? 0, $a['visit'] ?? 0,
        ]);
        return $rows;
    }
}

<?php

namespace App\Models;

use App\Core\Database;

final class CountryActivity
{
    public static function record(string $event): void
    {
        if (!empty($_SESSION['admin_id'])) {
            return;
        }

        // This is a server parameter supplied by trusted ingress, never an HTTP header from the browser.
        $country = self::code($_SERVER['DG_VISITOR_COUNTRY'] ?? null);
        Database::connection()->prepare(
            'INSERT INTO storefront_country_activity (activity_day, country, event_type, event_count)
             VALUES (CURRENT_DATE, ?, ?, 1)
             ON DUPLICATE KEY UPDATE event_count = event_count + 1'
        )->execute([$country, $event]);
    }

    public static function code(?string $value): string
    {
        $country = strtoupper(trim($value ?? ''));
        if ($country === 'UK') {
            return 'GB';
        }
        return $country !== 'XX' && preg_match('/\A[A-Z]{2}\z/', $country) ? $country : 'ZZ';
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

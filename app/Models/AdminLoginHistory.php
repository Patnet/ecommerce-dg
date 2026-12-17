<?php

namespace App\Models;

use App\Core\Database;

final class AdminLoginHistory
{
    public static function record(int $adminId, array $server): void
    {
        $agent = substr((string) ($server['HTTP_USER_AGENT'] ?? ''), 0, 512);
        $device = match (true) {
            preg_match('/iPad|Android(?!.*Mobile)/i', $agent) === 1 => 'Tablette',
            preg_match('/iPhone|Android|Mobile/i', $agent) === 1 => 'Téléphone',
            str_contains($agent, 'Windows') => 'Ordinateur Windows',
            str_contains($agent, 'Macintosh') => 'Mac',
            str_contains($agent, 'CrOS') => 'Chromebook',
            str_contains($agent, 'Linux') => 'Ordinateur Linux',
            default => 'Inconnu',
        };
        $browser = match (true) {
            preg_match('~(?:Edg|EdgiOS|EdgA|Edge)/~', $agent) === 1 => 'Edge',
            preg_match('~(?:OPR|OPiOS|Opera)/~', $agent) === 1 => 'Opera',
            str_contains($agent, 'SamsungBrowser/') => 'Samsung Internet',
            preg_match('~(?:Firefox|FxiOS)/~', $agent) === 1 => 'Firefox',
            preg_match('~(?:Chrome|CriOS|Chromium)/~', $agent) === 1 => 'Chrome',
            str_contains($agent, 'Safari/') => 'Safari',
            default => 'Inconnu',
        };
        $ip = filter_var($server['REMOTE_ADDR'] ?? null, FILTER_VALIDATE_IP) ?: null;
        $country = CountryActivity::detect($server);
        Database::connection()->prepare(
            'INSERT INTO admin_login_history (admin_user_id, ip_address, device, browser, country, logged_in_at)
             VALUES (?, ?, ?, ?, ?, UTC_TIMESTAMP())'
        )->execute([$adminId, $ip, $device, $browser, $country === 'ZZ' ? null : $country]);
    }

    public static function forAdmin(int $id): array
    {
        $query = Database::connection()->prepare(
            'SELECT device, browser, country, logged_in_at FROM admin_login_history
             WHERE admin_user_id = ? ORDER BY id DESC LIMIT 5'
        );
        $query->execute([$id]);
        return $query->fetchAll();
    }

    public static function recent(int $limit = 10, int $offset = 0): array
    {
        $query = Database::connection()->prepare(
            'SELECT u.name, h.ip_address, h.device, h.browser, h.country, h.logged_in_at
             FROM admin_login_history h JOIN admin_users u ON u.id = h.admin_user_id
             ORDER BY h.id DESC LIMIT ? OFFSET ?'
        );
        $query->bindValue(1, $limit, \PDO::PARAM_INT);
        $query->bindValue(2, $offset, \PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll();
    }

    public static function count(): int
    {
        return (int) Database::connection()->query('SELECT COUNT(*) FROM admin_login_history')->fetchColumn();
    }
}

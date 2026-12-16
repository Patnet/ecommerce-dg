<?php

namespace App\Services;

use App\Core\Database;
use App\Core\Lang;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\Setting;

final class StorefrontMaintenance
{
    public static function response(Request $request): ?Response
    {
        $path = $request->path();
        if ($path === '/admin' || str_starts_with($path, '/admin/') ||
            in_array($path, ['/webhooks/stripe', '/robots.txt', '/_ebay-oauth/callback'], true)) {
            return null;
        }
        $maintenance = self::status();
        if ($maintenance['state'] !== 'maintenance') {
            return null;
        }

        // A checkout already in progress can still confirm a verified Stripe session.
        if ($request->method() === 'GET'
            && preg_match('~\A/(?:fr/|en/)?commande/confirmation\z~', $path)
            && is_string($request->query('session_id'))
            && StripeService::acceptsCheckoutId($request->query('session_id'))) {
            return null;
        }

        $lang = Lang::languageFromPath($path) ?? Lang::DEFAULT;
        $message = (string) Setting::get('storefront_maintenance_message_' . $lang, '');
        $reopensAt = $maintenance['end'];
        $retryAfter = $reopensAt === null ? 900 : max(1, min(900, $reopensAt->getTimestamp() - time()));
        return Response::html(View::render('pages/maintenance', compact('lang', 'message', 'reopensAt')), 503)
            ->withHeader('Retry-After', (string) $retryAfter)
            ->withHeader('Cache-Control', 'no-store');
    }

    /** @return array{state:string,start:?\DateTimeImmutable,end:?\DateTimeImmutable} */
    public static function status(): array
    {
        $schedule = Database::connection()->query("SELECT setting_key, setting_value FROM settings
            WHERE setting_key IN ('storefront_maintenance', 'storefront_maintenance_start', 'storefront_maintenance_end')")
            ->fetchAll(\PDO::FETCH_KEY_PAIR);
        $mode = $schedule['storefront_maintenance'] ?? '0';
        if ($mode === '1') {
            return ['state' => 'maintenance', 'start' => null, 'end' => null];
        }

        $start = $schedule['storefront_maintenance_start'] ?? '';
        $end = $schedule['storefront_maintenance_end'] ?? '';
        $now = gmdate('Y-m-d H:i:s');
        if ($mode !== '2' || $start === '' || $start >= $end || $now >= $end) {
            return ['state' => 'open', 'start' => null, 'end' => null];
        }

        $utc = new \DateTimeZone('UTC');
        return [
            'state' => $now < $start ? 'scheduled' : 'maintenance',
            'start' => new \DateTimeImmutable($start, $utc),
            'end' => new \DateTimeImmutable($end, $utc),
        ];
    }

    public static function utcFromLondon(string $value): string
    {
        if ($value === '') return '';
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value, new \DateTimeZone('Europe/London'));
        if ($date === false || $date->format('Y-m-d\TH:i') !== $value) {
            throw new \InvalidArgumentException('Vérifiez les dates et heures de maintenance à l’heure de Londres.');
        }
        return $date->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d H:i:s');
    }

    public static function londonInput(string $value): string
    {
        if ($value === '') return '';
        return (new \DateTimeImmutable($value, new \DateTimeZone('UTC')))
            ->setTimezone(new \DateTimeZone('Europe/London'))->format('Y-m-d\TH:i');
    }
}

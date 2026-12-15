<?php

namespace App\Services;

use App\Core\Database;
use App\Core\Lang;

final class CartReminder
{
    private const ELIGIBLE = "c.user_id IS NOT NULL AND c.reminder_attempted_at IS NULL
        AND c.reminder_requested_at BETWEEN DATE_SUB(NOW(), INTERVAL 7 DAY) AND DATE_SUB(NOW(), INTERVAL 24 HOUR)
        AND c.reminder_language IN ('en', 'fr')
        AND EXISTS (SELECT 1 FROM cart_items i WHERE i.cart_id = c.id)
        AND NOT EXISTS (SELECT 1 FROM orders o WHERE o.cart_id = c.id
            AND o.status = 'pending' AND o.created_at >= DATE_SUB(NOW(), INTERVAL 2 HOUR))";

    public static function candidates(): array
    {
        return Database::connection()->query(
            'SELECT c.id, c.reminder_language FROM carts c WHERE ' . self::ELIGIBLE . ' ORDER BY c.reminder_requested_at, c.id LIMIT 50'
        )->fetchAll();
    }

    public static function send(int $cartId): ?bool
    {
        $db = Database::connection();
        $claim = $db->prepare('UPDATE carts c SET reminder_attempted_at = NOW() WHERE c.id = ? AND ' . self::ELIGIBLE);
        $claim->execute([$cartId]);
        if ($claim->rowCount() !== 1) {
            return null;
        }
        $customer = $db->prepare('SELECT u.email, c.reminder_language FROM carts c JOIN users u ON u.id = c.user_id
            WHERE c.id = ? AND c.reminder_requested_at IS NOT NULL
            AND EXISTS (SELECT 1 FROM cart_items i WHERE i.cart_id = c.id)');
        $customer->execute([$cartId]);
        $recipient = $customer->fetch();
        if (!$recipient) {
            return null;
        }
        $previousLanguage = Lang::current();
        Lang::set($recipient['reminder_language']);
        try {
            return MailService::make()->sendCartReminder($recipient['email']);
        } finally {
            Lang::set($previousLanguage);
        }
    }
}

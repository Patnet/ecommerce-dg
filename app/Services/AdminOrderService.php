<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Order;
use InvalidArgumentException;
use Stripe\StripeClient;

final class AdminOrderService
{
    public static function ship(int $id, string $carrier, string $tracking): bool
    {
        $carrier = trim($carrier);
        $tracking = trim($tracking);
        if ($carrier === '' || $tracking === '' || mb_strlen($carrier) > 100 || mb_strlen($tracking) > 120) {
            throw new InvalidArgumentException('Indiquez le transporteur et le numéro de suivi.');
        }
        $query = Database::connection()->prepare("UPDATE orders SET shipping_carrier=?,tracking_number=?,
            shipped_at=COALESCE(shipped_at,UTC_TIMESTAMP()) WHERE id=? AND status='paid' AND stripe_refund_id IS NULL AND delivered_at IS NULL");
        $query->execute([$carrier, $tracking, $id]);
        return $query->rowCount() > 0;
    }

    public static function deliver(int $id): bool
    {
        $statement = Database::connection()->prepare("UPDATE orders SET delivered_at=UTC_TIMESTAMP()
            WHERE id=? AND status='paid' AND stripe_refund_id IS NULL
            AND shipped_at IS NOT NULL AND delivered_at IS NULL");
        $statement->execute([$id]);
        return $statement->rowCount() === 1;
    }

    public static function refundTest(int $id): void
    {
        if (config('app.env') !== 'local' || !StripeService::testCheckoutAvailable()) {
            throw new InvalidArgumentException('Le remboursement de test est indisponible.');
        }
        $db = Database::connection();
        $order = Order::find($id);
        if ($order === null || $order['status'] !== 'paid' || !str_starts_with((string) $order['stripe_session_id'], 'cs_test_')) {
            throw new InvalidArgumentException('Cette commande ne peut pas être remboursée en mode test.');
        }

        $stripe = new StripeClient(config('stripe.secret_key'));
        $session = $stripe->checkout->sessions->retrieve($order['stripe_session_id']);
        if ($session->livemode !== false || $session->payment_status !== 'paid'
            || $session->client_reference_id !== (string) $id || $session->currency !== 'gbp'
            || (int) $session->amount_total !== (int) $order['total_cents'] || !is_string($session->payment_intent)) {
            throw new InvalidArgumentException('Le paiement Stripe ne correspond pas à la commande.');
        }
        // Persist a stable Stripe ID on the first successful API response. Future
        // clicks refresh that refund and never create a second one.
        $refund = $order['stripe_refund_id'] !== null
            ? $stripe->refunds->retrieve($order['stripe_refund_id'])
            : $stripe->refunds->create([
                'payment_intent' => $session->payment_intent,
                'amount' => (int) $order['total_cents'],
            ], ['idempotency_key' => 'dg-full-refund-' . $session->id]);

        $db->beginTransaction();
        try {
            $locked = Order::lockForUpdate($db, $id);
            if ($locked !== null && $locked['status'] === 'paid') {
                $db->prepare('UPDATE orders SET stripe_refund_id=?,stripe_refund_status=? WHERE id=?')
                    ->execute([$refund->id, $refund->status, $id]);
                if ($refund->status === 'succeeded') {
                    Order::updateStatus($db, $id, 'refunded');
                }
            }
            $db->commit();
        } catch (\Throwable $error) {
            $db->rollBack();
            throw $error;
        }
    }
}

<?php

namespace App\Models;

use App\Core\Database;

class StorefrontCampaign
{
    public static function active(): ?array
    {
        $row = Database::connection()->query(
            'SELECT * FROM storefront_campaigns
             WHERE enabled = 1 AND starts_at <= UTC_TIMESTAMP()
                 AND (ends_at IS NULL OR ends_at > UTC_TIMESTAMP())
             ORDER BY starts_at DESC, id DESC LIMIT 1'
        )->fetch();

        return $row === false ? null : $row;
    }

    public static function products(int $id): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT p.* FROM products p
             JOIN storefront_campaign_products cp ON cp.product_id = p.id
             WHERE cp.campaign_id = :id
             ORDER BY cp.sort_order, p.id
             LIMIT 6'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }
}

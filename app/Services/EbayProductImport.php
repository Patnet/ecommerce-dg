<?php

namespace App\Services;

use App\Core\Database;
use InvalidArgumentException;
use PDOException;

final class EbayProductImport
{
    public static function linked(string $itemId): ?int
    {
        $query = Database::connection()->prepare('SELECT id FROM products WHERE ebay_item_id=?');
        $query->execute([$itemId]);
        $id = $query->fetchColumn();
        return $id === false ? null : (int) $id;
    }

    public static function create(array $listing, int $categoryId, bool $reviewedMatches): int
    {
        $db = Database::connection();
        if (!\App\Models\Category::find($categoryId)) {
            throw new InvalidArgumentException('Choisissez une catégorie du catalogue.');
        }
        $title = mb_substr($listing['title'], 0, 190);
        $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($title)), '-');
        if ($slug === '') $slug = 'ebay-' . $listing['id'];
        $matches = CatalogImportPreview::candidates($listing['title'], CatalogImportPreview::catalog($db));
        foreach ($matches as $match) {
            if ($match['exact_title']) {
                throw new InvalidArgumentException('Une fiche porte déjà ce titre. Vérifiez la correspondance avant de créer un produit.');
            }
        }
        if ($matches !== [] && !$reviewedMatches) {
            throw new InvalidArgumentException('Vérifiez les correspondances suggérées avant de créer la fiche.');
        }

        $options = $listing['variants'] ?: [['label' => 'Standard', 'price' => $listing['price'], 'stock' => $listing['stock']]];
        foreach ($options as &$option) {
            if (!preg_match('/\A([0-9]{1,7})(?:\.([0-9]{1,2}))? GBP\z/', $option['price'], $parts)) {
                throw new InvalidArgumentException('Un prix de l’annonce manque ou n’est pas exprimé en GBP.');
            }
            $option['cents'] = (int) $parts[1] * 100 + (int) str_pad($parts[2] ?? '', 2, '0');
            if ($option['cents'] <= 0) throw new InvalidArgumentException('Le prix doit être supérieur à zéro.');
        }
        unset($option);
        $base = min(array_column($options, 'cents'));

        $db->beginTransaction();
        try {
            $db->prepare('INSERT INTO products (name,slug,category_id,description,price_cents,ebay_item_id) VALUES (?,?,?,?,?,?)')
                ->execute([$title, $slug, $categoryId, mb_substr($listing['description'], 0, 12000), $base, $listing['id']]);
            $id = (int) $db->lastInsertId();
            $variant = $db->prepare("INSERT INTO product_variants (product_id,name,value,stock_qty,price_delta_cents) VALUES (?,'Option',?,?,?)");
            foreach ($options as $option) {
                $variant->execute([$id, mb_substr($option['label'] ?: ($option['sku'] ?? '') ?: 'Standard', 0, 100), $option['stock'], $option['cents'] - $base]);
            }
            $picture = $db->prepare('INSERT INTO product_images (product_id,url,sort_order) VALUES (?,?,?)');
            foreach (array_slice($listing['photos'], 0, 12) as $index => $url) {
                if (strlen($url) <= 255) $picture->execute([$id, $url, $index]);
            }
            $db->commit();
            return $id;
        } catch (\Throwable $error) {
            $db->rollBack();
            if ($error instanceof PDOException && $error->getCode() === '23000') {
                throw new InvalidArgumentException('Cette annonce ou cette adresse produit existe déjà.', 0, $error);
            }
            throw $error;
        }
    }
}

<?php

namespace App\Services;

use InvalidArgumentException;
use PDO;

final class SupplierStockSync
{
    /** @param resource $file */
    public static function preview(PDO $db, $file): array
    {
        $header = fgetcsv($file, 0, ',', '"', '');
        if ($header === false || count($header) !== 2
            || [trim(preg_replace('/^\xEF\xBB\xBF/', '', $header[0] ?? '')), trim($header[1] ?? '')] !== ['variant_id', 'stock']) {
            throw new InvalidArgumentException('Le fichier doit commencer par variant_id,stock.');
        }

        $find = $db->prepare('SELECT p.name AS product, v.name AS variant, v.value, v.stock_qty
            FROM product_variants v JOIN products p ON p.id = v.product_id WHERE v.id = ?');
        $rows = [];
        $line = 1;
        while (($row = fgetcsv($file, 0, ',', '"', '')) !== false) {
            $line++;
            if ($row === [null]) {
                continue;
            }

            $id = trim($row[0] ?? '');
            $stock = trim($row[1] ?? '');
            if (count($row) !== 2 || !preg_match('/\A[1-9]\d{0,9}\z/', $id)
                || !preg_match('/\A\d{1,5}\z/', $stock) || isset($rows[$id])) {
                throw new InvalidArgumentException("Ligne $line : référence de variante ou stock invalide, ou variante en double.");
            }
            if (count($rows) >= 200) {
                throw new InvalidArgumentException('Le fichier est limité à 200 variantes.');
            }
            $find->execute([$id]);
            $variant = $find->fetch();
            if ($variant === false) {
                throw new InvalidArgumentException("Ligne $line : variante $id introuvable.");
            }
            $rows[(int) $id] = $variant + ['new_stock' => (int) $stock];
        }
        if ($rows === []) {
            throw new InvalidArgumentException('Le fichier ne contient aucune variante.');
        }
        ksort($rows, SORT_NUMERIC);
        return $rows;
    }

    public static function apply(PDO $db, array $rows): int
    {
        $db->beginTransaction();
        try {
            $lock = $db->prepare('SELECT stock_qty FROM product_variants WHERE id = ? FOR UPDATE');
            $update = $db->prepare('UPDATE product_variants SET stock_qty = ? WHERE id = ?');
            $changed = 0;
            foreach ($rows as $id => $row) {
                $lock->execute([$id]);
                $stock = $lock->fetchColumn();
                if ($stock === false || (int) $stock !== (int) $row['stock_qty']) {
                    throw new InvalidArgumentException('Le stock a changé depuis la prévisualisation. Importez de nouveau le fichier avant de valider.');
                }
                if ((int) $stock !== $row['new_stock']) {
                    $update->execute([$row['new_stock'], $id]);
                    $changed++;
                }
            }
            $db->commit();
            return $changed;
        } catch (\Throwable $error) {
            $db->rollBack();
            throw $error;
        }
    }
}

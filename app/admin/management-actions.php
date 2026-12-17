<?php

use App\Core\Request;
use App\Services\ProductDescription;

function saveAdminChange(PDO $db, string $section, Request $request, array $settings, array $upload = []): int
{
    $text = static function (string $key, int $max = 190) use ($request): string {
        $value = $request->input($key, '');
        if (!is_string($value) || mb_strlen($value) > $max) {
            throw new InvalidArgumentException('Vérifiez la longueur des champs.');
        }
        return trim($value);
    };
    $amount = static function (string $value): int {
        if (!preg_match('/\A\d{1,7}(?:[.,]\d{1,2})?\z/', $value)) {
            throw new InvalidArgumentException('Saisissez un montant valide en livres.');
        }
        [$pounds, $pence] = array_pad(explode('.', str_replace(',', '.', $value)), 2, '');
        return (int) $pounds * 100 + (int) str_pad($pence, 2, '0');
    };
    $id = (int) $text('id', 10);

    $uploadedFile = null;
    $db->beginTransaction();
    try {
        if ($section === 'reglages') {
            $start = \App\Services\StorefrontMaintenance::utcFromLondon($text('storefront_maintenance_start'));
            $end = \App\Services\StorefrontMaintenance::utcFromLondon($text('storefront_maintenance_end'));
            if ($text('storefront_maintenance') === '2' && ($start === '' || $end === '' || $end <= $start)) {
                throw new InvalidArgumentException('Indiquez un début et une fin de maintenance postérieure au début.');
            }
            $update = $db->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
            foreach ($settings as $key => [$label]) {
                $social = str_starts_with($key, 'social_');
                $value = $text($key, $social ? 500 : 190);
                $valid = $social
                    ? \App\Models\SocialLinks::valid(substr($key, 7), $value)
                    : match ($key) {
                    'contact_email' => filter_var($value, FILTER_VALIDATE_EMAIL),
                    'contact_phone_tel' => preg_match('/\A\+[1-9]\d{7,14}\z/', $value),
                    'contact_phone_display' => preg_match('/\A[0-9 ()+.-]{7,30}\z/', $value),
                    'home_banner_image', 'contact_editorial_image' => preg_match('~\A/assets/images/(?:[A-Za-z0-9_-]+/)*[A-Za-z0-9_.-]+\.(?:avif|webp|jpe?g|png)\z~i', $value)
                        && is_file(__DIR__ . '/../../public' . $value),
                    'storefront_maintenance_message_fr', 'storefront_maintenance_message_en' => true,
                    'storefront_maintenance_start', 'storefront_maintenance_end' => true,
                    'storefront_maintenance' => in_array($value, ['0', '1', '2'], true),
                    'admin_totp_enabled' => in_array($value, ['0', '1'], true),
                    'return_policy_days' => filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 14, 'max_range' => 365]]),
                    'shipping_flat_rate_cents' => filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 100000]]),
                    'analytics_ga_id' => $value === '' || preg_match('/\AG-[A-Z0-9]{6,12}\z/', $value),
                    'analytics_meta_pixel_id' => $value === '' || preg_match('/\A[0-9]{10,20}\z/', $value),
                };
                if (!$valid) {
                    throw new InvalidArgumentException('Valeur invalide pour « ' . $label . ' ».');
                }
                $update->execute([$key, match ($key) {
                    'storefront_maintenance_start' => $start,
                    'storefront_maintenance_end' => $end,
                    default => $value,
                }]);
            }
        } elseif ($section === 'arrivages') {
            $correction = $text('stock_action') === 'set';
            $quantity = filter_var($text('quantity', 6), FILTER_VALIDATE_INT, [
                'options' => ['min_range' => $correction ? 0 : 1, 'max_range' => 99999],
            ]);
            if ($quantity === false) {
                throw new InvalidArgumentException('Indiquez une quantité valide. Le zéro est réservé à la correction de stock.');
            }
            $query = $db->prepare('SELECT id FROM product_variants WHERE id=? FOR UPDATE');
            $query->execute([$id]);
            if (!$query->fetchColumn()) throw new InvalidArgumentException('Variante introuvable.');
            $update = $db->prepare($correction
                ? 'UPDATE product_variants SET stock_qty = ? WHERE id = ?'
                : 'UPDATE product_variants SET stock_qty = stock_qty + ? WHERE id = ?');
            $update->execute([$quantity, $id]);
        } elseif ($section === 'produits') {
            $name = $text('name');
            $brand = $text('brand', 70);
            $gtin = str_replace([' ', '-'], '', $text('gtin', 40));
            $gtinVariantId = (int) $text('gtin_variant_id', 10) ?: null;
            if ($gtin !== '' && !validDgGtin($gtin)) {
                throw new InvalidArgumentException('Le GTIN doit contenir 8, 12, 13 ou 14 chiffres avec une clé de contrôle valide.');
            }

            $slug = $text('slug');
            $description = ProductDescription::forStorage($text('description', 12000));
            $descriptionFr = ProductDescription::forStorage($text('description_fr', 12000));
            $price = $amount($text('price', 12));
            $costInput = $text('purchase_cost', 10);
            $purchaseCost = $costInput === '' ? null : $amount($costInput);
            $marginInput = $text('target_margin', 10);
            if ($marginInput !== '' && !preg_match('/\A\d{1,2}(?:[.,]\d{1,2})?\z/', $marginInput)) {
                throw new InvalidArgumentException('Saisissez une marge brute comprise entre 0 et 99,99 %.');
            }
            $targetMargin = $marginInput === '' ? null : $amount($marginInput);
            $category = (int) $text('category_id', 10) ?: null;
            if ($name === '' || $slug === '' || $price === 0) {
                throw new InvalidArgumentException('Indiquez un nom, un identifiant URL valide et un prix supérieur à zéro.');
            }
            if ($category !== null) {
                $query = $db->prepare('SELECT id FROM categories WHERE id = ?');
                $query->execute([$category]);
                if (!$query->fetchColumn()) {
                    throw new InvalidArgumentException('Catégorie introuvable.');
                }
            }
            if ($id === 0) {
                if (!preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $slug)) {
                    throw new InvalidArgumentException('Utilisez des lettres minuscules, des chiffres et des tirets dans l’identifiant URL.');
                }
                $stock = filter_var($text('stock', 6), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 99999]]);
                if ($stock === false) {
                    throw new InvalidArgumentException('Indiquez le stock initial.');
                }
                $db->prepare('INSERT INTO products (name, slug, description, price_cents, category_id) VALUES (?, ?, ?, ?, ?)')
                    ->execute([$name, $slug, $description, $price, $category]);
                $id = (int) $db->lastInsertId();
                $db->prepare('INSERT INTO product_variants (product_id, name, value, stock_qty) VALUES (?, ?, ?, ?)')
                    ->execute([$id, $text('variant_name', 100) ?: 'Option', $text('variant_value', 100) ?: 'Standard', $stock]);
            } else {
                $query = $db->prepare('SELECT slug, sale_price_cents FROM products WHERE id = ? FOR UPDATE');
                $query->execute([$id]);
                $product = $query->fetch();
                if ($product === false || ($product['sale_price_cents'] !== null && $price <= (int) $product['sale_price_cents'])) {
                    throw new InvalidArgumentException('Le produit est introuvable ou son prix est inférieur ou égal à la remise en cours.');
                }
                if ($slug !== $product['slug'] && !preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $slug)) {
                    throw new InvalidArgumentException('Le nouvel identifiant URL contient des caractères invalides.');
                }
                $db->prepare('UPDATE products SET name=?, slug=?, description=?, price_cents=?, category_id=? WHERE id=?')
                    ->execute([$name, $slug, $description, $price, $category, $id]);
            }
            if ($gtin !== '') {
                $variantsForGtin = \App\Models\ProductVariant::forProduct($id);
                if (count($variantsForGtin) === 1 && $gtinVariantId === null) {
                    $gtinVariantId = (int) $variantsForGtin[0]['id'];
                }
                $variantIds = array_map('intval', array_column($variantsForGtin, 'id'));
                if (($variantIds !== [] && !in_array($gtinVariantId, $variantIds, true))
                    || ($variantIds === [] && $gtinVariantId !== null)) {
                    throw new InvalidArgumentException('Sélectionnez la variante exacte indiquée sur l’emballage de ce GTIN.');
                }
            }
            $db->prepare('UPDATE products SET brand=?,gtin=?,gtin_variant_id=?,name_fr=?,description_fr=? WHERE id=?')
                ->execute([$brand !== '' ? $brand : null, $gtin !== '' ? $gtin : null, $gtin !== '' ? $gtinVariantId : null, $text('name_fr') ?: null, $descriptionFr !== '' ? $descriptionFr : null, $id]);
            $db->prepare('UPDATE products SET purchase_cost_cents=?,target_margin_bps=? WHERE id=?')
                ->execute([$purchaseCost, $targetMargin, $id]);

            if ((int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $uploadedFile = storeDgProductPhoto($upload);
                $db->prepare('INSERT INTO product_images (product_id,url,sort_order)
                    SELECT ?,?,COALESCE(MAX(sort_order)+1,0) FROM product_images WHERE product_id=?')
                    ->execute([$id, '/assets/images/products/uploads/' . basename($uploadedFile), $id]);
            }
            if ($text('variant_value', 100) !== '' && !isset($stock)) {
                $quantity = filter_var($text('stock', 6), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 99999]]);
                if ($quantity === false) throw new InvalidArgumentException('Indiquez le stock initial de la variante.');
                $group = $text('variant_name', 100) ?: 'Option';
                $option = $text('variant_value', 100);
                $check = $db->prepare('SELECT id FROM product_variants WHERE product_id=? AND name=? AND value=?');
                $check->execute([$id, $group, $option]);
                if ($check->fetchColumn()) throw new InvalidArgumentException('Cette variante existe déjà.');
                $db->prepare('INSERT INTO product_variants (product_id,name,value,stock_qty) VALUES (?,?,?,?)')
                    ->execute([$id, $group, $option, $quantity]);
            }
        } elseif ($text('action') === 'campaign') {
            $titleFr = $text('title_fr');
            $titleEn = $text('title_en');
            $zone = new DateTimeZone('Europe/London');
            $utc = new DateTimeZone('UTC');
            $toUtc = static function (string $value) use ($zone, $utc): string {
                $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value, $zone);
                if ($date === false || $date->format('Y-m-d\TH:i') !== $value) {
                    throw new InvalidArgumentException('Vérifiez les dates de la campagne.');
                }
                return $date->setTimezone($utc)->format('Y-m-d H:i:s');
            };
            $start = $toUtc($text('starts_at'));
            $end = $text('ends_at');
            $end = $end === '' ? null : $toUtc($end);
            if ($titleFr === '' || $titleEn === '' || ($end !== null && $end <= $start)) {
                throw new InvalidArgumentException('Renseignez les deux titres et une fin postérieure au début.');
            }
            $image = $text('campaign_image', 255);
            if ($image !== '' && (!preg_match('~\A/assets/images/(?:[A-Za-z0-9_-]+/)*[A-Za-z0-9_.-]+\.(?:avif|webp|jpe?g|png)\z~i', $image)
                || !is_file(__DIR__ . '/../../public' . $image))) {
                throw new InvalidArgumentException('Le visuel de campagne doit être une image locale existante.');
            }
            $ids = $request->input('product_ids', []);
            if (!is_array($ids) || count($ids) > 6) {
                throw new InvalidArgumentException('Sélectionnez au maximum six produits.');
            }
            $fields = [
                $titleFr, $titleEn, $start, $end, $text('enabled') === '1' ? 1 : 0, $image ?: null,
                $text('description_fr', 2000), $text('description_en', 2000), $text('button_fr', 100), $text('button_en', 100),
            ];
            if ($id === 0) {
                $db->prepare('INSERT INTO storefront_campaigns
                    (title_fr,title_en,starts_at,ends_at,enabled,image_url,description_fr,description_en,button_fr,button_en)
                    VALUES (?,?,?,?,?,?,?,?,?,?)')->execute($fields);
                $campaignId = (int) $db->lastInsertId();
            } else {
                $query = $db->prepare('SELECT id FROM storefront_campaigns WHERE id=? FOR UPDATE');
                $query->execute([$id]);
                if (!$query->fetchColumn()) throw new InvalidArgumentException('Campagne introuvable.');
                $db->prepare('UPDATE storefront_campaigns SET title_fr=?,title_en=?,starts_at=?,ends_at=?,enabled=?,
                    image_url=?,description_fr=?,description_en=?,button_fr=?,button_en=? WHERE id=?')
                    ->execute([...$fields, $id]);
                $db->prepare('DELETE FROM storefront_campaign_products WHERE campaign_id=?')->execute([$id]);
                $campaignId = $id;
            }
            $link = $db->prepare('INSERT INTO storefront_campaign_products (campaign_id,product_id,sort_order) VALUES (?,?,?)');
            foreach (array_values(array_unique(array_map('intval', $ids))) as $offset => $productId) {
                $link->execute([$campaignId, $productId, $offset]);
            }
        } elseif ($text('action') === 'campaign-toggle') {
            $db->prepare('UPDATE storefront_campaigns SET enabled = ? WHERE id = ?')
                ->execute([$text('enabled') === '1' ? 1 : 0, $id]);
        } else {
            $value = $text('sale', 12);
            $sale = $value === '' ? null : $amount($value);
            $query = $db->prepare('SELECT price_cents FROM products WHERE id = ? FOR UPDATE');
            $query->execute([$id]);
            $price = $query->fetchColumn();
            if ($price === false || ($sale !== null && ($sale === 0 || $sale >= (int) $price))) {
                throw new InvalidArgumentException('Le prix soldé doit être positif et inférieur au prix normal.');
            }
            $db->prepare('UPDATE products SET sale_price_cents = ? WHERE id = ?')->execute([$sale, $id]);
        }

        $db->commit();
        return $id;
    } catch (Throwable $exception) {
        $db->rollBack();
        if ($uploadedFile !== null) unlink($uploadedFile);
        if ($exception instanceof PDOException && $exception->getCode() === '23000') {
            throw new InvalidArgumentException('Identifiant URL déjà utilisé ou référence inconnue.', 0, $exception);
        }
        throw $exception;
    }
}


function storeDgProductPhoto(array $upload): string
{
    if (($upload['error'] ?? null) !== UPLOAD_ERR_OK || ($upload['size'] ?? 0) > 5 * 1024 * 1024
        || !isset($upload['tmp_name']) || !is_uploaded_file($upload['tmp_name'])) {
        throw new InvalidArgumentException('Sélectionnez une photo de 5 Mo maximum.');
    }
    $info = @getimagesize($upload['tmp_name']);
    $extension = match ($info['mime'] ?? null) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        default => null,
    };
    if ($extension === null || $info[0] > 6000 || $info[1] > 6000) {
        throw new InvalidArgumentException('Formats acceptés : JPEG, PNG ou WebP, jusqu’à 6 000 pixels par côté.');
    }
    $directory = __DIR__ . '/../../public/assets/images/products/uploads';
    if (!is_dir($directory) && !@mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new InvalidArgumentException('Le dossier des photos est indisponible.');
    }
    $path = $directory . '/' . bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($upload['tmp_name'], $path)) {
        throw new InvalidArgumentException('La photo n’a pas pu être enregistrée.');
    }
    return $path;
}


function validDgGtin(string $gtin): bool
{
    if (!preg_match('/\A(?:[0-9]{8}|[0-9]{12,14})\z/', $gtin) || trim($gtin, '0') === '') return false;

    $sum = 0;
    $weight = 3;
    for ($index = strlen($gtin) - 2; $index >= 0; $index--) {
        $sum += (int) $gtin[$index] * $weight;
        $weight = 4 - $weight;
    }
    return (10 - ($sum % 10)) % 10 === (int) $gtin[strlen($gtin) - 1];
}

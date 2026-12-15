<?php

declare(strict_types=1);

use App\Core\Database;
use App\Core\Lang;
use App\Models\EditorialContent;

require __DIR__ . '/../vendor/autoload.php';

$db = Database::connection();
$stmt = $db->prepare(
    'INSERT INTO editorial_content (language, content_key, body) VALUES (:language, :key, :body)
     ON DUPLICATE KEY UPDATE content_key = content_key'
);
$db->beginTransaction();
try {
    foreach (Lang::SUPPORTED as $language) {
        foreach (array_keys(EditorialContent::GROUPS) as $group) {
            foreach (EditorialContent::defaults($group, $language) as $key => $body) {
                $stmt->execute(['language' => $language, 'key' => $key, 'body' => $body]);
            }
        }
    }
    $db->commit();
} catch (Throwable $error) {
    $db->rollBack();
    throw $error;
}

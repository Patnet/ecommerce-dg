<?php

namespace App\Models;

use App\Core\Database;

final class ProductQuestion
{
    public static function forProduct(int $id, ?string $language = null): array
    {
        $filter = $language === null ? '' : ' AND language = ? AND answer IS NOT NULL';
        $query = Database::connection()->prepare("SELECT id, language, question, answer FROM product_questions WHERE product_id = ?$filter ORDER BY id DESC");
        $query->execute($language === null ? [$id] : [$id, $language]);
        return $query->fetchAll();
    }

    public static function submit(int $id, string $language, string $question): void
    {
        Database::connection()->prepare('INSERT INTO product_questions (product_id, language, question) VALUES (?, ?, ?)')
            ->execute([$id, $language, $question]);
    }

    public static function answer(int $productId, int $questionId, string $question, ?string $answer): void
    {
        Database::connection()->prepare('UPDATE product_questions SET question = ?, answer = ? WHERE id = ? AND product_id = ?')
            ->execute([$question, $answer, $questionId, $productId]);
    }
}

<?php

namespace App\Models;

use App\Core\Database;

class NewsletterSubscriber
{
    public static function subscribe(string $email): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('INSERT IGNORE INTO newsletter_subscribers (email) VALUES (:email)');
        $stmt->execute(['email' => $email]);
    }
}

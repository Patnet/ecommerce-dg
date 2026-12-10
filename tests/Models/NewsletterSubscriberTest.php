<?php

use App\Core\Database;
use App\Models\NewsletterSubscriber;
use Tests\TestCase;

class NewsletterSubscriberTest extends TestCase
{
    public function test_subscribe_inserts_a_new_email(): void
    {
        NewsletterSubscriber::subscribe('grace@example.test');

        $pdo = Database::connection();
        $count = (int) $pdo->query('SELECT COUNT(*) FROM newsletter_subscribers')->fetchColumn();

        $this->assertSame(1, $count);
    }

    public function test_subscribe_is_idempotent_for_a_repeat_email(): void
    {
        NewsletterSubscriber::subscribe('grace@example.test');
        NewsletterSubscriber::subscribe('grace@example.test');

        $pdo = Database::connection();
        $count = (int) $pdo->query('SELECT COUNT(*) FROM newsletter_subscribers')->fetchColumn();

        $this->assertSame(1, $count);
    }
}

<?php

use App\Core\Database;
use App\Models\Review;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    public function test_submitted_review_is_pending_and_not_publicly_listed(): void
    {
        $productId = $this->seedProduct();
        Review::submit($productId, null, 'Visitor', 5, '<script>alert(1)</script>Great tray');

        $this->assertSame([], Review::approvedForProduct($productId));
    }

    public function test_approved_review_is_listed_with_raw_body_preserved(): void
    {
        $productId = $this->seedProduct();
        $id = Review::submit($productId, null, 'Visitor', 5, '<script>alert(1)</script>Great tray');

        Database::connection()->exec("UPDATE reviews SET status = 'approved' WHERE id = {$id}");

        $listed = Review::approvedForProduct($productId);
        $this->assertCount(1, $listed);
        $this->assertStringContainsString('<script>', $listed[0]['body']);
    }
}

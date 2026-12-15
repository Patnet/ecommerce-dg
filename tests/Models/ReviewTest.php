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

    public function test_latest_approved_only_returns_approved_reviews_with_product_name(): void
    {
        $productId = $this->seedProduct();
        $pendingId = Review::submit($productId, null, 'Pending Visitor', 4, 'Still waiting');
        $approvedId = Review::submit($productId, null, 'Approved Visitor', 5, 'Lovely product');
        Database::connection()->exec("UPDATE reviews SET status = 'approved' WHERE id = {$approvedId}");

        $latest = Review::latestApproved(6);

        $this->assertCount(1, $latest);
        $this->assertSame('Approved Visitor', $latest[0]['author_name']);
        $this->assertSame('Traditional Handmade Trays', $latest[0]['product_name']);
        $this->assertNotEquals($pendingId, $latest[0]['id'] ?? null);
    }

    public function test_latest_approved_respects_the_limit(): void
    {
        $productId = $this->seedProduct();
        for ($i = 0; $i < 3; $i++) {
            $id = Review::submit($productId, null, "Visitor $i", 5, "Review $i");
            Database::connection()->exec("UPDATE reviews SET status = 'approved' WHERE id = {$id}");
        }

        $latest = Review::latestApproved(2);

        $this->assertCount(2, $latest);
    }
}

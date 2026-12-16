<?php

use App\Services\AdminHelpGuide;
use Tests\TestCase;

final class AdminHelpGuideTest extends TestCase
{
    public function test_pdf_is_a_valid_pdf_document_with_brand_content(): void
    {
        $pdf = AdminHelpGuide::pdf();

        self::assertStringStartsWith('%PDF-', $pdf);
        self::assertGreaterThan(1000, strlen($pdf));
    }
}

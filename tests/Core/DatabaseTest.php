<?php

use App\Core\Database;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    public function test_connection_returns_same_pdo_instance(): void
    {
        $a = Database::connection();
        $b = Database::connection();
        $this->assertSame($a, $b);
        $this->assertSame(PDO::ERRMODE_EXCEPTION, $a->getAttribute(PDO::ATTR_ERRMODE));
    }
}

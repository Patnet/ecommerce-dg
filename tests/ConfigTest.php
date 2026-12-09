<?php

use PHPUnit\Framework\TestCase;

class ConfigTest extends TestCase
{
    public function test_config_reads_env_value_with_fallback(): void
    {
        putenv('APP_NAME=GraceTest');
        $this->assertSame('GraceTest', config('app.name'));
        $this->assertSame('default', config('nonexistent.key', 'default'));
    }
}

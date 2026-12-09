<?php

use App\Core\View;
use Tests\TestCase;

class ViewTest extends TestCase
{
    public function test_render_extracts_data_into_template_scope(): void
    {
        $dir = sys_get_temp_dir() . '/view-test-' . uniqid();
        mkdir($dir);
        file_put_contents($dir . '/greeting.php', '<?= htmlspecialchars($name) ?>');

        $html = View::render('greeting', ['name' => '<b>Grace</b>'], $dir);

        $this->assertSame('&lt;b&gt;Grace&lt;/b&gt;', $html);
    }
}

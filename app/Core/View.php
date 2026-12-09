<?php

namespace App\Core;

class View
{
    public static function render(string $template, array $data = [], ?string $baseDir = null): string
    {
        $baseDir ??= __DIR__ . '/../Views';
        $path = $baseDir . '/' . $template . '.php';

        extract($data, EXTR_SKIP);

        ob_start();
        require $path;

        return ob_get_clean();
    }
}

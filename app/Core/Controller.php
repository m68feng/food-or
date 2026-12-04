<?php

namespace App\Core;

use eftec\bladeone\BladeOne;

class Controller
{
    /** Render a Blade view. Template uses dot notation, e.g. "home.menu". */
    protected function view(string $template, array $data = []): void
    {
        $views = __DIR__ . '/../Views';
        $cache = dirname(__DIR__, 2) . '/storage/cache';
        if (!is_dir($cache)) {
            mkdir($cache, 0777, true);
        }
        $blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
        echo $blade->run($template, $data);
    }

    protected function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($payload);
        exit;
    }

    protected function isAjax(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
    }

    protected function input(string $key, $default = '')
    {
        return $_POST[$key] ?? $default;
    }
}

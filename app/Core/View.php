<?php
declare(strict_types=1);

namespace App\Core;

class View
{
    public static function render(string $template, array $data = [], string $layout = 'layouts/app'): void
    {
        $viewFile = BASE_PATH . '/resources/views/' . $template . '.php';
        if (!is_file($viewFile)) {
            http_response_code(500);
            echo 'View not found: ' . Helpers::e($template);
            return;
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout !== '') {
            $layoutFile = BASE_PATH . '/resources/views/' . $layout . '.php';
            if (is_file($layoutFile)) {
                require $layoutFile;
                return;
            }
        }
        echo $content;
    }
}

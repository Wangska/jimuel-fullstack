<?php
declare(strict_types=1);

function view(string $name, array $data = []): string
{
    $template = __DIR__ . '/../templates/' . $name . '.php';
    if (!file_exists($template)) {
        return 'Template not found';
    }
    extract($data, EXTR_SKIP);

    ob_start();
    include __DIR__ . '/../templates/layout.php';
    return (string)ob_get_clean();
}



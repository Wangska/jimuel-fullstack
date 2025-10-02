<?php
declare(strict_types=1);

// Load dotenv if available
if (file_exists(__DIR__ . '/../.env')) {
    foreach (file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#')) continue;
        [$k, $v] = array_pad(explode('=', $line, 2), 2, '');
        if (!isset($_ENV[$k]) && !getenv($k)) {
            putenv($k.'='.$v);
            $_ENV[$k] = $v;
        }
    }
}

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/migrations.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/views.php';

// Run migrations on bootstrap
run_migrations($pdo);



<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../src/bootstrap.php';
require_once __DIR__ . '/../src/router.php';

// Dispatch request
echo route($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));



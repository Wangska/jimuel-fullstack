<?php
declare(strict_types=1);

function run_migrations(PDO $pdo): void
{
    // users table
    $pdo->exec(<<<SQL
        CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(190) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    SQL);

    // coffees table
    $pdo->exec(<<<SQL
        CREATE TABLE IF NOT EXISTS coffees (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            description TEXT NULL,
            price_cents INT UNSIGNED NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    SQL);

    // seed coffees if empty
    $count = (int)$pdo->query('SELECT COUNT(*) AS c FROM coffees')->fetch()['c'] ?? 0;
    if ($count === 0) {
        $stmt = $pdo->prepare('INSERT INTO coffees (name, description, price_cents) VALUES (?, ?, ?)');
        $seed = [
            ['Espresso', 'Strong and bold single shot.', 250],
            ['Americano', 'Espresso with hot water.', 300],
            ['Latte', 'Espresso with steamed milk.', 400],
            ['Cappuccino', 'Espresso with foam and milk.', 380],
        ];
        foreach ($seed as [$n, $d, $p]) {
            $stmt->execute([$n, $d, $p]);
        }
    }
}

function get_all_coffees(): array
{
    global $pdo;
    $rows = $pdo->query('SELECT id, name, description, price_cents FROM coffees ORDER BY id ASC')->fetchAll();
    return $rows ?: [];
}



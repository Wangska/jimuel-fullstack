<?php /** @var string $title */ ?>
<?php $title = $title ?? 'Coffee App'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <?php
    $cssPath = '/style.css';
    // If CSS not found at root, try /public/style.css (when docroot is repo root)
    if (!file_exists($_SERVER['DOCUMENT_ROOT'] . $cssPath) && file_exists($_SERVER['DOCUMENT_ROOT'] . '/public/style.css')) {
        $cssPath = '/public/style.css';
    }
    ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($cssPath) ?>">
</head>
<body>
    <header class="container">
        <div class="brand"><a href="/">☕ Coffee</a></div>
        <nav>
            <?php if (!empty($user)): ?>
                <span>Hi, <?= htmlspecialchars($user['name']) ?></span>
                <form method="POST" action="/logout" style="display:inline">
                    <button type="submit">Logout</button>
                </form>
            <?php else: ?>
                <a href="/login">Login</a>
                <a href="/register">Register</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="container">
        <?php include $template; ?>
    </main>
    <footer class="container muted">&copy; <?= date('Y') ?> Coffee App</footer>
</body>
</html>



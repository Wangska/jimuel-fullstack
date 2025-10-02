<?php /** @var array $coffees */ ?>
<h1>Our Coffees</h1>
<div class="grid">
    <?php foreach ($coffees as $c): ?>
        <div class="card">
            <h3><?= htmlspecialchars($c['name']) ?></h3>
            <p class="muted"><?= htmlspecialchars($c['description'] ?? '') ?></p>
            <strong>$<?= number_format(($c['price_cents'] ?? 0) / 100, 2) ?></strong>
        </div>
    <?php endforeach; ?>
</div>



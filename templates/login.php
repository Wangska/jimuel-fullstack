<?php /** @var string|null $error */ ?>
<h1>Login</h1>
<?php if (!empty($error)): ?>
    <div class="alert"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<form method="POST" action="/login" class="form">
    <label>Email
        <input type="email" name="email" required>
    </label>
    <label>Password
        <input type="password" name="password" required>
    </label>
    <button type="submit">Login</button>
    <p class="muted">No account? <a href="/register">Register</a></p>
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(session_id()) ?>">
</form>



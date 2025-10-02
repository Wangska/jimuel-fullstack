<?php /** @var string|null $error */ ?>
<h1>Register</h1>
<?php if (!empty($error)): ?>
    <div class="alert"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<form method="POST" action="/register" class="form">
    <label>Name
        <input type="text" name="name" required>
    </label>
    <label>Email
        <input type="email" name="email" required>
    </label>
    <label>Password
        <input type="password" name="password" required>
    </label>
    <label>Confirm Password
        <input type="password" name="confirm" required>
    </label>
    <button type="submit">Create account</button>
    <p class="muted">Already have an account? <a href="/login">Login</a></p>
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(session_id()) ?>">
    
</form>



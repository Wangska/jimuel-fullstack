<?php /** @var string|null $error */ ?>
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-brand">☕ Coffee</div>
        <h1 class="auth-title">Create account</h1>
        <?php if (!empty($error)): ?>
            <div class="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST" action="/register" class="form auth-form">
            <label>Name
                <input type="text" name="name" required placeholder="Jane Doe">
            </label>
            <label>Email
                <input type="email" name="email" required placeholder="you@example.com">
            </label>
            <label>Password
                <input type="password" name="password" required placeholder="••••••••">
            </label>
            <label>Confirm Password
                <input type="password" name="confirm" required placeholder="••••••••">
            </label>
            <button type="submit" class="btn-primary">Create account</button>
            <p class="muted center">Already have an account? <a href="/login">Sign in</a></p>
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(session_id()) ?>">
        </form>
    </div>
    <div class="auth-side">
        <h2>Brew your profile</h2>
        <p>Join our community and get access to exclusive beans and deals.</p>
    </div>
    <div class="auth-bg"></div>
    <div class="auth-gradient"></div>
</div>



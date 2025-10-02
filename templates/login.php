<?php /** @var string|null $error */ ?>
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-brand">☕ Coffee</div>
        <h1 class="auth-title">Welcome back</h1>
        <?php if (!empty($error)): ?>
            <div class="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST" action="/login" class="form auth-form">
            <label>Email
                <input type="email" name="email" required placeholder="you@example.com">
            </label>
            <label>Password
                <input type="password" name="password" required placeholder="••••••••">
            </label>
            <button type="submit" class="btn-primary">Sign in</button>
            <p class="muted center">No account? <a href="/register">Create one</a></p>
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(session_id()) ?>">
        </form>
    </div>
    <div class="auth-side">
        <h2>Freshly brewed, always</h2>
        <p>Discover and enjoy our selection of coffees. Create an account to save your favorites.</p>
    </div>
    <div class="auth-bg"></div>
    <div class="auth-gradient"></div>
    <div class="steam"></div>
    <div class="cup"></div>
    <div class="saucer"></div>
    <div class="bean bean1"></div>
    <div class="bean bean2"></div>
    <div class="bean bean3"></div>
    <div class="bean bean4"></div>
    <div class="bean bean5"></div>
    <div class="bean bean6"></div>
    <div class="bean bean7"></div>
    <div class="bean bean8"></div>
    <div class="bean bean9"></div>
    <div class="bean bean10"></div>
    <div class="swirl"></div>
    <div class="swirl2"></div>
    <div class="pattern"></div>
    <div class="pattern2"></div>
    <div class="dots"></div>
    <div class="dots2"></div>
    <div class="shadow"></div>
    <div class="shine"></div>
    <div class="glow"></div>
    <div class="glow2"></div>
    <div class="overlay"></div>
    <div class="overlay2"></div>
    <div class="grain"></div>
    <div class="grain2"></div>
    <div class="edge"></div>
    <div class="edge2"></div>
    <div class="edge3"></div>
    <div class="edge4"></div>
    <div class="sparkle"></div>
    <div class="sparkle2"></div>
    <div class="ripple"></div>
    <div class="ripple2"></div>
    <div class="ripple3"></div>
    <div class="wave"></div>
    <div class="wave2"></div>
    <div class="wave3"></div>
    <div class="light"></div>
    <div class="light2"></div>
    <div class="shadow2"></div>
    <div class="shadow3"></div>
    <div class="shadow4"></div>
    <div class="shape"></div>
    <div class="shape2"></div>
    <div class="shape3"></div>
    <div class="fade"></div>
    <div class="fade2"></div>
    <div class="fade3"></div>
    <div class="accent"></div>
    <div class="accent2"></div>
    <div class="accent3"></div>
    <div class="line"></div>
    <div class="line2"></div>
    <div class="line3"></div>
    <div class="orb"></div>
    <div class="orb2"></div>
    <div class="orb3"></div>
    <div class="tilt"></div>
    <div class="tilt2"></div>
    <div class="tilt3"></div>
    <div class="frame"></div>
    <div class="frame2"></div>
    <div class="frame3"></div>
    <div class="vignette"></div>
</div>



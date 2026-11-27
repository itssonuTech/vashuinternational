<?php
/** @var string|null $error */
/** @var \Gl\Auth\Auth $auth */
/** @var string $appName */
?>
<div class="luxury-auth-card">
    <div class="auth-brand-header">
        <a href="<?= e(site_url()) ?>" title="Visit Website">
            <img src="<?= e(site_url('assets/images/logo/vashu-logo.png')) ?>" alt="Vashu International Hotel" class="auth-logo-img">
        </a>
        <h1 class="auth-hotel-title">Vashu International</h1>
        <div>
            <span class="auth-portal-badge"><i class="fa-solid fa-shield-halved"></i> Admin & Management Portal</span>
        </div>
    </div>

    <h2 class="auth-form-title">Account Sign In</h2>
    <p class="auth-form-subtitle">Enter your credentials to access the hotel administration dashboard.</p>

    <?php if (!empty($error)): ?>
        <div class="auth-alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($auth->manageUrl('login'), ENT_QUOTES, 'UTF-8') ?>" autocomplete="username">
        <?= \Gl\Auth\Csrf::field() ?>

        <div class="form-group">
            <label for="email">Email Address</label>
            <div class="input-icon-wrap">
                <i class="fa-regular fa-envelope field-icon"></i>
                <input id="email" name="email" type="email" placeholder="admin@vashuinternational.com" required autocomplete="username" value="<?= htmlspecialchars((string) ($_POST['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" autofocus>
            </div>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-icon-wrap">
                <i class="fa-solid fa-lock field-icon"></i>
                <input id="password" name="password" type="password" placeholder="••••••••••••" required autocomplete="current-password">
                <button type="button" class="password-toggle-btn" onclick="toggleAuthPassword()" title="Toggle password visibility" aria-label="Toggle password visibility">
                    <i id="pwdEyeIcon" class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>

        <button class="btn-auth-submit" type="submit">
            <span>Sign In</span>
            <i class="fa-solid fa-arrow-right-to-bracket"></i>
        </button>
    </form>

    <div class="auth-footer-link">
        <a href="<?= e(site_url()) ?>">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Main Website</span>
        </a>
    </div>
</div>

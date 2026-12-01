<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Login | Sari-sari Store</title>
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body class="auth-page">
    <main class="auth-card">
        <div class="brand">SARI-SARI STORE</div>
        <h1>Welcome back</h1>
        <p class="subtitle">Store owners and counter staff can sign in with their username and password.</p>

        <?php if (session()->getFlashdata('error')): ?>
            <p class="alert alert-danger auth-alert" role="alert"><?= esc(session()->getFlashdata('error')) ?></p>
        <?php endif ?>

        <p id="login-lockout-countdown" class="alert alert-danger auth-alert" role="status" aria-live="polite" hidden></p>

        <form action="<?= site_url('storeOwner/login') ?>" method="post" data-lockout-remaining="<?= esc($lockoutRemaining ?? 0) ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="username">Username</label>
                <input class="form-control" id="username" name="username" type="text" value="<?= esc(old('username')) ?>" autocomplete="username" required autofocus>
            </div>
            <div class="mb-3">
                <label for="password">Password</label>
                <input class="form-control" id="password" name="password" type="password" data-password-toggle autocomplete="current-password" required>
            </div>
            <div class="remember-row">
                <input id="remember" name="remember" type="checkbox" value="1" <?= old('remember') ? 'checked' : '' ?>>
                <label for="remember">Remember me</label>
            </div>
            <button class="btn btn-primary w-100 auth-submit" type="submit" <?= ($lockoutRemaining ?? 0) > 0 ? 'disabled' : '' ?>>Sign in</button>
        </form>
    </main>
    <script src="<?= base_url('js/password-visibility.js') ?>" defer></script>
    <script src="<?= base_url('js/login-lockout.js') ?>" defer></script>
</body>
</html>

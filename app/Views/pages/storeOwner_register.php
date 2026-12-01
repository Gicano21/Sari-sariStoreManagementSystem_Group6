<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Sari-sari Store</title>
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body class="auth-page">
<main class="auth-card registration-card">
    <div class="brand">SARI-SARI STORE</div>
    <h1>Create an account</h1>
    <p class="subtitle">Register as a store owner.</p>
    <?php $errors = session()->getFlashdata('errors') ?? []; ?>
    <?php if ($errors): ?>
        <div class="alert alert-danger registration-alert" role="alert">
            Please correct the following:
            <ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach ?></ul>
        </div>
    <?php endif ?>
    <form action="<?= site_url('storeOwner/register') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label for="name">Full name</label>
            <input class="form-control" id="name" name="name" value="<?= esc(old('name')) ?>" maxlength="255" autocomplete="name" required autofocus>
        </div>
        <div class="mb-3">
            <label for="username">Username</label>
            <input class="form-control" id="username" name="username" value="<?= esc(old('username')) ?>" minlength="3" maxlength="30" autocomplete="username" required>
        </div>
        <div class="mb-3">
            <label for="email">Email</label>
            <input class="form-control" id="email" name="email" type="email" value="<?= esc(old('email')) ?>" maxlength="254" autocomplete="email" required>
        </div>
        <div class="mb-3">
            <label for="password">Password (at least 8 characters)</label>
            <input class="form-control" id="password" name="password" type="password" data-password-toggle minlength="8" maxlength="255" autocomplete="new-password" required>
        </div>
        <div class="mb-3">
            <label for="password_confirm">Confirm password</label>
            <input class="form-control" id="password_confirm" name="password_confirm" type="password" data-password-toggle minlength="8" maxlength="255" autocomplete="new-password" required>
        </div>
        <button class="btn btn-primary w-100 registration-submit" type="submit">Create account</button>
    </form>
    <a class="btn btn-light w-100 registration-back" href="<?= site_url('login') ?>">Back to sign in</a>
</main>
<script src="<?= base_url('js/password-visibility.js') ?>" defer></script>
</body>
</html>

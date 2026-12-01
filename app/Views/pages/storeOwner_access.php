<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Access | Sari-sari Store</title>
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body class="auth-page">
<main class="auth-card access-card">
    <div class="brand">SARI-SARI STORE</div>
    <h1>Account access</h1>
    <p class="subtitle">Store owners and counter staff can sign in here.</p>
    <div class="options">
        <a class="card access-option access-option-primary text-decoration-none" href="<?= site_url('login?mode=signin') ?>">
            <strong>Sign in</strong>
            <span>Sign in with your owner or counter account</span>
        </a>
        <a class="card access-option text-decoration-none" href="<?= site_url('register') ?>">
            <strong>Create an account</strong>
            <span>Register a new store owner</span>
        </a>
    </div>
</main>
</body>
</html>

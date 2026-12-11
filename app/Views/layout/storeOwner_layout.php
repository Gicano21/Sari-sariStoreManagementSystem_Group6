<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($this->renderSection('title') ?: 'Inventory') ?> | Sari-sari Store</title>
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>?v=<?= filemtime(FCPATH . 'css/style.css') ?>">
</head>
<body>
    <?= $this->include('partial/storeOwner_navbar') ?>
    <?= $this->renderSection('content') ?>
    <?= $this->include('partial/storeOwner_footer') ?>
    <script src="<?= base_url('js/password-visibility.js') ?>" defer></script>
</body>
</html>
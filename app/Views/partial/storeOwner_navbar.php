<header class="topbar">
    <div class="brand">SARI-SARI STORE</div>
    <?php $currentUser = auth()->user(); ?>
    <?php if ($currentUser !== null): ?>
        <nav class="primary-nav" aria-label="Main navigation">
            <?php if ($currentUser->inGroup('owner') || $currentUser->inGroup('admin') || $currentUser->inGroup('superadmin')): ?>
                <a class="nav-link" href="<?= site_url('dashboard') ?>">Inventory</a>
                <a class="nav-link" href="<?= site_url('dashboard/products/new') ?>">Add product</a>
                <a class="nav-link" href="<?= site_url('dashboard/counters') ?>">Counters</a>
                <a class="nav-link" href="<?= site_url('dashboard/sales') ?>">Sales</a>
            <?php elseif ($currentUser->inGroup('counter')): ?>
                <a class="nav-link" href="<?= site_url('counter') ?>">Counter</a>
            <?php endif ?>
        </nav>
        <div class="account">
            <span>Welcome, <?= esc($currentUser->name ?: $currentUser->username) ?></span>
            <?php if ($currentUser->inGroup('counter')): ?>
                <a class="button secondary small" href="<?= site_url('counter/monitor') ?>" target="_blank" rel="noopener">2nd monitor</a>
            <?php endif ?>
            <form action="<?= site_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button class="button secondary small" type="submit">Sign out</button>
            </form>
        </div>
    <?php else: ?>
        <a class="button secondary small" href="<?= site_url('login') ?>">Staff sign in</a>
    <?php endif ?>
</header>
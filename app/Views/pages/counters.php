<?= $this->extend('layout/storeOwner_layout') ?>
<?= $this->section('title') ?>Counter accounts<?= $this->endSection() ?>
<?= $this->section('content') ?>
<main class="page">
    <section class="heading">
        <div>
            <h1>Counter accounts</h1>
            <p class="subtitle">Create and review staff accounts that can process sales.</p>
        </div>
    </section>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert success" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert error" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif ?>
    <?php $errors = session()->getFlashdata('errors') ?? []; ?>
    <?php if ($errors): ?>
        <div class="alert error" role="alert">
            <strong>Please correct the following:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif ?>

    <section class="panel" aria-labelledby="counter-account-heading">
        <div class="panel-heading">
            <div>
                <h2 id="counter-account-heading">Create counter</h2>
                <span class="muted">Set up a sign-in for a store staff member.</span>
            </div>
        </div>
        <form action="<?= site_url('counters') ?>" method="post" class="form-grid counter-account-form">
            <?= csrf_field() ?>
            <div>
                <label for="counter_name">Staff name</label>
                <input id="counter_name" name="name" value="<?= esc(old('name')) ?>" maxlength="255" required>
            </div>
            <div>
                <label for="counter_username">Username</label>
                <input id="counter_username" name="username" value="<?= esc(old('username')) ?>" minlength="3" maxlength="30" required>
            </div>
            <div>
                <label for="counter_email">Email</label>
                <input id="counter_email" name="email" type="email" value="<?= esc(old('email')) ?>" maxlength="254" required>
            </div>
            <div>
                <label for="counter_password">Password</label>
                <input id="counter_password" name="password" type="password" data-password-toggle minlength="8" maxlength="255" required>
            </div>
            <div>
                <label for="counter_password_confirm">Confirm password</label>
                <input id="counter_password_confirm" name="password_confirm" type="password" data-password-toggle minlength="8" maxlength="255" required>
            </div>
            <button class="button" type="submit">Create counter</button>
        </form>
    </section>

    <section class="panel" aria-labelledby="counter-users-heading">
        <div class="panel-heading">
            <div>
                <h2 id="counter-users-heading">Staff accounts</h2>
                <span class="muted"><?= count($counterUsers) ?> counter account<?= count($counterUsers) === 1 ? '' : 's' ?></span>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Username</th><th>Status</th></tr></thead>
                <tbody>
                <?php if ($counterUsers): ?>
                    <?php foreach ($counterUsers as $counter): ?>
                        <tr>
                            <td><?= esc($counter['name'] ?: $counter['username']) ?></td>
                            <td><?= esc($counter['username']) ?></td>
                            <td><?= (int) $counter['active'] ? 'Active' : 'Inactive' ?></td>
                        </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr><td class="empty" colspan="3">No counter accounts yet.</td></tr>
                <?php endif ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?= $this->endSection() ?>
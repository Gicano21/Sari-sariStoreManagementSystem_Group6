<?= $this->extend('layout/storeOwner_layout') ?>
<?= $this->section('title') ?>Today's sales<?= $this->endSection() ?>
<?= $this->section('content') ?>
<main class="page">
    <section class="heading">
        <div>
            <h1>Today's counter sales</h1>
            <p class="subtitle"><?= esc(date('F j, Y')) ?> · Sales attributed to each counter account.</p>
        </div>
    </section>

    <section class="panel" aria-labelledby="daily-counter-sales-heading">
        <div class="panel-heading">
            <div>
                <h2 id="daily-counter-sales-heading">Sales by counter</h2>
                <span class="muted">Transaction and item totals recorded today.</span>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Counter</th><th>Transactions</th><th>Items sold</th><th>Total sales</th></tr>
                </thead>
                <tbody>
                <?php if ($dailyCounterSales): ?>
                    <?php foreach ($dailyCounterSales as $dailySale): ?>
                        <tr>
                            <td><?= esc($dailySale['counter_name']) ?></td>
                            <td><?= esc($dailySale['sale_count']) ?></td>
                            <td><?= esc($dailySale['items_sold']) ?></td>
                            <td>₱ <?= number_format((float) $dailySale['total_sales'], 2) ?></td>
                        </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr><td class="empty" colspan="4">No counter sales recorded today.</td></tr>
                <?php endif ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?= $this->endSection() ?>
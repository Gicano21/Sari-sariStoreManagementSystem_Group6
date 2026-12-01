<?= $this->extend('layout/storeOwner_layout') ?>
<?= $this->section('title') ?>Counter<?= $this->endSection() ?>
<?= $this->section('content') ?>
<main class="page counter-page">
    <section class="heading">
        <div>
            <h1>Counter</h1>
            <p class="subtitle">Add products and complete a sale.</p>
        </div>
    </section>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert success" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert error" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif ?>

    <div class="counter-grid">
        <section class="panel" aria-labelledby="counter-products">
            <div class="panel-heading"><h2 id="counter-products">Products</h2></div>
            <div class="counter-products">
                <?php foreach ($products as $product): ?>
                    <form action="<?= site_url('counter/cart') ?>" method="post" class="counter-product">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= esc($product['product_id']) ?>">
                        <strong><?= esc($product['product_name']) ?></strong>
                        <span>₱ <?= number_format((float) $product['unit_price'], 2) ?></span>
                        <small><?= esc($product['stock_quantity']) ?> in stock</small>
                        <input name="quantity" type="number" min="1" max="<?= esc($product['stock_quantity']) ?>" value="1" aria-label="Quantity">
                        <button class="button small" type="submit" <?= (int) $product['stock_quantity'] < 1 ? 'disabled' : '' ?>>Add</button>
                    </form>
                <?php endforeach ?>
            </div>
        </section>

        <section class="panel counter-cart" aria-labelledby="counter-cart-heading">
            <div class="panel-heading"><h2 id="counter-cart-heading">Current sale</h2></div>
            <?php if ($cart): ?>
                <div class="table-wrap counter-table-wrap">
                    <table class="counter-table">
                        <thead><tr><th>Item</th><th>Qty</th><th>Amount</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($cart as $item): ?>
                            <tr>
                                <td><?= esc($item['product_name']) ?></td>
                                <td><?= esc($item['quantity']) ?></td>
                                <td>₱ <?= number_format((float) $item['unit_price'] * (int) $item['quantity'], 2) ?></td>
                                <td>
                                    <form action="<?= site_url('counter/cart/remove') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= esc($item['product_id']) ?>">
                                        <button class="button danger small" type="submit">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="muted">No items in the current sale.</p>
            <?php endif ?>
            <div class="counter-total"><span>Total</span><strong>₱ <?= number_format($total, 2) ?></strong></div>
            <div class="counter-actions">
                <form action="<?= site_url('counter/cart/clear') ?>" method="post">
                    <?= csrf_field() ?>
                    <button class="button secondary" type="submit">Clear</button>
                </form>
                <form action="<?= site_url('counter/checkout') ?>" method="post">
                    <?= csrf_field() ?>
                    <button class="button" type="submit" <?= $cart ? '' : 'disabled' ?>>Complete sale</button>
                </form>
            </div>
        </section>
    </div>
</main>
<?= $this->endSection() ?>

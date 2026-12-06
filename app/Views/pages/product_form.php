<?= $this->extend('layout/storeOwner_layout') ?>
<?= $this->section('title') ?>Add product<?= $this->endSection() ?>
<?= $this->section('content') ?>
<main class="page">
    <section class="heading">
        <div>
            <h1>Add product</h1>
            <p class="subtitle">Add a new item to your store inventory.</p>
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

    <section class="panel" aria-labelledby="add-product-heading">
        <div class="panel-heading">
            <div>
                <h2 id="add-product-heading">Product details</h2>
                <span class="muted">Enter the name, category, price, and starting stock.</span>
            </div>
        </div>
        <form action="<?= site_url('products') ?>" method="post" class="form-grid product-form">
            <?= csrf_field() ?>
            <div>
                <label for="product_name">Product name</label>
                <input id="product_name" name="product_name" value="<?= esc(old('product_name')) ?>" maxlength="255" required>
            </div>
            <div>
                <label for="category">Category</label>
                <input id="category" name="category" value="<?= esc(old('category')) ?>" maxlength="255" required>
            </div>
            <div>
                <label for="unit_price">Unit price</label>
                <input id="unit_price" name="unit_price" type="number" min="0" step="0.01" value="<?= esc(old('unit_price')) ?>" required>
            </div>
            <div>
                <label for="stock_quantity">Stock quantity</label>
                <input id="stock_quantity" name="stock_quantity" type="number" min="0" step="1" value="<?= esc(old('stock_quantity')) ?>" required>
            </div>
            <button class="button" type="submit">Add product</button>
        </form>
    </section>
</main>
<?= $this->endSection() ?>
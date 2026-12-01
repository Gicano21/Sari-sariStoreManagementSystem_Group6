<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Monitor</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body class="monitor-body">
    <main class="monitor">
        <header>
            <span class="brand">SARI-SARI STORE</span>
            <h1>Customer Monitor</h1>
        </header>
        <div id="monitor-items" class="monitor-items">
            <p class="monitor-empty">Waiting for items...</p>
        </div>
        <footer class="monitor-total">
            <span>Total</span>
            <strong id="monitor-total">₱ 0.00</strong>
        </footer>
    </main>
    <script>
        async function refreshMonitor() {
            try {
                const response = await fetch('<?= site_url('counter/cart-state') ?>', { cache: 'no-store' });
                const data = await response.json();
                const container = document.getElementById('monitor-items');
                if (data.empty || !data.cart || !data.cart.items.length) {
                    container.innerHTML = '<p class="monitor-empty">Waiting for items...</p>';
                    document.getElementById('monitor-total').textContent = '₱ 0.00';
                    return;
                }
                container.innerHTML = data.cart.items.map(item => `
                    <div class="monitor-item">
                        <div><strong>${escapeHtml(item.product_name)}</strong><span>${item.quantity} × ₱ ${Number(item.unit_price).toFixed(2)}</span></div>
                        <strong>₱ ${(Number(item.unit_price) * Number(item.quantity)).toFixed(2)}</strong>
                    </div>
                `).join('');
                document.getElementById('monitor-total').textContent =
                    '₱ ' + Number(data.cart.total_amount).toFixed(2);
            } catch (error) {
                console.error(error);
            }
        }
        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value;
            return element.innerHTML;
        }
        refreshMonitor();
        setInterval(refreshMonitor, 1000);
    </script>
</body>
</html>

<?php
session_start();
include 'db.php';

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header('Location: keranjang.php');
    exit();
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['product_price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - Bukawarung</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <!-- header -->
    <header>
        <div class="container">
            <h1><a href="index.php">WarKalcer</a></h1>
            <ul>
                <li><a href="produk.php">Produk</a></li>
                <li><a href="keranjang.php">Keranjang</a></li>
            </ul>
        </div>
    </header>

    <!-- checkout -->
    <div class="section">
        <div class="container">
            <h3>Checkout</h3>
            <div class="box">
                <form action="proses-checkout.php" method="POST">
                    <h4>Ringkasan Pesanan</h4>
                    <table border="1" cellspacing="0" class="table">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['cart'] as $item) { ?>
                                <tr>
                                    <td><?php echo $item['product_name'] ?></td>
                                    <td>Rp. <?php echo number_format($item['product_price']) ?></td>
                                    <td><input type="number" name="quantity[]" value="<?php echo $item['quantity'] ?>" min="1" style="width: 60px;"></td>
                                    <td>Rp. <?php echo number_format($item['product_price'] * $item['quantity']) ?></td>
                                </tr>
                            <?php } ?>
                            <tr id="shipping-row" style="display: none;">
                                <td colspan="3"><b>Biaya Pengiriman</b></td>
                                <td><b id="shipping-cost">Rp. 0</b></td>
                            </tr>
                            <tr>
                                <td colspan="3"><b>Total Keseluruhan</b></td>
                                <td><b id="grand-total">Rp. <?php echo number_format($total) ?></b></td>
                            </tr>
                        </tbody>
                    </table>

                    <h4>Detail Pengiriman</h4>
                    <input type="text" name="name" placeholder="Nama Pembeli" class="input-control" required>
                    <input type="text" name="address" placeholder="Alamat Lengkap" class="input-control" required>
                    <div class="button-group">
                        <label>Jasa Pengiriman:</label>
                        <button type="button" class="btn-shipping" data-value="JNE">JNE - Rp. 20,000</button>
                        <button type="button" class="btn-shipping" data-value="J&T">J&T - Rp. 25,000</button>
                        <button type="button" class="btn-shipping" data-value="Lion Parcel">Lion Parcel - Rp. 30,000</button>
                    </div>
                    <input type="hidden" name="shipping_method" id="shipping_method" required>
                    <div class="button-group">
                        <label>Metode Pembayaran:</label>
                        <button type="button" class="btn-payment" data-value="Transfer Bank">Transfer Bank</button>
                        <button type="button" class="btn-payment" data-value="COD">Cash on Delivery</button>
                        <button type="button" class="btn-payment" data-value="e-wallet">E-wallet</button>
                    </div>
                    <input type="hidden" name="payment_method" id="payment_method" required>

                    <input type="submit" name="checkout" value="Pesan Sekarang" class="btn">
                </form>
            </div>
        </div>
    </div>

    <!-- footer -->
    <div class="footer">
        <div class="container">
            <small>Copyright &copy; 2025 - WarKalcer.</small>
        </div>
    </div>

    <script>
        // Function to format number as Rupiah
        function formatRupiah(number) {
            return 'Rp. ' + number.toLocaleString('id-ID');
        }

        // Function to update totals
        function updateTotals() {
            let total = 0;
            const rows = document.querySelectorAll('tbody tr:not(#shipping-row):not(:last-child)');

            rows.forEach(row => {
                const priceCell = row.cells[1];
                const quantityInput = row.cells[2].querySelector('input');
                const subtotalCell = row.cells[3];

                const price = parseInt(priceCell.textContent.replace(/[^\d]/g, ''));
                const quantity = parseInt(quantityInput.value) || 1;
                const subtotal = price * quantity;

                subtotalCell.textContent = formatRupiah(subtotal);
                total += subtotal;
            });

            // Add shipping cost if selected
            const shippingMethod = document.getElementById('shipping_method').value;
            let shippingCost = 0;
            if (shippingMethod) {
                const shippingCosts = {
                    'JNE': 20000,
                    'J&T': 25000,
                    'Lion Parcel': 30000
                };
                shippingCost = shippingCosts[shippingMethod] || 0;
            }

            const shippingRow = document.getElementById('shipping-row');
            const shippingCostElement = document.getElementById('shipping-cost');
            const grandTotalElement = document.getElementById('grand-total');

            if (shippingCost > 0) {
                shippingRow.style.display = '';
                shippingCostElement.textContent = formatRupiah(shippingCost);
            } else {
                shippingRow.style.display = 'none';
                shippingCostElement.textContent = 'Rp. 0';
            }

            const grandTotal = total + shippingCost;
            grandTotalElement.textContent = formatRupiah(grandTotal);
        }

        // Function to handle button selection for payment methods
        document.querySelectorAll('.btn-payment').forEach(button => {
            button.addEventListener('click', function() {
                // Remove selected class from all buttons
                document.querySelectorAll('.btn-payment').forEach(btn => btn.classList.remove('selected'));
                // Add selected class to clicked button
                this.classList.add('selected');
                // Set the hidden input value
                document.getElementById('payment_method').value = this.getAttribute('data-value');
            });
        });

        // Function to handle button selection for shipping methods
        document.querySelectorAll('.btn-shipping').forEach(button => {
            button.addEventListener('click', function() {
                // Remove selected class from all buttons
                document.querySelectorAll('.btn-shipping').forEach(btn => btn.classList.remove('selected'));
                // Add selected class to clicked button
                this.classList.add('selected');
                // Set the hidden input value
                document.getElementById('shipping_method').value = this.getAttribute('data-value');
                // Update totals when shipping is selected
                updateTotals();
            });
        });

        // Add event listeners for quantity changes
        document.querySelectorAll('input[name="quantity[]"]').forEach(input => {
            input.addEventListener('input', updateTotals);
        });

        // Initial calculation
        updateTotals();
    </script>
</body>

</html>
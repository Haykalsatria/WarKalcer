<?php
session_start();
include 'db.php';

if (!isset($_SESSION['purchase'])) {
    header('Location: index.php');
    exit();
}

$purchase = $_SESSION['purchase'];  
unset($_SESSION['purchase']); // Clear after displaying
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk Pembelian - WarKalcer</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
    <style>
        .struk-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            background: #fff;
        }

        .struk-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .struk-details {
            margin-bottom: 20px;
        }

        .struk-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .struk-table th,
        .struk-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .struk-total {
            text-align: right;
            font-weight: bold;
        }

        .btn-print,
        .btn-home,
        .btn-cancel {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px 5px;
            background: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-home {
            background: #28a745;
        }

        .btn-cancel {
            background: #dc3545;
        }

        @media print {

            .btn-print,
            .btn-home {
                display: none;
            }
        }
    </style>
</head>

<body>
    <!-- header -->
    <header>
        <div class="container">
            <h1><a href="index.php">WarKalcer</a></h1>
            <ul>
                <li><a href="produk.php"><i class="fas fa-box"></i> Produk</a></li>
                <li><a href="keranjang.php"><i class="fas fa-shopping-cart"></i> Keranjang</a></li>
                <li><a href="pelacakan.php"><i class="fas fa-truck"></i> Pelacakan</a></li>
            </ul>
        </div>
    </header>

    <!-- struk -->
    <div class="section">
        <div class="container">
            <div class="struk-container">
                <div class="struk-header">
                    <h2>Struk Pembelian</h2>
                    <p>Terima kasih atas pembelian Anda!</p>
                </div>
                <div class="struk-details">
                    <p><strong>ID Pesanan:</strong> <?php echo htmlspecialchars($purchase['order_id']); ?></p>
                    <p><strong>Nama:</strong> <?php echo htmlspecialchars($purchase['name']); ?></p>
                    <p><strong>Alamat:</strong> <?php echo htmlspecialchars($purchase['address']); ?></p>
                    <p><strong>Metode Pengiriman:</strong> <?php echo htmlspecialchars($purchase['shipping_method']); ?></p>
                    <p><strong>Metode Pembayaran:</strong> <?php echo htmlspecialchars($purchase['payment_method']); ?></p>
                </div>
                <table class="struk-table">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($purchase['cart'] as $item) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                <td>Rp. <?php echo number_format($item['product_price']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>Rp. <?php echo number_format($item['product_price'] * $item['quantity']); ?></td>
                            </tr>
                        <?php } ?>
                        <?php if ($purchase['shipping_cost'] > 0) { ?>
                            <tr>
                                <td colspan="3"><strong>Biaya Pengiriman</strong></td>
                                <td>Rp. <?php echo number_format($purchase['shipping_cost']); ?></td>
                            </tr>
                        <?php } ?>
                        <tr class="struk-total">
                            <td colspan="3"><strong>Total Keseluruhan</strong></td>
                            <td>Rp. <?php echo number_format($purchase['total']); ?></td>
                        </tr>
                    </tbody>
                </table>
                <div style="text-align: center;">
                    <button class="btn-print" onclick="window.print()">Print Struk</button>
                    <a href="proses-batal.php" class="btn-cancel" onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">Batalkan Pesanan</a>
                    <a href="index.php" class="btn-home">Kembali ke Homepage</a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
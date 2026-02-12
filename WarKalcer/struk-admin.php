<?php
session_start();
include 'db.php';
if ($_SESSION['status_login'] != true) {
    echo '<script>window.location="login.php"</script>';
}

if (!isset($_GET['order_id'])) {
    echo '<script>window.location="data-pembelian.php"</script>';
    exit();
}

$order_id = $_GET['order_id'];

// Fetch purchase details for the order_id
$purchase_query = mysqli_query($conn, "SELECT * FROM tb_purchase WHERE order_id = '$order_id'");
if (mysqli_num_rows($purchase_query) == 0) {
    echo '<script>alert("Order tidak ditemukan"); window.location="data-pembelian.php";</script>';
    exit();
}

// Get the first row for order details
$row = mysqli_fetch_array($purchase_query);
$name = $row['purchase_name'];
$address = $row['purchase_address'];
$shipping_method = $row['shipping_method'];
$payment_method = $row['purchase_method'];
$shipping_cost = $row['shipping_cost'];

// Fetch all items for this order
$cart = [];
$total = 0;
$purchase_query = mysqli_query($conn, "SELECT * FROM tb_purchase LEFT JOIN tb_product USING (product_id) WHERE order_id = '$order_id'");
while ($item = mysqli_fetch_array($purchase_query)) {
    $cart[] = [
        'product_name' => $item['product_name'],
        'product_price' => $item['purchase_price'],
        'quantity' => $item['purchase_quantity']
    ];
    $total += $item['purchase_price'] * $item['purchase_quantity'];
}
$total += $shipping_cost;
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk Pembelian - WarKalcer</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
        .btn-home {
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
            <h1><a href="dashboard.php"><i class="fas fa-store"></i> WarKalcer</a></h1>
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="profil.php"><i class="fas fa-user"></i> Profil</a></li>
                <li><a href="data-kategori.php"><i class="fas fa-tags"></i> Data Kategori</a></li>
                <li><a href="data-produk.php"><i class="fas fa-box"></i> Data Produk</a></li>
                <li><a href="data-pembelian.php"><i class="fas fa-shopping-cart"></i> Data Pembelian</a></li>
                <li><a href="keluar.php"><i class="fas fa-sign-out-alt"></i> Keluar</a></li>
            </ul>
        </div>
    </header>

    <!-- struk -->
    <div class="section">
        <div class="container">
            <div class="struk-container">
                <div class="struk-header">
                    <h2>Struk Pembelian</h2>
                    <p>Detail pembelian customer</p>
                </div>
                <div class="struk-details">
                    <p><strong>ID Pesanan:</strong> <?php echo htmlspecialchars($order_id); ?></p>
                    <p><strong>Nama:</strong> <?php echo htmlspecialchars($name); ?></p>
                    <p><strong>Alamat:</strong> <?php echo htmlspecialchars($address); ?></p>
                    <p><strong>Metode Pengiriman:</strong> <?php echo htmlspecialchars($shipping_method); ?></p>
                    <p><strong>Metode Pembayaran:</strong> <?php echo htmlspecialchars($payment_method); ?></p>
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
                        <?php foreach ($cart as $item) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                <td>Rp. <?php echo number_format($item['product_price']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>Rp. <?php echo number_format($item['product_price'] * $item['quantity']); ?></td>
                            </tr>
                        <?php } ?>
                        <?php if ($shipping_cost > 0) { ?>
                            <tr>
                                <td colspan="3"><strong>Biaya Pengiriman</strong></td>
                                <td>Rp. <?php echo number_format($shipping_cost); ?></td>
                            </tr>
                        <?php } ?>
                        <tr class="struk-total">
                            <td colspan="3"><strong>Total Keseluruhan</strong></td>
                            <td>Rp. <?php echo number_format($total); ?></td>
                        </tr>
                    </tbody>
                </table>
                <div style="text-align: center;">
                    <button class="btn-print" onclick="window.print()">Print Struk</button>
                    <a href="data-pembelian.php" class="btn-home">Kembali ke Data Pembelian</a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
<?php
session_start();
include 'db.php';

$message = '';
$order_details = null;

if (isset($_POST['track'])) {
    $order_id = trim($_POST['order_id']);

    if (!empty($order_id)) {
        // Query to get all purchases with the order_id
        $query = "SELECT p.*, pr.product_name FROM tb_purchase p LEFT JOIN tb_product pr ON p.product_id = pr.product_id WHERE p.order_id = '$order_id' ORDER BY p.purchase_date DESC";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $order_details = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $order_details[] = $row;
            }
        } else {
            $message = 'ID Pesanan tidak ditemukan.';
        }
    } else {
        $message = 'Silakan masukkan ID Pesanan.';
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pelacakan Pesanan - WarKalcer</title>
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
                <li><a href="produk.php"><i class="fas fa-box"></i> Produk</a></li>
                <li><a href="keranjang.php"><i class="fas fa-shopping-cart"></i> Keranjang</a></li>
                <li><a href="pelacakan.php"><i class="fas fa-truck"></i> Pelacakan</a></li>
                <li><a href="history.php"><i class="fas fa-history"></i> Riwayat Belanja</a></li>
            </ul>
        </div>
    </header>

    <!-- content -->
    <div class="section">
        <div class="container">
            <h3>Pelacakan Pesanan</h3>
            <div class="box">
                <form action="" method="POST">
                    <input type="text" name="order_id" placeholder="Masukkan ID Pesanan" class="input-control" required>
                    <input type="submit" name="track" value="Lacak Pesanan" class="btn">
                </form>
                <?php if ($message) { ?>
                    <p><?php echo $message; ?></p>
                <?php } ?>
                <?php if ($order_details) { ?>
                    <h4>Detail Pesanan</h4>
                    <p><strong>ID Pesanan:</strong> <?php echo htmlspecialchars($order_details[0]['order_id']); ?></p>
                    <p><strong>Nama Pembeli:</strong> <?php echo htmlspecialchars($order_details[0]['purchase_name']); ?></p>
                    <p><strong>Alamat:</strong> <?php echo htmlspecialchars($order_details[0]['purchase_address']); ?></p>
                    <p><strong>Metode Pembayaran:</strong> <?php echo htmlspecialchars($order_details[0]['purchase_method']); ?></p>
                    <p><strong>Tanggal Pesanan:</strong> <?php echo htmlspecialchars($order_details[0]['purchase_date']); ?></p>
                    <table border="1" cellspacing="0" class="table">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order_details as $item) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                    <td>Rp. <?php echo number_format($item['purchase_price']); ?></td>
                                    <td><?php echo $item['purchase_quantity']; ?></td>
                                    <td><?php
                                        $status = $item['purchase_status'];
                                        if ($status == 0) {
                                            echo 'Belum Dikirim';
                                        } elseif ($status == 1) {
                                            echo 'Dalam Pengiriman';
                                        } elseif ($status == 2) {
                                            echo 'Diterima';
                                        } else {
                                            echo 'Status Tidak Diketahui';
                                        }
                                        ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- footer -->
    <div class="footer">
        <div class="container">
            <small>Copyright &copy; 2025 - WarKalcer.</small>
        </div>
    </div>
</body>

</html>
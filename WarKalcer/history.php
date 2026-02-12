<?php
session_start();
include 'db.php';

$message = '';
$orders = [];

if (isset($_POST['view_history'])) {
    $name = trim($_POST['name']);

    if (!empty($name)) {
        // Query to get all purchases with the name
        $query = "SELECT p.*, pr.product_name FROM tb_purchase p LEFT JOIN tb_product pr ON p.product_id = pr.product_id WHERE p.purchase_name = '$name' ORDER BY p.purchase_date DESC";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $orders = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $order_id = $row['order_id'];
                if (!isset($orders[$order_id])) {
                    $orders[$order_id] = [
                        'order_id' => $order_id,
                        'purchase_date' => $row['purchase_date'],
                        'items' => [],
                        'total' => 0
                    ];
                }
                $orders[$order_id]['items'][] = $row;
                $orders[$order_id]['total'] += $row['purchase_price'] * $row['purchase_quantity'];
            }
        } else {
            $message = 'Tidak ada riwayat pembelian ditemukan untuk nama tersebut.';
        }
    } else {
        $message = 'Silakan masukkan nama Anda.';
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Belanja - WarKalcer</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <!-- header -->
    <header>
        <div class="container">
            <h1><a href="index.php"><i class="fas fa-store"></i> WarKalcer</a></h1>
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
            <h3>Riwayat Belanja</h3>
            <div class="box">
                <form action="" method="POST">
                    <input type="text" name="name" placeholder="Masukkan Nama Anda" class="input-control" required>
                    <input type="submit" name="view_history" value="Lihat Riwayat" class="btn">
                </form>
                <?php if ($message) { ?>
                    <p><?php echo $message; ?></p>
                <?php } ?>
                <?php if ($orders) { ?>
                    <table border="1" cellspacing="0" class="table">
                        <thead>
                            <tr>
                                <th>ID Pesanan</th>
                                <th>Tanggal</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order) { ?>
                                <?php $first = true; ?>
                                <?php foreach ($order['items'] as $item) { ?>
                                    <tr>
                                        <?php if ($first) { ?>
                                            <td rowspan="<?php echo count($order['items']) + 1; ?>"><?php echo htmlspecialchars($order['order_id']); ?></td>
                                            <td rowspan="<?php echo count($order['items']) + 1; ?>"><?php echo htmlspecialchars($order['purchase_date']); ?></td>
                                        <?php $first = false;
                                        } ?>
                                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                        <td>Rp. <?php echo number_format($item['purchase_price']); ?></td>
                                        <td><?php echo $item['purchase_quantity']; ?></td>
                                        <td>Rp. <?php echo number_format($item['purchase_price'] * $item['purchase_quantity']); ?></td>
                                    </tr>
                                <?php } ?>
                                <tr>
                                    <td colspan="4"><strong>Total Pesanan</strong></td>
                                    <td>Rp. <?php echo number_format($order['total']); ?></td>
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
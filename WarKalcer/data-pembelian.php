<?php
session_start();
include 'db.php';
if ($_SESSION['status_login'] != true) {
    echo '<script>window.location="login.php"</script>';
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pembelian - Bukawarung</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

    <!-- content -->
    <div class="section">
        <div class="container purchase-data">
            <div class="box">
                <form method="GET" action="data-pembelian.php" style="margin-bottom: 20px;">
                    <label for="status">Filter Status:</label>
                    <select name="status" id="status">
                        <option value="" <?php if (!isset($_GET['status']) || $_GET['status'] === "") echo 'selected'; ?>>Semua</option>
                        <option value="0" <?php if (isset($_GET['status']) && $_GET['status'] == "0") echo 'selected'; ?>>Belum Dikirim</option>
                        <option value="1" <?php if (isset($_GET['status']) && $_GET['status'] == "1") echo 'selected'; ?>>Dalam Pengiriman</option>
                        <option value="2" <?php if (isset($_GET['status']) && $_GET['status'] == "2") echo 'selected'; ?>>Diterima</option>
                    </select>
                    <button type="submit" class="btn">Filter</button>
                </form>
                <table border="1" cellspacing="0" class="table">
                    <thead>
                        <tr>
                            <th width="60px">No</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Nama Pembeli</th>
                            <th>Alamat</th>
                            <th>Metode</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th width="150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = "SELECT * FROM tb_purchase LEFT JOIN tb_product USING (product_id)";
                        if (isset($_GET['status']) && $_GET['status'] !== "") {
                            $status = mysqli_real_escape_string($conn, $_GET['status']);
                            $query .= " WHERE purchase_status = '$status'";
                        }
                        $query .= " ORDER BY purchase_id DESC";
                        $purchase = mysqli_query($conn, $query);
                        if (mysqli_num_rows($purchase) > 0) {
                            while ($row = mysqli_fetch_array($purchase)) {
                        ?>
                                <tr>
                                    <td><?php echo $no++ ?></td>
                                    <td><?php echo $row['product_name'] ?></td>
                                    <td>Rp. <?php echo number_format($row['purchase_price']) ?></td>
                                    <td><?php echo $row['purchase_quantity'] ?></td>
                                    <td><?php echo $row['purchase_name'] ?></td>
                                    <td><?php echo $row['purchase_address'] ?></td>
                                    <td><?php echo $row['purchase_method'] ?></td>
                                    <td><?php echo $row['purchase_date'] ?></td>
                                    <td><?php echo ($row['purchase_status'] == 0) ? 'Belum Dikirim' : (($row['purchase_status'] == 1) ? 'Dalam Pengiriman' : 'Diterima'); ?></td>
                                    <td>
                                        <button class="btn" onclick="window.location.href='edit-pembelian.php?id=<?php echo $row['purchase_id'] ?>'">Edit</button> <button class="btn-delete" onclick="if(confirm('Yakin ingin hapus ?')) window.location.href='proses-hapus.php?id_purchase=<?php echo $row['purchase_id'] ?>'">Hapus</button> <button class="btn" onclick="window.location.href='struk-admin.php?order_id=<?php echo $row['order_id'] ?>'">Lihat Struk</button>
                                    </td>
                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td colspan="10">Tidak ada data</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- footer -->
    <footer>
        <div class="container">
            <small>Copyright &copy; 2025 - WarKalcer.</small>
        </div>
    </footer>
</body>

</html>
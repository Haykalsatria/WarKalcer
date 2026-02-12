<?php
session_start();
include 'db.php';
if ($_SESSION['status_login'] != true) {
    echo '<script>window.location="login.php"</script>';
}

$purchase = mysqli_query($conn, "SELECT * FROM tb_purchase LEFT JOIN tb_product USING (product_id) WHERE purchase_id = '" . $_GET['id'] . "' ");
if (mysqli_num_rows($purchase) == 0) {
    echo '<script>window.location="data-pembelian.php"</script>';
}
$p = mysqli_fetch_object($purchase);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Data Pembelian - WarKalcer</title>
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
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="profil.php">Profil</a></li>
                <li><a href="data-kategori.php">Data Kategori</a></li>
                <li><a href="data-produk.php">Data Produk</a></li>
                <li><a href="data-pembelian.php">Data Pembelian</a></li>
                <li><a href="keluar.php">Keluar</a></li>
            </ul>
        </div>
    </header>

    <!-- content -->
    <div class="section">
        <div class="container">
            <h3>Edit Data Pembelian</h3>
            <div class="box">
                <form action="" method="POST">
                    <input type="text" class="input-control" placeholder="Nama Pembeli" value="<?php echo $p->purchase_name ?>" readonly>
                    <input type="text" class="input-control" placeholder="Nama Produk" value="<?php echo $p->product_name ?>" readonly>
                    <input type="text" class="input-control" placeholder="Harga" value="<?php echo $p->purchase_price ?>" readonly>
                    <input type="text" class="input-control" placeholder="Jumlah" value="<?php echo $p->purchase_quantity ?>" readonly>
                    <textarea class="input-control" placeholder="Alamat" readonly><?php echo $p->purchase_address ?></textarea><br>
                    <select class="input-control" disabled>
                        <option value="">--Pilih Metode Pembayaran--</option>
                        <option value="COD" <?php echo ($p->purchase_method == 'COD') ? 'selected' : ''; ?>>COD</option>
                        <option value="Transfer" <?php echo ($p->purchase_method == 'Transfer') ? 'selected' : ''; ?>>Transfer</option>
                    </select>
                    <select class="input-control" name="status">
                        <option value="">--Pilih Status Pengiriman--</option>
                        <option value="0" <?php echo ($p->purchase_status == 0) ? 'selected' : ''; ?>>Belum Dikirim</option>
                        <option value="1" <?php echo ($p->purchase_status == 1) ? 'selected' : ''; ?>>Dalam Pengiriman</option>
                        <option value="2" <?php echo ($p->purchase_status == 2) ? 'selected' : ''; ?>>Diterima</option>
                    </select>
                    <input type="submit" name="submit" value="Submit" class="btn">
                </form>
                <?php
                if (isset($_POST['submit'])) {
                    $status = $_POST['status'];

                    // Validasi: Pastikan nama pembeli dan nama produk tidak sama
                    if ($p->purchase_name == $p->product_name) {
                        echo '<script>alert("Nama pembeli dan nama produk tidak boleh sama!")</script>';
                    } else {
                        $update = mysqli_query($conn, "UPDATE tb_purchase SET
                                                purchase_status = '" . $status . "'
                                                WHERE purchase_id = '" . $p->purchase_id . "' ");
                        if ($update) {
                            echo '<script>alert("Ubah data berhasil")</script>';
                            echo '<script>window.location="data-pembelian.php"</script>';
                        } else {
                            echo 'gagal ' . mysqli_error($conn);
                        }
                    }
                }
                ?>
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
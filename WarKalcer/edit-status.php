<?php
session_start();
include 'db.php';
if ($_SESSION['status_login'] != true) {
    echo '<script>window.location="login.php"</script>';
}

$purchase = mysqli_query($conn, "SELECT * FROM tb_purchase WHERE purchase_id = '" . $_GET['id'] . "' ");
$p = mysqli_fetch_object($purchase);

if (isset($_POST['ubah_status'])) {
    $status = $_POST['status'];
    $update = mysqli_query($conn, "UPDATE tb_purchase SET purchase_status = '" . $status . "' WHERE purchase_id = '" . $p->purchase_id . "' ");
    if ($update) {
        echo '<script>alert("Status berhasil diubah")</script>';
        echo '<script>window.location="data-pembelian.php"</script>';
    } else {
        echo 'gagal' . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ubah Status Pembelian - WarKalcer</title>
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
        <div class="container">
            <h3>Ubah Status Pembelian</h3>
            <div class="box">
                <form action="" method="POST">
                    <select name="status" class="input-control" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="0" <?php echo ($p->purchase_status == 0) ? 'selected' : ''; ?>>Pending</option>
                        <option value="1" <?php echo ($p->purchase_status == 1) ? 'selected' : ''; ?>>Selesai</option>
                    </select>
                    <input type="submit" name="ubah_status" value="Ubah Status" class="btn">
                </form>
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
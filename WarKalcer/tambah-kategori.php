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
	<title>WarKalcer</title>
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
			<div class="box">
				<form action="" method="POST">
					<input type="text" name="nama" placeholder="Nama Kategori" class="input-control" required>
					<input type="submit" name="submit" value="Submit" class="btn">
				</form>
				<?php
				if (isset($_POST['submit'])) {

					$nama = ucwords($_POST['nama']);

					$insert = mysqli_query($conn, "INSERT INTO tb_category VALUES (
											null,
											'" . $nama . "',
											'fas fa-tag') ");
					if ($insert) {
						echo '<script>alert("Tambah data berhasil")</script>';
						echo '<script>window.location="data-kategori.php"</script>';
					} else {
						echo 'gagal ' . mysqli_error($conn);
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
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
	<title>Bukawarung</title>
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
				<button class="btn" onclick="window.location.href='tambah-produk.php'">Tambah Data</button>
				<table border="1" cellspacing="0" class="table">
					<thead>
						<tr>
							<th width="60px">No</th>
							<th>Kategori</th>
							<th>Nama Produk</th>
							<th>Harga</th>
							<th>Gambar</th>
							<th>Status</th>
							<th width="150px">Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						$produk = mysqli_query($conn, "SELECT * FROM tb_product LEFT JOIN tb_category USING (category_id) ORDER BY product_id DESC");
						if (mysqli_num_rows($produk) > 0) {
							while ($row = mysqli_fetch_array($produk)) {
						?>
								<tr>
									<td><?php echo $no++ ?></td>
									<td><?php echo $row['category_name'] ?></td>
									<td><?php echo $row['product_name'] ?></td>
									<td>Rp. <?php echo number_format($row['product_price']) ?></td>
									<td><a href="produk/<?php echo $row['product_image'] ?>" target="_blank"> <img src="produk/<?php echo $row['product_image'] ?>" width="50px"> </a></td>
									<td><?php echo ($row['product_status'] == 0) ? 'Tidak Aktif' : 'Aktif'; ?></td>
									<td>
										<button class="btn" onclick="window.location.href='edit-produk.php?id=<?php echo $row['product_id'] ?>'">Edit</button> <button class="btn-delete" onclick="if(confirm('Yakin ingin hapus ?')) window.location.href='proses-hapus.php?idp=<?php echo $row['product_id'] ?>'">Hapus</button>
									</td>
								</tr>
							<?php }
						} else { ?>
							<tr>
								<td colspan="7">Tidak ada data</td>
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
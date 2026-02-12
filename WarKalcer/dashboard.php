<?php
session_start();
if ($_SESSION['status_login'] != true) {
	echo '<script>window.location="login.php"</script>';
}
include 'db.php';

// Query for Total Orders
$query_total_orders = mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_purchase");
$row_total_orders = mysqli_fetch_assoc($query_total_orders);
$total_orders = $row_total_orders['total'];

// Query for Total Revenue
$query_total_revenue = mysqli_query($conn, "SELECT SUM(purchase_price * purchase_quantity) as revenue FROM tb_purchase");
$row_total_revenue = mysqli_fetch_assoc($query_total_revenue);
$total_revenue = $row_total_revenue['revenue'] ? $row_total_revenue['revenue'] : 0;

// Query for Pending Orders
$query_pending_orders = mysqli_query($conn, "SELECT COUNT(*) as pending FROM tb_purchase WHERE purchase_status = 0");
$row_pending_orders = mysqli_fetch_assoc($query_pending_orders);
$pending_orders = $row_pending_orders['pending'];

// Query for Recent Purchases (today)
$query_recent_purchases = mysqli_query($conn, "SELECT COUNT(*) as recent FROM tb_purchase WHERE DATE(purchase_date) = CURDATE()");
$row_recent_purchases = mysqli_fetch_assoc($query_recent_purchases);
$recent_purchases = $row_recent_purchases['recent'];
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
				<h4>Selamat Datang <?php echo (isset($_SESSION['a_global']) && $_SESSION['a_global'] != null) ? $_SESSION['a_global']->admin_name : 'Guest' ?> di Toko Online</h4>
			</div>

			<!-- Stat Cards -->
			<div class="box box-stat">
				<div class="stat-cards">
					<div class="stat-card">
						<h4>Total Orders</h4>
						<p><?php echo $total_orders; ?></p>
					</div>
					<div class="stat-card">
						<h4>Total Revenue</h4>
						<p>Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></p>
					</div>
					<div class="stat-card">
						<h4>Pending Orders</h4>
						<p><?php echo $pending_orders; ?></p>
					</div>
					<div class="stat-card">
						<h4>Recent Purchase</h4>
						<p><?php echo $recent_purchases; ?></p>
					</div>
				</div>
			</div>

			<!-- Statistics Table -->
			<div class="box">
				<h4>Statistik Produk per Kategori</h4>
				<table border="1" cellspacing="0" class="table">
					<thead>
						<tr>
							<th>Kategori</th>
							<th>Jumlah Produk</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$query = mysqli_query($conn, "SELECT c.category_name, COUNT(p.product_id) as jumlah FROM tb_category c LEFT JOIN tb_product p ON c.category_id = p.category_id GROUP BY c.category_id");
						while ($row = mysqli_fetch_array($query)) {
						?>
							<tr>
								<td><?php echo $row['category_name'] ?></td>
								<td><?php echo $row['jumlah'] ?></td>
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
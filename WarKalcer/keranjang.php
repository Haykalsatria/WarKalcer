<?php
session_start();
include 'db.php';

// Handle adding to cart
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $produk = mysqli_query($conn, "SELECT * FROM tb_product WHERE product_id = '$product_id'");
    if (mysqli_num_rows($produk) > 0) {
        $p = mysqli_fetch_object($produk);
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        // Check if product already in cart
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['product_id'] == $product_id) {
                $item['quantity'] += 1;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $_SESSION['cart'][] = [
                'product_id' => $p->product_id,
                'product_name' => $p->product_name,
                'product_price' => $p->product_price,
                'quantity' => 1
            ];
        }
    }
    header('Location: keranjang.php');
    exit();
}

// Handle checkout now
if (isset($_GET['action']) && $_GET['action'] == 'checkout' && isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $produk = mysqli_query($conn, "SELECT * FROM tb_product WHERE product_id = '$product_id'");
    if (mysqli_num_rows($produk) > 0) {
        $p = mysqli_fetch_object($produk);
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        // Add to cart
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['product_id'] == $product_id) {
                $item['quantity'] += 1;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $_SESSION['cart'][] = [
                'product_id' => $p->product_id,
                'product_name' => $p->product_name,
                'product_price' => $p->product_price,
                'quantity' => 1
            ];
        }
    }
    header('Location: checkout.php');
    exit();
}

$kontak = mysqli_query($conn, "SELECT admin_telp, admin_email, admin_address FROM tb_admin WHERE admin_id = 1");
$a = mysqli_fetch_object($kontak);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang - Bukawarung</title>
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

    <!-- cart -->
    <div class="section">
        <div class="container">
            <div class="box">
                <h3>Keranjang Belanja</h3>
                <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) { ?>
                    <form action="proses-update-keranjang.php" method="POST">
                        <?php
                        $total = 0;
                        foreach ($_SESSION['cart'] as $key => $item) {
                            $subtotal = $item['product_price'] * $item['quantity'];
                            $total += $subtotal;
                        ?>
                            <div class="cart-item">
                                <div class="cart-item-details">
                                    <div class="cart-item-name"><?php echo $item['product_name'] ?></div>
                                    <div class="cart-item-price">Rp. <?php echo number_format($item['product_price']) ?></div>
                                    <div class="cart-item-quantity">
                                        <label>Jumlah:</label>
                                        <input type="number" name="quantity[]" value="<?php echo $item['quantity'] ?>" min="1">
                                    </div>
                                    <div class="cart-item-total">Subtotal: Rp. <?php echo number_format($subtotal) ?></div>
                                </div>
                                <div class="cart-item-actions">
                                    <button type="button" class="btn-delete" onclick="if(confirm('Apakah Anda yakin ingin menghapus item ini?')) window.location.href='proses-hapus.php?key=<?php echo $key ?>'">Hapus</button>
                                </div>
                            </div>
                        <?php } ?>
                        <div class="cart-update">
                            <input type="submit" name="update_quantities" value="Update Quantities" class="btn">
                        </div>
                    </form>
                    <div class="cart-total">
                        <h3>Total Belanja</h3>
                        <p>Rp. <?php echo number_format($total) ?></p>
                        <button class="btn-checkout" onclick="window.location.href='checkout.php'">Checkout</button>
                    </div>
                <?php } else { ?>
                    <div class="empty-cart">
                        <p>Keranjang kosong. <a href="produk.php">Belanja sekarang</a></p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>


</body>

</html>
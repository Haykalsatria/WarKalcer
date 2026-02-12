<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_quantities'])) {
    if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        $quantities = $_POST['quantity'];
        foreach ($quantities as $key => $qty) {
            $qty = intval($qty);
            if ($qty < 1) {
                $qty = 1; // Minimum quantity is 1
            }
            if (isset($_SESSION['cart'][$key])) {
                $_SESSION['cart'][$key]['quantity'] = $qty;
            }
        }
    }
}

$redirect = isset($_POST['from']) && $_POST['from'] == 'checkout' ? 'checkout.php' : 'keranjang.php';
header('Location: ' . $redirect);
exit();

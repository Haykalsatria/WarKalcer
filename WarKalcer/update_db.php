<?php
include 'db.php';

// Check if order_id column exists
$result = mysqli_query($conn, "SHOW COLUMNS FROM tb_purchase LIKE 'order_id'");
if (mysqli_num_rows($result) == 0) {
    $query = "ALTER TABLE tb_purchase ADD COLUMN order_id VARCHAR(50) AFTER purchase_id";
    mysqli_query($conn, $query);
}

// Check if shipping_method column exists
$result = mysqli_query($conn, "SHOW COLUMNS FROM tb_purchase LIKE 'shipping_method'");
if (mysqli_num_rows($result) == 0) {
    $query = "ALTER TABLE tb_purchase ADD COLUMN shipping_method VARCHAR(50) AFTER purchase_address";
    mysqli_query($conn, $query);
}

// Check if shipping_cost column exists
$result = mysqli_query($conn, "SHOW COLUMNS FROM tb_purchase LIKE 'shipping_cost'");
if (mysqli_num_rows($result) == 0) {
    $query = "ALTER TABLE tb_purchase ADD COLUMN shipping_cost INT(11) AFTER shipping_method";
    mysqli_query($conn, $query);
}

// Check if purchase_quantity column exists
$result = mysqli_query($conn, "SHOW COLUMNS FROM tb_purchase LIKE 'purchase_quantity'");
if (mysqli_num_rows($result) == 0) {
    $query = "ALTER TABLE tb_purchase ADD COLUMN purchase_quantity INT(11) NOT NULL DEFAULT 1 AFTER purchase_price";
    mysqli_query($conn, $query);
}

// Check if purchase_method column exists
$result = mysqli_query($conn, "SHOW COLUMNS FROM tb_purchase LIKE 'purchase_method'");
if (mysqli_num_rows($result) == 0) {
    $query = "ALTER TABLE tb_purchase ADD COLUMN purchase_method VARCHAR(50) AFTER shipping_cost";
    mysqli_query($conn, $query);
}

// Check if purchase_date column exists
$result = mysqli_query($conn, "SHOW COLUMNS FROM tb_purchase LIKE 'purchase_date'");
if (mysqli_num_rows($result) == 0) {
    $query = "ALTER TABLE tb_purchase ADD COLUMN purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER purchase_method";
    mysqli_query($conn, $query);
}

// Check if product_id is PRIMARY KEY
$result = mysqli_query($conn, "SHOW INDEX FROM tb_product WHERE Key_name = 'PRIMARY' AND Column_name = 'product_id'");
if (mysqli_num_rows($result) == 0) {
    $query = "ALTER TABLE tb_product ADD PRIMARY KEY (product_id)";
    mysqli_query($conn, $query);
}

// Check if product_id is AUTO_INCREMENT
$result = mysqli_query($conn, "SHOW COLUMNS FROM tb_product LIKE 'product_id'");
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    if (strpos(strtolower($row['Extra']), 'auto_increment') === false) {
        $query = "ALTER TABLE tb_product MODIFY product_id INT(11) NOT NULL AUTO_INCREMENT";
        mysqli_query($conn, $query);
    }
}

// Check if purchase_id is PRIMARY KEY
$result = mysqli_query($conn, "SHOW INDEX FROM tb_purchase WHERE Key_name = 'PRIMARY' AND Column_name = 'purchase_id'");
if (mysqli_num_rows($result) == 0) {
    $query = "ALTER TABLE tb_purchase ADD PRIMARY KEY (purchase_id)";
    mysqli_query($conn, $query);
}

// Check if purchase_id is AUTO_INCREMENT
$result = mysqli_query($conn, "SHOW COLUMNS FROM tb_purchase LIKE 'purchase_id'");
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    if (strpos(strtolower($row['Extra']), 'auto_increment') === false) {
        $query = "ALTER TABLE tb_purchase MODIFY purchase_id INT(11) NOT NULL AUTO_INCREMENT";
        mysqli_query($conn, $query);
    }
}

echo "Database updated successfully.";

// Check if category_icon column exists
$result = mysqli_query($conn, "SHOW COLUMNS FROM tb_category LIKE 'category_icon'");
if (mysqli_num_rows($result) == 0) {
    $query = "ALTER TABLE tb_category ADD COLUMN category_icon VARCHAR(50) NOT NULL DEFAULT 'fas fa-tag'";
    mysqli_query($conn, $query);
}

// Update category icons
$query = "UPDATE tb_category SET category_icon = 'fas fa-laptop' WHERE category_name = 'Laptop'";
mysqli_query($conn, $query);

$query = "UPDATE tb_category SET category_icon = 'fas fa-mobile-alt' WHERE category_name = 'Handphone'";
mysqli_query($conn, $query);

$query = "UPDATE tb_category SET category_icon = 'fas fa-tablet-alt' WHERE category_name = 'Tablet'";
mysqli_query($conn, $query);

echo "Category icons updated successfully.";

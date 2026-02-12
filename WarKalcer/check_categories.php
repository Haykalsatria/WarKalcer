<?php
include 'db.php';

// Check if table exists
$result = mysqli_query($conn, "SHOW TABLES LIKE 'tb_category'");
if (mysqli_num_rows($result) == 0) {
    echo "Table tb_category does not exist.";
    exit;
}

echo "Table tb_category exists.<br>";

$kategori = mysqli_query($conn, "SELECT * FROM tb_category ORDER BY category_id DESC");
if (!$kategori) {
    echo "Query failed: " . mysqli_error($conn);
    exit;
}

$num_rows = mysqli_num_rows($kategori);
echo "Number of categories: $num_rows<br>";

if ($num_rows > 0) {
    while ($k = mysqli_fetch_array($kategori)) {
        echo "ID: " . $k['category_id'] . " - Name: " . $k['category_name'] . " - Icon: " . (isset($k['category_icon']) ? $k['category_icon'] : 'N/A') . "<br>";
    }
} else {
    echo "No categories found.";
}

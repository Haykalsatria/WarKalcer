<?php
include 'db.php';

$query = "SELECT category_name, category_icon FROM tb_category";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "Category: " . $row['category_name'] . " - Icon: " . $row['category_icon'] . "<br>";
    }
} else {
    echo "No categories found.";
}

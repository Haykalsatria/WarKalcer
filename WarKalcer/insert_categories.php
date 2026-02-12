<?php
include 'db.php';

// Check if categories exist
$kategori = mysqli_query($conn, "SELECT * FROM tb_category");
if (mysqli_num_rows($kategori) == 0) {
    // Insert default categories
    $insert_queries = [
        "INSERT INTO tb_category (category_name, category_icon) VALUES ('Laptop', 'fas fa-laptop')",
        "INSERT INTO tb_category (category_name, category_icon) VALUES ('Handphone', 'fas fa-mobile-alt')",
        "INSERT INTO tb_category (category_name, category_icon) VALUES ('Tablet', 'fas fa-tablet-alt')"
    ];

    foreach ($insert_queries as $query) {
        mysqli_query($conn, $query);
    }

    echo "Kategori berhasil ditambahkan.";
} else {
    echo "Kategori sudah ada.";
}

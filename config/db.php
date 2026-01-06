<?php
try {
    // Kết nối đến XAMPP (User: root, Pass: rỗng)
    $conn = new PDO("mysql:host=localhost;dbname=laptop_shop;charset=utf8", "root", "");

    // Cài đặt chế độ báo lỗi để dễ sửa
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Nếu lỗi thì hiện thông báo
    echo "Lỗi kết nối: " . $e->getMessage();
}

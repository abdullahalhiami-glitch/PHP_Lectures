<?php
$host = "localhost";
$dbname = "store_db";
$username = "root";
$password = "";

$pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo->exec("USE $dbname");

// التأكد من وجود الجداول الأساسية تلقائياً
$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    account_type VARCHAR(20) NOT NULL DEFAULT 'enduser'
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    product_price DECIMAL(10, 2) NOT NULL,
    discount_coupon DECIMAL(10, 2) NOT NULL DEFAULT 0,
    remaining_amount DECIMAL(10, 2) NOT NULL,
    product_image VARCHAR(255) DEFAULT NULL
)");

// التأكد من وجود حساب المدير الافتراضي إذا لم يوجد أي مدير
$adminCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE account_type = 'admin'")->fetchColumn();
if ($adminCount === 0) {
    $checkDefault = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
    $checkDefault->execute(["Abdullah"]);
    if (!$checkDefault->fetch(PDO::FETCH_ASSOC)) {
        $insertDefault = $pdo->prepare("INSERT INTO users (username, password, account_type) VALUES (?, ?, ?)");
        $insertDefault->execute(["Abdullah", "123456", "admin"]);
    }
}


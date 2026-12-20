<?php
$host = "localhost";
// $dbname = "school_db";
$dbname = "mytestdb";
$username = "root";
$password = "";

// الطريقة الحديثة (PDO) مع إعدادات آمنة
$pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password,
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);

// // الطريقة الكائنية
// $conn = new mysqli($host, $username, $password, $dbname);
// $conn->set_charset("utf8mb4");


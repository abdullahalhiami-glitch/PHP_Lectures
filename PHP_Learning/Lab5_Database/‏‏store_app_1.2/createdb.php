<?php
include "db.php";

// إنشاء مجلد الصور إذا لم يكن موجوداً
if (!is_dir("uploads")) {
    mkdir("uploads", 0777, true);
}

// جدول المستخدمين
$sqlUsersTable = "CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    account_type VARCHAR(20) NOT NULL DEFAULT 'enduser'
)";
$pdo->exec($sqlUsersTable);

// جدول المنتجات
$sqlProductsTable = "CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    product_price DECIMAL(10, 2) NOT NULL,
    discount_coupon DECIMAL(10, 2) NOT NULL DEFAULT 0,
    remaining_amount DECIMAL(10, 2) NOT NULL,
    product_image VARCHAR(255) DEFAULT NULL
)";
$pdo->exec($sqlProductsTable);

// إضافة حساب المدير الافتراضي Abdullah
$checkStmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
$checkStmt->execute(["Abdullah"]);
$existingAdmin = $checkStmt->fetch(PDO::FETCH_ASSOC);

$adminAdded = false;
if (!$existingAdmin) {
    $insertAdmin = $pdo->prepare("INSERT INTO users (username, password, account_type) VALUES (?, ?, ?)");
    $insertAdmin->execute(["Abdullah", "123456", "admin"]);
    $adminAdded = true;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تهيئة قاعدة البيانات</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">
    <div class="auth-card">
        <div class="auth-header">
            <div class="brand-badge">✓</div>
            <h2>تم تهيئة قاعدة البيانات بنجاح</h2>
            <p class="subtitle">تم إنشاء قاعدة البيانات والجداول المطلوبة بنجاح</p>
        </div>

        <div class="setup-list">
            <div class="setup-item">تم إنشاء جدول <strong>users</strong> بنجاح.</div>
            <div class="setup-item">تم إنشاء جدول <strong>products</strong> بنجاح.</div>
            <?php if ($adminAdded == true) { ?>
                <div class="setup-item">تم إضافة حساب المدير الافتراضي: <strong>Abdullah</strong></div>
            <?php } else { ?>
                <div class="setup-item">حساب المدير الافتراضي <strong>Abdullah</strong> موجود مسبقاً.</div>
            <?php } ?>
        </div>

        <a href="auth_page.php" class="btn btn-primary btn-full">الانتقال إلى صفحة تسجيل الدخول</a>
    </div>
</body>
</html>

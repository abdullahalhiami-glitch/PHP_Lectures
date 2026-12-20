<?php
session_start();
include "db.php";

// التحقق من تسجيل الدخول وصلاحية المدير
if (!isset($_SESSION["username"])) {
    header("Location: auth_page.php");
    exit;
}

if (!isset($_SESSION["account_type"]) || $_SESSION["account_type"] != "admin") {
    header("Location: store_products.php");
    exit;
}

// إحصائيات سريعة للوحة التحكم
$productsCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$usersCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$adminsCount = $pdo->query("SELECT COUNT(*) FROM users WHERE account_type = 'admin'")->fetchColumn();
$endusersCount = $pdo->query("SELECT COUNT(*) FROM users WHERE account_type = 'enduser'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-layout">
    <?php include "sidebar.php"; ?>

    <main class="main-content">
        <div class="page-header">
            <div>
                <h1>لوحة التحكم الرئيسية</h1>
                <p>إدارة المنتجات والمستخدمين بسهولة</p>
            </div>
            <a href="store_products.php" class="btn btn-secondary">معاينة واجهة المحل</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">إجمالي المنتجات</div>
                <div class="stat-value"><?php echo $productsCount; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">إجمالي المستخدمين</div>
                <div class="stat-value"><?php echo $usersCount; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">حسابات المديرين (admin)</div>
                <div class="stat-value"><?php echo $adminsCount; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">المستخدمون (enduser)</div>
                <div class="stat-value"><?php echo $endusersCount; ?></div>
            </div>
        </div>

        <div class="panel">
            <h2 class="panel-title">العمليات السريعة</h2>
            <div class="quick-actions">
                <a href="add_product.php" class="quick-card">
                    <h3>واجهة إضافة منتج</h3>
                    <p>إضافة منتج جديد مع السعر وكوبون الخصم والصورة</p>
                </a>
                <a href="products.php" class="quick-card">
                    <h3>واجهة المنتجات</h3>
                    <p>عرض جميع المنتجات مع إمكانية التعديل والحذف</p>
                </a>
                <a href="manage_users.php" class="quick-card">
                    <h3>إدارة المستخدمين</h3>
                    <p>إنشاء حسابات جديدة وتحديد نوع الحساب (admin / enduser)</p>
                </a>
            </div>
        </div>
    </main>
</div>

</body>
</html>

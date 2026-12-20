<?php
// شريط لوحة التحكم الجانبي - يظهر للمدير فقط
$current_page = basename($_SERVER["PHP_SELF"]);
$current_user = isset($_SESSION["username"]) ? $_SESSION["username"] : "";
?>
<aside class="sidebar">
    <div class="sidebar-top">
        <h2><a href="dashboard.php" style="color: inherit; text-decoration: none;">لوحة التحكم</a></h2>

        <div class="admin-profile">
            <span>مرحباً بك (مدير النظام)</span>
            <strong><?php echo htmlspecialchars($current_user); ?></strong>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-btn <?php if ($current_page == 'dashboard.php') { echo 'active'; } ?>">
                الرئيسية (لوحة التحكم)
            </a>
            <a href="add_product.php" class="nav-btn <?php if ($current_page == 'add_product.php') { echo 'active'; } ?>">
                انقر لإضافة منتج
            </a>
            <a href="manage_users.php" class="nav-btn <?php if ($current_page == 'manage_users.php') { echo 'active'; } ?>">
                انقر لإدارة المستخدمين
            </a>
            <a href="products.php" class="nav-btn <?php if ($current_page == 'products.php' || $current_page == 'edit_product.php') { echo 'active'; } ?>">
                انقر لعرض المنتجات
            </a>
        </nav>
    </div>

    <div class="sidebar-bottom">
        <a href="auth_page.php?logout=1" class="nav-btn nav-btn-logout">تسجيل خروج</a>
    </div>
</aside>

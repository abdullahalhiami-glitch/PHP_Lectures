<?php
session_start();
include "db.php";

// التحقق من تسجيل الدخول
if (!isset($_SESSION["username"])) {
    header("Location: auth_page.php");
    exit;
}

$current_user = $_SESSION["username"];
$is_admin = (isset($_SESSION["account_type"]) && $_SESSION["account_type"] == "admin");

// البحث أو عرض جميع منتجات المحل
$search_name = "";
if (isset($_GET["search_name"]) && trim($_GET["search_name"]) != "") {
    $search_name = trim($_GET["search_name"]);
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_name LIKE ? ORDER BY product_id ASC");
    $stmt->execute(["%" . $search_name . "%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY product_id ASC");
}

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($products);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>واجهة عرض منتجات المحل</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="store-header">
        <h1>واجهة عرض منتجات المحل</h1>
        <div class="store-user-bar">
            <span>مرحباً: <strong><?php echo htmlspecialchars($current_user); ?></strong></span>
            <?php if ($is_admin == true) { ?>
                <a href="dashboard.php" class="btn btn-secondary btn-sm">العودة للوحة التحكم</a>
            <?php } ?>
            <a href="auth_page.php?logout=1" class="btn btn-danger btn-sm">تسجيل خروج</a>
        </div>
    </header>

    <main class="store-container">
        <div class="panel">
            <div class="page-header" style="margin-bottom: 18px;">
                <div>
                    <h2 style="font-size: 20px;">المنتجات المتوفرة</h2>
                    <p>عرض أسعار المنتجات وكوبونات الخصم والمبلغ المتبقي</p>
                </div>

                <form method="GET" action="store_products.php" class="search-bar" style="margin-bottom: 0;">
                    <input type="text" name="search_name" class="form-control" placeholder="ابحث عن منتج..." value="<?php echo htmlspecialchars($search_name); ?>">
                    <button type="submit" class="btn btn-primary">بحث</button>
                    <?php if ($search_name != "") { ?>
                        <a href="store_products.php" class="btn btn-secondary">الكل</a>
                    <?php } ?>
                </form>
            </div>

            <div class="table-wrapper">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>اسم المنتج</th>
                            <th>سعر المنتج</th>
                            <th>كوبون الخصم</th>
                            <th>المبلغ المتبقي</th>
                            <th>صورة المنتج</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($count > 0) {
                            for ($i = 0; $i < $count; $i++) {
                                $p_name = $products[$i]["product_name"];
                                $p_price = (float) $products[$i]["product_price"];
                                $p_discount = (float) $products[$i]["discount_coupon"];
                                $p_remaining = (float) $products[$i]["remaining_amount"];
                                $p_image = $products[$i]["product_image"];
                        ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($p_name); ?></strong></td>
                                    <td><?php echo $p_price; ?></td>
                                    <td><?php echo $p_discount; ?></td>
                                    <td><strong><?php echo $p_remaining; ?></strong></td>
                                    <td>
                                        <?php if (!empty($p_image) && file_exists($p_image)) { ?>
                                            <img class="table-thumb" src="<?php echo htmlspecialchars($p_image); ?>" alt="<?php echo htmlspecialchars($p_name); ?>">
                                        <?php } else { ?>
                                            <span class="no-img-badge">لا توجد صورة</span>
                                        <?php } ?>
                                    </td>
                                </tr>
                        <?php } } else { ?>
                            <tr>
                                <td colspan="5">لا توجد منتجات مضافة في المحل حالياً</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>

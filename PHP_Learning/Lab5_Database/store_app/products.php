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

// حذف منتج
if (isset($_GET["delete_id"])) {
    $del_id = intval($_GET["delete_id"]);
    if ($del_id > 0) {
        $imgStmt = $pdo->prepare("SELECT product_image FROM products WHERE product_id = ?");
        $imgStmt->execute([$del_id]);
        $rowImg = $imgStmt->fetch(PDO::FETCH_ASSOC);

        if ($rowImg && !empty($rowImg["product_image"]) && file_exists($rowImg["product_image"])) {
            unlink($rowImg["product_image"]);
        }

        $delStmt = $pdo->prepare("DELETE FROM products WHERE product_id = ?");
        $delStmt->execute([$del_id]);
    }

    header("Location: products.php");
    exit;
}

// البحث بالاسم أو عرض جميع المنتجات
$search_name = "";
if (isset($_GET["search_name"]) && trim($_GET["search_name"]) != "") {
    $search_name = trim($_GET["search_name"]);
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_name LIKE ? ORDER BY product_id DESC");
    $stmt->execute(["%" . $search_name . "%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY product_id DESC");
}

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($products);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>واجهة المنتجات</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-layout">
    <?php include "sidebar.php"; ?>

    <main class="main-content">
        <div class="page-header">
            <div>
                <h1>واجهة المنتجات</h1>
                <p>إدارة المنتجات المعروضة (تعديل أو حذف)</p>
            </div>
            <a href="add_product.php" class="btn btn-success">+ إضافة منتج جديد</a>
        </div>

        <form method="GET" action="products.php" class="search-bar">
            <input type="text" name="search_name" class="form-control" placeholder="ابحث باسم المنتج..." value="<?php echo htmlspecialchars($search_name); ?>">
            <button type="submit" class="btn btn-primary">بحث</button>
            <?php if ($search_name != "") { ?>
                <a href="products.php" class="btn btn-secondary">عرض الكل</a>
            <?php } ?>
        </form>

        <?php if ($count > 0) { ?>
            <div class="products-grid">
                <?php for ($i = 0; $i < $count; $i++) {
                    $p_id = $products[$i]["product_id"];
                    $p_name = $products[$i]["product_name"];
                    $p_price = (float) $products[$i]["product_price"];
                    $p_discount = (float) $products[$i]["discount_coupon"];
                    $p_remaining = (float) $products[$i]["remaining_amount"];
                    $p_image = $products[$i]["product_image"];
                ?>
                    <div class="product-card">
                        <div class="product-card-img">
                            <?php if (!empty($p_image) && file_exists($p_image)) { ?>
                                <img src="<?php echo htmlspecialchars($p_image); ?>" alt="<?php echo htmlspecialchars($p_name); ?>">
                            <?php } else { ?>
                                <span>صورة المنتج</span>
                            <?php } ?>
                        </div>

                        <div class="product-card-body">
                            <div class="product-info-row highlight">
                                <span>اسم المنتج</span>
                                <strong><?php echo htmlspecialchars($p_name); ?></strong>
                            </div>
                            <div class="product-info-row">
                                <span>سعر المنتج</span>
                                <strong><?php echo $p_price; ?></strong>
                            </div>
                            <div class="product-info-row">
                                <span>كوبون الخصم</span>
                                <strong><?php echo $p_discount; ?></strong>
                            </div>
                            <div class="product-info-row">
                                <span>المبلغ المتبقي</span>
                                <strong><?php echo $p_remaining; ?></strong>
                            </div>
                        </div>

                        <div class="product-card-actions">
                            <a href="edit_product.php?edit_id=<?php echo $p_id; ?>" class="btn btn-warning btn-sm">تعديل</a>
                            <a href="products.php?delete_id=<?php echo $p_id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟');">حذف</a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="empty-state">
                <h3>لا توجد منتجات حالياً</h3>
                <p style="margin: 8px 0 18px 0;">ابدأ بإضافة أول منتج من واجهة إضافة منتج</p>
                <a href="add_product.php" class="btn btn-success">إضافة منتج</a>
            </div>
        <?php } ?>
    </main>
</div>

</body>
</html>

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

$msg = "";
$edit_id = 0;

if (isset($_GET["edit_id"])) {
    $edit_id = intval($_GET["edit_id"]);
} elseif (isset($_POST["edit_id"])) {
    $edit_id = intval($_POST["edit_id"]);
}

if ($edit_id <= 0) {
    header("Location: products.php");
    exit;
}

// جلب بيانات المنتج الحالي
$stmtEdit = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
$stmtEdit->execute([$edit_id]);
$rowEdit = $stmtEdit->fetch(PDO::FETCH_ASSOC);

if (!$rowEdit) {
    header("Location: products.php");
    exit;
}

$product_name = $rowEdit["product_name"];
$product_price = (float) $rowEdit["product_price"];
$discount_coupon = (float) $rowEdit["discount_coupon"];
$remaining_amount = (float) $rowEdit["remaining_amount"];
$product_image = $rowEdit["product_image"];

// تحديث البيانات عند إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = isset($_POST["product_name"]) ? trim($_POST["product_name"]) : "";
    $product_price = isset($_POST["product_price"]) ? trim($_POST["product_price"]) : "";
    $discount_coupon = isset($_POST["discount_coupon"]) ? trim($_POST["discount_coupon"]) : "0";
    $remaining_amount = isset($_POST["remaining_amount"]) ? trim($_POST["remaining_amount"]) : "";

    if ($product_name != "" && is_numeric($product_price) && is_numeric($discount_coupon)) {
        $price_val = floatval($product_price);
        $discount_val = floatval($discount_coupon);

        if ($price_val < 0 || $discount_val < 0) {
            $msg = "يجب أن يكون السعر وكوبون الخصم قيماً موجبة";
        } else {
            $remaining_val = ($remaining_amount !== "" && is_numeric($remaining_amount))
                ? max(0, floatval($remaining_amount))
                : max(0, $price_val - $discount_val);

            $new_image_path = $product_image;

            // إذا تم رفع صورة جديدة
            if (isset($_FILES["product_image"]) && $_FILES["product_image"]["error"] != UPLOAD_ERR_NO_FILE) {
                if ($_FILES["product_image"]["error"] === UPLOAD_ERR_OK) {
                    if (!is_dir("uploads")) {
                        mkdir("uploads", 0777, true);
                    }

                    $original_name = basename($_FILES["product_image"]["name"]);
                    $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
                    $allowed = ["jpg", "jpeg", "png", "gif", "webp"];

                    if (in_array($ext, $allowed)) {
                        $new_name = "product_" . time() . "_" . rand(100, 999) . "." . $ext;
                        $target_path = "uploads/" . $new_name;
                        if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_path)) {
                            if (!empty($product_image) && file_exists($product_image)) {
                                unlink($product_image);
                            }
                            $new_image_path = $target_path;
                        } else {
                            $msg = "تعذر حفظ الصورة المرفوعة";
                        }
                    } else {
                        $msg = "صيغة الصورة غير مدعومة (المسموح: jpg, jpeg, png, gif, webp)";
                    }
                } else {
                    $msg = "حدث خطأ أثناء رفع الصورة، يرجى المحاولة بصورة أصغر";
                }
            }

            if ($msg == "") {
                $updateSql = "UPDATE products
                              SET product_name = ?,
                                  product_price = ?,
                                  discount_coupon = ?,
                                  remaining_amount = ?,
                                  product_image = ?
                              WHERE product_id = ?";
                $stmtUpdate = $pdo->prepare($updateSql);
                $stmtUpdate->execute([$product_name, $price_val, $discount_val, $remaining_val, $new_image_path, $edit_id]);

                // عند النقر على تحديث يتم تحديث البيانات في واجهة المنتجات
                header("Location: products.php");
                exit;
            }
        }
    } else {
        $msg = "يرجى تعبئة الحقول المطلوبة بقيم صحيحة";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>واجهة تعديل المنتجات</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-layout">
    <?php include "sidebar.php"; ?>

    <main class="main-content">
        <div class="page-header">
            <div>
                <h1>واجهة تعديل المنتجات</h1>
                <p>تعديل بيانات المنتج وتحديثها في واجهة المنتجات</p>
            </div>
            <a href="products.php" class="btn btn-secondary">العودة للمنتجات</a>
        </div>

        <div class="panel panel-narrow">
            <?php if ($msg != "") { ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($msg); ?></div>
            <?php } ?>

            <form method="POST" action="edit_product.php?edit_id=<?php echo $edit_id; ?>" enctype="multipart/form-data">
                <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?>">

                <div class="form-group">
                    <label for="product_name">اسم المنتج</label>
                    <input type="text" id="product_name" name="product_name" class="form-control" value="<?php echo htmlspecialchars($product_name); ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="product_price">سعر المنتج</label>
                        <input type="number" step="any" min="0" id="product_price" name="product_price" class="form-control" value="<?php echo $product_price; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="discount_coupon">كوبون الخصم</label>
                        <input type="number" step="any" min="0" id="discount_coupon" name="discount_coupon" class="form-control" value="<?php echo $discount_coupon; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="remaining_amount">المبلغ المتبقي</label>
                    <input type="number" step="any" min="0" id="remaining_amount" name="remaining_amount" class="form-control" value="<?php echo $remaining_amount; ?>" required>
                </div>

                <div class="form-group">
                    <label for="product_image">صورة المنتج (اختياري عند التعديل)</label>
                    <input type="file" id="product_image" name="product_image" class="form-control" accept="image/*">
                    <div class="image-preview-box" id="previewBox" <?php if (empty($product_image) || !file_exists($product_image)) { echo 'style="display: none;"'; } ?>>
                        <img id="previewImg" src="<?php echo (!empty($product_image) && file_exists($product_image)) ? htmlspecialchars($product_image) : ''; ?>" alt="صورة المنتج">
                        <span class="subtitle">صورة المنتج الحالية / الجديدة</span>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success">تحديث</button>
                    <a href="products.php" class="btn btn-secondary">إلغاء</a>
                </div>
            </form>
        </div>
    </main>
</div>

<script>
    const priceInput = document.getElementById("product_price");
    const discountInput = document.getElementById("discount_coupon");
    const remainingInput = document.getElementById("remaining_amount");
    const imageInput = document.getElementById("product_image");
    const previewBox = document.getElementById("previewBox");
    const previewImg = document.getElementById("previewImg");

    function updateRemaining() {
        const price = parseFloat(priceInput.value) || 0;
        const discount = parseFloat(discountInput.value) || 0;
        remainingInput.value = Math.max(0, price - discount);
    }

    priceInput.addEventListener("input", updateRemaining);
    discountInput.addEventListener("input", updateRemaining);

    imageInput.addEventListener("change", function () {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewBox.style.display = "flex";
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
</script>

</body>
</html>

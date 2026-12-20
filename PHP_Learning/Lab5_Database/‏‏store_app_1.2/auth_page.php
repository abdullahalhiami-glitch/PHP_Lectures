<?php
session_start();
include "db.php";

// تسجيل الخروج
if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();
    header("Location: auth_page.php");
    exit;
}

// في حال كان المستخدم مسجلاً للدخول مسبقاً
if (isset($_SESSION["username"]) && isset($_SESSION["account_type"])) {
    if ($_SESSION["account_type"] == "admin") {
        header("Location: dashboard.php");
        exit;
    } else {
        header("Location: store_products.php");
        exit;
    }
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username != "" && $password != "") {
        $loginStmt = $pdo->prepare("SELECT user_id, username, password, account_type FROM users WHERE username = ? AND password = ?");
        $loginStmt->execute([$username, $password]);
        $userRow = $loginStmt->fetch(PDO::FETCH_ASSOC);

        if ($userRow) {
            $_SESSION["user_id"] = $userRow["user_id"];
            $_SESSION["username"] = $userRow["username"];
            $_SESSION["account_type"] = $userRow["account_type"];

            if ($userRow["account_type"] == "admin") {
                header("Location: dashboard.php");
                exit;
            } else {
                header("Location: store_products.php");
                exit;
            }
        } else {
            $msg = "اسم المستخدم أو كلمة السر غير صحيحة";
        }
    } else {
        $msg = "يرجى تعبئة جميع الحقول";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - نظام إدارة المتجر</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

    <div class="auth-card">
        <div class="auth-header">
            <div class="brand-badge">🛒</div>
            <h2>تسجيل الدخول</h2>
            <p class="subtitle">مرحباً بك في نظام إدارة منتجات المتجر</p>
        </div>

        <?php if ($msg != "") { ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($msg); ?></div>
        <?php } ?>

        <form method="POST" action="auth_page.php">
            <div class="form-group">
                <label for="username">اسم المستخدم</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="أدخل اسم المستخدم" required>
            </div>

            <div class="form-group">
                <label for="password">كلمة السر</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="أدخل كلمة السر" required>
            </div>

            <button type="submit" class="btn btn-primary btn-full">تسجيل دخول</button>
        </form>
    </div>

</body>
</html>

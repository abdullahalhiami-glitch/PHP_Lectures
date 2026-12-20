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
$msg_type = "";
$new_username = "";
$account_type = "admin";

if (isset($_GET["deleted"])) {
    $msg = "تم حذف المستخدم بنجاح";
    $msg_type = "success";
}

// حذف مستخدم (باستثناء المدير الافتراضي Abdullah والمستخدم الحالي)
if (isset($_GET["delete_id"])) {
    $del_id = intval($_GET["delete_id"]);
    $checkDel = $pdo->prepare("SELECT username FROM users WHERE user_id = ?");
    $checkDel->execute([$del_id]);
    $targetUser = $checkDel->fetch(PDO::FETCH_ASSOC);

    if ($targetUser && $targetUser["username"] != "Abdullah" && $targetUser["username"] != $_SESSION["username"]) {
        $delStmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
        $delStmt->execute([$del_id]);
        header("Location: manage_users.php?deleted=1");
        exit;
    }
    header("Location: manage_users.php");
    exit;
}

// إضافة مستخدم جديد
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $new_password = isset($_POST["password"]) ? trim($_POST["password"]) : "";
    $account_type = isset($_POST["account_type"]) ? $_POST["account_type"] : "";

    if ($new_username != "" && $new_password != "" && ($account_type == "admin" || $account_type == "enduser")) {
        $checkStmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
        $checkStmt->execute([$new_username]);
        $foundUser = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if ($foundUser) {
            $msg = "اسم المستخدم مستخدم مسبقاً، اختر اسماً آخر";
            $msg_type = "error";
        } else {
            $insertUser = $pdo->prepare("INSERT INTO users (username, password, account_type) VALUES (?, ?, ?)");
            $insertUser->execute([$new_username, $new_password, $account_type]);
            $msg = "تم إنشاء الحساب بنجاح";
            $msg_type = "success";
            $new_username = "";
            $account_type = "admin";
        }
    } else {
        $msg = "يرجى تعبئة جميع الحقول بشكل صحيح";
        $msg_type = "error";
    }
}

// عرض جميع المستخدمين
$stmt = $pdo->query("SELECT user_id, username, account_type FROM users ORDER BY user_id ASC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($users);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المستخدمين</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-layout">
    <?php include "sidebar.php"; ?>

    <main class="main-content">
        <div class="page-header">
            <div>
                <h1>إدارة المستخدمين</h1>
                <p>إنشاء حسابات جديدة وتحديد صلاحية الدخول (admin أو enduser)</p>
            </div>
        </div>

        <div class="panel panel-narrow">
            <h2 class="panel-title">إضافة مستخدم جديد</h2>

            <?php if ($msg != "") { ?>
                <div class="alert <?php echo ($msg_type == 'success') ? 'alert-success' : 'alert-error'; ?>">
                    <?php echo htmlspecialchars($msg); ?>
                </div>
            <?php } ?>

            <form method="POST" action="manage_users.php">
                <div class="form-group">
                    <label for="username">اسم المستخدم</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="أدخل اسم المستخدم" value="<?php echo htmlspecialchars($new_username); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">كلمة السر</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="أدخل كلمة السر" required>
                </div>

                <div class="form-group">
                    <label for="account_type">نوع الحساب</label>
                    <select id="account_type" name="account_type" class="form-control" required>
                        <option value="admin" <?php echo ($account_type == "admin") ? "selected" : ""; ?>>admin (مدير - يتوجه إلى لوحة التحكم)</option>
                        <option value="enduser" <?php echo ($account_type == "enduser") ? "selected" : ""; ?>>enduser (مستخدم - يتوجه إلى واجهة عرض منتجات المحل فقط)</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success">حفظ</button>
                </div>
            </form>
        </div>

        <div class="panel">
            <h2 class="panel-title">قائمة المستخدمين المسجلين</h2>
            <div class="table-wrapper">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>الرقم</th>
                            <th>اسم المستخدم</th>
                            <th>نوع الحساب</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php for ($i = 0; $i < $count; $i++) {
                            $u_id = $users[$i]["user_id"];
                            $u_name = $users[$i]["username"];
                            $u_type = $users[$i]["account_type"];
                        ?>
                            <tr>
                                <td><?php echo $u_id; ?></td>
                                <td><strong><?php echo htmlspecialchars($u_name); ?></strong></td>
                                <td>
                                    <span class="role-badge <?php echo ($u_type == 'admin') ? 'role-admin' : 'role-enduser'; ?>">
                                        <?php echo htmlspecialchars($u_type); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($u_name != "Abdullah" && $u_name != $_SESSION["username"]) { ?>
                                        <a href="manage_users.php?delete_id=<?php echo $u_id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');">حذف</a>
                                    <?php } else { ?>
                                        <span class="subtitle">حساب محمي</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

</body>
</html>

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
$msg_type = "error";
$active_tab = (isset($_GET["mode"]) && $_GET["mode"] === "register") ? "register" : "login";
$entered_username = isset($_GET["username"]) ? trim($_GET["username"]) : "";
$suggest_register = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action_type = isset($_POST["action_type"]) ? $_POST["action_type"] : "login";
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $password = isset($_POST["password"]) ? trim($_POST["password"]) : "";
    $entered_username = $username;

    if ($action_type === "register") {
        $active_tab = "register";
        $confirm_password = isset($_POST["confirm_password"]) ? trim($_POST["confirm_password"]) : "";

        if ($username === "" || $password === "" || $confirm_password === "") {
            $msg = "يرجى تعبئة جميع الحقول";
        } elseif ($password !== $confirm_password) {
            $msg = "كلمة السر وتأكيد كلمة السر غير متطابقتين";
        } elseif (strlen($password) < 4) {
            $msg = "يجب أن تتكون كلمة السر من 4 أحرف على الأقل";
        } else {
            $checkStmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
            $checkStmt->execute([$username]);
            $foundUser = $checkStmt->fetch(PDO::FETCH_ASSOC);

            if ($foundUser) {
                $msg = "اسم المستخدم مستخدم مسبقاً، اختر اسماً آخر أو قم بتسجيل الدخول";
            } else {
                $insertUser = $pdo->prepare("INSERT INTO users (username, password, account_type) VALUES (?, ?, 'enduser')");
                $insertUser->execute([$username, $password]);

                $_SESSION["user_id"] = $pdo->lastInsertId();
                $_SESSION["username"] = $username;
                $_SESSION["account_type"] = "enduser";

                header("Location: store_products.php");
                exit;
            }
        }
    } else {
        $active_tab = "login";

        if ($username !== "" && $password !== "") {
            $userStmt = $pdo->prepare("SELECT user_id, username, password, account_type FROM users WHERE username = ?");
            $userStmt->execute([$username]);
            $userRow = $userStmt->fetch(PDO::FETCH_ASSOC);

            if (!$userRow) {
                $msg = "هذا المستخدم غير مسجل في النظام، يمكنك إنشاء حساب جديد الآن";
                $suggest_register = true;
            } elseif ($userRow["password"] === $password) {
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
                $msg = "كلمة السر غير صحيحة";
            }
        } else {
            $msg = "يرجى تعبئة جميع الحقول";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($active_tab === "register") ? "إنشاء حساب جديد" : "تسجيل الدخول"; ?> - نظام إدارة المتجر</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

    <div class="auth-card">
        <div class="auth-header">
            <div class="brand-badge">🛒</div>
            <h2 id="authTitle"><?php echo ($active_tab === "register") ? "إنشاء حساب جديد" : "تسجيل الدخول"; ?></h2>
            <p class="subtitle">مرحباً بك في نظام إدارة منتجات المتجر</p>
        </div>

        <div class="auth-tabs" role="tablist">
            <button type="button" id="tabLogin" class="auth-tab <?php echo ($active_tab === "login") ? "active" : ""; ?>" onclick="switchAuthTab('login')">
                تسجيل الدخول
            </button>
            <button type="button" id="tabRegister" class="auth-tab <?php echo ($active_tab === "register") ? "active" : ""; ?>" onclick="switchAuthTab('register')">
                إنشاء حساب
            </button>
        </div>

        <?php if ($msg !== "") { ?>
            <div class="alert <?php echo ($msg_type === 'success') ? 'alert-success' : 'alert-error'; ?>">
                <div><?php echo htmlspecialchars($msg); ?></div>
                <?php if ($suggest_register) { ?>
                    <div class="alert-action">
                        <a href="auth_page.php?mode=register&username=<?php echo urlencode($entered_username); ?>" class="btn btn-success btn-sm">
                            إنشاء حساب جديد بهذا الاسم
                        </a>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>

        <!-- نموذج تسجيل الدخول -->
        <form method="POST" action="auth_page.php" id="loginForm" class="<?php echo ($active_tab === "login") ? "" : "hidden-form"; ?>">
            <input type="hidden" name="action_type" value="login">

            <div class="form-group">
                <label for="login_username">اسم المستخدم</label>
                <input type="text" id="login_username" name="username" class="form-control" placeholder="أدخل اسم المستخدم" value="<?php echo ($active_tab === "login") ? htmlspecialchars($entered_username) : ""; ?>" required>
            </div>

            <div class="form-group">
                <label for="login_password">كلمة السر</label>
                <input type="password" id="login_password" name="password" class="form-control" placeholder="أدخل كلمة السر" required>
            </div>

            <button type="submit" class="btn btn-primary btn-full">تسجيل دخول</button>

            <div class="auth-switch">
                مستخدم جديد وليس لديك حساب؟
                <a href="auth_page.php?mode=register" onclick="switchAuthTab('register'); return false;">إنشاء حساب جديد</a>
            </div>
        </form>

        <!-- نموذج إنشاء حساب جديد -->
        <form method="POST" action="auth_page.php" id="registerForm" class="<?php echo ($active_tab === "register") ? "" : "hidden-form"; ?>">
            <input type="hidden" name="action_type" value="register">

            <div class="form-group">
                <label for="reg_username">اسم المستخدم</label>
                <input type="text" id="reg_username" name="username" class="form-control" placeholder="اختر اسم مستخدم جديد" value="<?php echo ($active_tab === "register") ? htmlspecialchars($entered_username) : ""; ?>" required>
            </div>

            <div class="form-group">
                <label for="reg_password">كلمة السر</label>
                <input type="password" id="reg_password" name="password" class="form-control" placeholder="أدخل كلمة السر (4 أحرف على الأقل)" minlength="4" required>
            </div>

            <div class="form-group">
                <label for="reg_confirm_password">تأكيد كلمة السر</label>
                <input type="password" id="reg_confirm_password" name="confirm_password" class="form-control" placeholder="أعد إدخال كلمة السر" minlength="4" required>
            </div>

            <button type="submit" class="btn btn-success btn-full">إنشاء حساب</button>

            <div class="auth-switch">
                لديك حساب بالفعل؟
                <a href="auth_page.php?mode=login" onclick="switchAuthTab('login'); return false;">تسجيل الدخول</a>
            </div>
        </form>
    </div>

    <script>
        function switchAuthTab(mode) {
            const loginForm = document.getElementById("loginForm");
            const registerForm = document.getElementById("registerForm");
            const tabLogin = document.getElementById("tabLogin");
            const tabRegister = document.getElementById("tabRegister");
            const authTitle = document.getElementById("authTitle");

            if (mode === "register") {
                loginForm.classList.add("hidden-form");
                registerForm.classList.remove("hidden-form");
                tabLogin.classList.remove("active");
                tabRegister.classList.add("active");
                authTitle.textContent = "إنشاء حساب جديد";
            } else {
                registerForm.classList.add("hidden-form");
                loginForm.classList.remove("hidden-form");
                tabRegister.classList.remove("active");
                tabLogin.classList.add("active");
                authTitle.textContent = "تسجيل الدخول";
            }
        }
    </script>

</body>
</html>

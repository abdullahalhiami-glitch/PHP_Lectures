<?php
session_start();
require_once "db.php";

/**
 * تنظيف النص لمنع ثغرات XSS عند العرض
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * التحقق من صحة جميع بيانات الطالب قبل الإضافة إلى قاعدة البيانات
 */
function validateStudentInput(array $input): array
{
    $errors = [];
    $clean = [
        'std_name'   => trim((string)($input['std_name'] ?? '')),
        'std_age'    => trim((string)($input['std_age'] ?? '')),
        'statuss'    => trim((string)($input['statuss'] ?? '1')),
        'std_degree' => trim((string)($input['std_degree'] ?? '')),
    ];

    // 1. التحقق من اسم الطالب (إلزامي، 2 إلى 30 حرفاً حسب عمود varchar(30)، حروف عربية أو إنجليزية فقط)
    $nameLen = mb_strlen($clean['std_name'], 'UTF-8');
    if ($clean['std_name'] === '') {
        $errors['std_name'] = 'يرجى إدخال اسم الطالب.';
    } elseif ($nameLen < 2 || $nameLen > 30) {
        $errors['std_name'] = 'يجب أن يكون اسم الطالب بين 2 و 30 حرفاً.';
    } elseif (!preg_match('/^[\p{Arabic}a-zA-Z\s\-\.\']+$/u', $clean['std_name'])) {
        $errors['std_name'] = 'اسم الطالب يجب أن يحتوي على حروف ومسافات فقط (بدون أرقام أو رموز غريبة).';
    }

    // 2. التحقق من عمر الطالب (عدد صحيح بين 5 و 100)
    $ageVal = filter_var($clean['std_age'], FILTER_VALIDATE_INT);
    if ($clean['std_age'] === '' || $ageVal === false) {
        $errors['std_age'] = 'يرجى إدخال عمر صحيح (أرقام صحيحة فقط).';
    } elseif ($ageVal < 5 || $ageVal > 100) {
        $errors['std_age'] = 'يجب أن يكون عمر الطالب بين 5 و 100 سنة.';
    } else {
        $clean['std_age_int'] = $ageVal;
    }

    // 3. التحقق من حالة الطالب (0 = راسب، 1 = ناجح)
    if ($clean['statuss'] !== '0' && $clean['statuss'] !== '1') {
        $errors['statuss'] = 'قيمة حالة الطالب غير صالحة.';
    } else {
        $clean['statuss_int'] = (int)$clean['statuss'];
    }

    // 4. التحقق من درجة الطالب (رقم بين 0 و 100)
    if ($clean['std_degree'] === '' || !is_numeric($clean['std_degree'])) {
        $errors['std_degree'] = 'يرجى إدخال درجة رقمية صالحة.';
    } else {
        $degreeVal = (float)$clean['std_degree'];
        if ($degreeVal < 0 || $degreeVal > 100) {
            $errors['std_degree'] = 'يجب أن تكون درجة الطالب بين 0 و 100.';
        } else {
            $clean['std_degree_float'] = round($degreeVal, 2);
        }
    }

    return ['errors' => $errors, 'data' => $clean];
}

/**
 * التحقق من صحة صورة الطالب (إلزامية، نوع صورة حقيقي، وحجم أقصى 2 ميجابايت)
 */
function validateStudentPhoto(?array $file): array
{
    if ($file === null || !isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['error' => 'يرجى اختيار صورة للطالب.', 'ext' => null];
    }

    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        return ['error' => 'حجم الصورة كبير جداً. الحد الأقصى المسموح هو 2 ميجابايت.', 'ext' => null];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['error' => 'حدث خطأ أثناء رفع الصورة. يرجى المحاولة مرة أخرى.', 'ext' => null];
    }

    $maxBytes = 2 * 1024 * 1024; // 2 MB
    if (($file['size'] ?? 0) <= 0 || $file['size'] > $maxBytes) {
        return ['error' => 'يجب أن يكون حجم الصورة أقل من 2 ميجابايت.', 'ext' => null];
    }

    $tmpPath = $file['tmp_name'] ?? '';
    if ($tmpPath === '' || !is_file($tmpPath)) {
        return ['error' => 'ملف الصورة المؤقت غير صالح.', 'ext' => null];
    }

    $mime = null;
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo !== false) {
            $mime = finfo_file($finfo, $tmpPath);
            finfo_close($finfo);
        }
    }
    if (!$mime && function_exists('getimagesize')) {
        $imgInfo = @getimagesize($tmpPath);
        if ($imgInfo !== false && isset($imgInfo['mime'])) {
            $mime = $imgInfo['mime'];
        }
    }

    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    if (!isset($allowedMimes[$mime])) {
        return ['error' => 'صيغة الصورة غير مدعومة. الصيغ المسموحة: JPG, PNG, WEBP, GIF.', 'ext' => null];
    }

    return ['error' => null, 'ext' => $allowedMimes[$mime]];
}

/**
 * حفظ صورة الطالب داخل مجلد uploads/students باسم فريد وآمن
 */
function saveStudentPhoto(array $file, string $ext): ?string
{
    $relativeDir = 'uploads/students';
    $absoluteDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'students';

    if (!is_dir($absoluteDir) && !mkdir($absoluteDir, 0755, true)) {
        return null;
    }

    $fileName = 'student_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $targetPath = $absoluteDir . DIRECTORY_SEPARATOR . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        return null;
    }

    return $relativeDir . '/' . $fileName;
}

/**
 * التحقق من وجود ملف صورة الطالب على الخادم قبل عرضه
 */
function getStudentPhotoUrl(?string $photoPath): ?string
{
    if ($photoPath === null || trim($photoPath) === '') {
        return null;
    }
    $normalized = str_replace('\\', '/', trim($photoPath));
    if (strpos($normalized, 'uploads/students/') !== 0 || strpos($normalized, '..') !== false) {
        return null;
    }
    $fullPath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalized);
    return is_file($fullPath) ? $normalized : null;
}

/**
 * استخراج الأحرف الأولى من اسم الطالب للأفاتار داخل البطاقة
 */
function getStudentInitials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY);
    if (!$parts) {
        return 'ط';
    }
    if (count($parts) === 1) {
        return mb_strtoupper(mb_substr($parts[0], 0, 2, 'UTF-8'), 'UTF-8');
    }
    $first = mb_substr($parts[0], 0, 1, 'UTF-8');
    $second = mb_substr($parts[1], 0, 1, 'UTF-8');
    return mb_strtoupper($first . ' ' . $second, 'UTF-8');
}

/**
 * حساب التقدير ولون شريط الدرجة
 */
function getGradeMeta(float $degree, int $status): array
{
    $outOfRange = ($degree < 0 || $degree > 100);
    $clampedPercent = max(0, min(100, $degree));

    if ($outOfRange) {
        return [
            'label'   => 'درجة غير قياسية',
            'bar'     => 'warn',
            'percent' => $clampedPercent,
        ];
    }
    if ($status === 0 || $degree < 50) {
        return [
            'label'   => 'راسب',
            'bar'     => 'fail',
            'percent' => $clampedPercent,
        ];
    }
    if ($degree >= 90) {
        $label = 'ممتاز';
    } elseif ($degree >= 80) {
        $label = 'جيد جداً';
    } elseif ($degree >= 65) {
        $label = 'جيد';
    } else {
        $label = 'مقبول';
    }

    return [
        'label'   => $label,
        'bar'     => 'pass',
        'percent' => $clampedPercent,
    ];
}

/**
 * اختيار تدرج لوني متناسق لصورة الطالب الرمزية
 */
function getAvatarGradient(int $id): string
{
    $palettes = [
        'linear-gradient(135deg, #2563eb, #1e40af)',
        'linear-gradient(135deg, #0d9488, #0f766e)',
        'linear-gradient(135deg, #7c3aed, #5b21b6)',
        'linear-gradient(135deg, #db2777, #9d174d)',
        'linear-gradient(135deg, #ea580c, #c2410c)',
        'linear-gradient(135deg, #0284c7, #0369a1)',
    ];
    return $palettes[abs($id) % count($palettes)];
}

/**
 * بناء بطاقة هوية الطالب (Student ID Card) التي تحتوي على جميع بياناته
 */
function renderStudentIdCard(array $student, bool $isNew = false): string
{
    $id       = (int)$student['Student_ID'];
    $name     = (string)$student['Student_Name'];
    $age      = (int)$student['Student_Age'];
    $status   = (int)$student['Student_Status'];
    $degree   = (float)$student['Student_Degree'];
    $photoUrl = getStudentPhotoUrl($student['Student_Photo'] ?? null);

    $formattedId = '#' . str_pad((string)$id, 4, '0', STR_PAD_LEFT);
    $initials    = getStudentInitials($name);
    $gradient    = getAvatarGradient($id);
    $grade       = getGradeMeta($degree, $status);

    $isPass      = ($status === 1);
    $statusText  = $isPass ? 'ناجح' : 'راسب';
    $statusClass = $isPass ? 'pass' : 'fail';

    $isAdult     = ($age >= 18);
    $ageCategory = $isAdult ? '18+ (بالغ)' : 'أصغر من 18';
    $ageBadge    = $isAdult ? 'badge-adult' : 'badge-minor';

    $degreeDisplay = rtrim(rtrim(number_format($degree, 2, '.', ''), '0'), '.');
    $newClass      = $isNew ? ' is-new' : '';
    $newRibbon     = $isNew ? '<span class="new-ribbon">تمت الإضافة الآن</span>' : '';

    // توليد خطوط باركود زخرفية فريدة حسب رقم الطالب
    $barcodeBars = '';
    $seed = $id * 37 + 13;
    for ($b = 0; $b < 18; $b++) {
        $width = (($seed + $b * 7) % 3) + 1;
        $barcodeBars .= '<span style="width:' . $width . 'px"></span>';
    }

    $searchData = e(mb_strtolower($name . ' ' . $id . ' ' . $statusText, 'UTF-8'));

    ob_start();
    ?>
    <article
        id="student-card-<?php echo $id; ?>"
        class="id-card<?php echo $newClass; ?>"
        data-status="<?php echo $status; ?>"
        data-search="<?php echo $searchData; ?>"
    >
        <div class="id-card-header">
            <div>
                <span class="school-title">بطاقة هوية طالب</span>
                <span class="school-sub">STUDENT ID CARD</span>
            </div>
            <?php echo $newRibbon; ?>
            <span class="id-number-chip"><?php echo e($formattedId); ?></span>
        </div>

        <div class="id-card-avatar-wrap">
            <div class="id-avatar" style="background: <?php echo $gradient; ?>;">
                <?php if ($photoUrl !== null): ?>
                    <img src="<?php echo e($photoUrl); ?>" alt="صورة الطالب <?php echo e($name); ?>" class="id-avatar-img">
                <?php else: ?>
                    <?php echo e($initials); ?>
                <?php endif; ?>
                <span class="status-dot <?php echo $statusClass; ?>" title="<?php echo $statusText; ?>"></span>
            </div>
        </div>

        <div class="id-card-body">
            <div class="student-name-block">
                <h3><?php echo e($name); ?></h3>
                <span class="student-role">طالب مسجل في النظام</span>
            </div>

            <div class="info-list">
                <div class="info-row">
                    <span class="info-label">رقم الطالب (ID)</span>
                    <span class="info-value" dir="ltr"><?php echo e($formattedId); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">العمر (Age)</span>
                    <span class="info-value">
                        <?php echo $age; ?> سنة
                        <span class="badge <?php echo $ageBadge; ?>"><?php echo $ageCategory; ?></span>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">الحالة (Status)</span>
                    <span class="badge badge-<?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                </div>
            </div>

            <div class="degree-block">
                <div class="degree-header">
                    <span>الدرجة: <strong><?php echo e($degreeDisplay); ?> / 100</strong></span>
                    <span class="badge badge-<?php echo $grade['bar'] === 'warn' ? 'minor' : $statusClass; ?>">
                        <?php echo e($grade['label']); ?>
                    </span>
                </div>
                <div class="degree-bar" title="<?php echo e($degreeDisplay); ?>%">
                    <div class="degree-fill <?php echo $grade['bar']; ?>" style="width: <?php echo $grade['percent']; ?>%;"></div>
                </div>
            </div>
        </div>

        <div class="id-card-footer">
            <div class="barcode" aria-hidden="true"><?php echo $barcodeBars; ?></div>
            <button type="button" class="btn-print-card" onclick="printSingleCard(<?php echo $id; ?>)">
                طباعة البطاقة
            </button>
        </div>
    </article>
    <?php
    return ob_get_clean();
}

// متغيرات النموذج ورسائل الحالة
$errors = [];
$old = [
    'std_name'   => '',
    'std_age'    => '',
    'statuss'    => '1',
    'std_degree' => '',
];

// معالجة إرسال النموذج: التحقق من جميع البيانات والصورة أولاً ثم الإضافة إلى قاعدة البيانات
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validation = validateStudentInput($_POST);
    $errors = $validation['errors'];
    $old = $validation['data'];

    $photoCheck = validateStudentPhoto($_FILES['std_photo'] ?? null);
    if ($photoCheck['error'] !== null) {
        $errors['std_photo'] = $photoCheck['error'];
    }

    if (empty($errors)) {
        $savedPhotoPath = saveStudentPhoto($_FILES['std_photo'], $photoCheck['ext']);
        if ($savedPhotoPath === null) {
            $errors['std_photo'] = 'تعذر حفظ صورة الطالب على الخادم. يرجى المحاولة مرة أخرى.';
        } else {
            try {
                $insertStmt = $pdo->prepare(
                    "INSERT INTO student_table (Student_Name, Student_Status, Student_Age, Student_Degree, Student_Photo)
                     VALUES (:name, :status, :age, :degree, :photo)"
                );
                $insertStmt->execute([
                    ':name'   => $old['std_name'],
                    ':status' => $old['statuss_int'],
                    ':age'    => $old['std_age_int'],
                    ':degree' => $old['std_degree_float'],
                    ':photo'  => $savedPhotoPath,
                ]);

                $newStudentId = (int)$pdo->lastInsertId();
                $_SESSION['flash_success'] = "تم التحقق من البيانات والصورة وإضافة الطالب «{$old['std_name']}» وإنشاء بطاقته بنجاح!";
                $_SESSION['last_added_id'] = $newStudentId;

                header("Location: studentpage.php#student-card-" . $newStudentId);
                exit;
            } catch (PDOException $ex) {
                $fullSavedPath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $savedPhotoPath);
                if (is_file($fullSavedPath)) {
                    @unlink($fullSavedPath);
                }
                $errors['db'] = 'حدث خطأ أثناء حفظ البيانات في قاعدة البيانات. يرجى المحاولة مرة أخرى.';
            }
        }
    }
}

// قراءة رسالة النجاح ومعرف آخر طالب مضاف (إن وجد)
$flashSuccess = $_SESSION['flash_success'] ?? null;
$lastAddedId  = (int)($_SESSION['last_added_id'] ?? 0);
unset($_SESSION['flash_success'], $_SESSION['last_added_id']);

// جلب جميع الطلاب من قاعدة البيانات
$sql = "SELECT Student_ID, Student_Name, Student_Age, Student_Status, Student_Degree, Student_Photo
        FROM student_table
        ORDER BY Student_ID ASC";
$students = $pdo->query($sql)->fetchAll();
$count = count($students);

// حساب الإحصائيات السريعة
$passCount = 0;
$failCount = 0;
$validDegreeSum = 0.0;
$validDegreeCount = 0;

foreach ($students as $st) {
    if ((int)$st['Student_Status'] === 1) {
        $passCount++;
    } else {
        $failCount++;
    }
    $deg = (float)$st['Student_Degree'];
    if ($deg >= 0 && $deg <= 100) {
        $validDegreeSum += $deg;
        $validDegreeCount++;
    }
}
$avgDegree = $validDegreeCount > 0 ? round($validDegreeSum / $validDegreeCount, 1) : 0;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة وبطاقات الطلاب</title>
    <link rel="stylesheet" href="student_style.css">
</head>
<body>
<div class="page-container">

    <!-- ترويسة الصفحة والإحصائيات -->
    <header class="page-header">
        <div>
            <h1>نظام إدارة وبطاقات الطلاب</h1>
            <p>تحقق تلقائي من صحة البيانات، حفظ آمن في قاعدة البيانات، وإنشاء بطاقة هوية لكل طالب.</p>
        </div>
        <div class="stats-row">
            <div class="stat-pill">
                <span class="stat-value"><?php echo $count; ?></span>
                <span class="stat-label">إجمالي الطلاب</span>
            </div>
            <div class="stat-pill">
                <span class="stat-value"><?php echo $passCount; ?></span>
                <span class="stat-label">الناجحون</span>
            </div>
            <div class="stat-pill">
                <span class="stat-value"><?php echo $failCount; ?></span>
                <span class="stat-label">الراسبون</span>
            </div>
            <div class="stat-pill">
                <span class="stat-value"><?php echo $avgDegree; ?>%</span>
                <span class="stat-label">متوسط الدرجات</span>
            </div>
        </div>
    </header>

    <!-- رسائل النجاح أو الأخطاء -->
    <?php if ($flashSuccess !== null): ?>
        <div class="alert alert-success" role="status">
            <strong>تم بنجاح:</strong> <?php echo e($flashSuccess); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <strong>تعذر إضافة الطالب، يرجى تصحيح الأخطاء التالية:</strong>
            <ul>
                <?php foreach ($errors as $msg): ?>
                    <li><?php echo e($msg); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- القسم العلوي: نموذج الإضافة + جدول الطلاب -->
    <section class="top-grid">
        <!-- نموذج إضافة طالب جديد -->
        <div class="panel">
            <div class="panel-header">
                <h2>إضافة طالب جديد</h2>
            </div>
            <div class="panel-body">
                <form method="POST" action="studentpage.php" id="studentForm" enctype="multipart/form-data" novalidate>
                    <div class="form-group <?php echo isset($errors['std_photo']) ? 'has-error' : ''; ?>">
                        <label for="std_photo">صورة الطالب (Student Photo)</label>
                        <div class="photo-upload-box">
                            <div class="photo-preview-circle" id="photoPreviewCircle">
                                <span>معاينة</span>
                            </div>
                            <div class="photo-upload-controls">
                                <input
                                    type="file"
                                    id="std_photo"
                                    name="std_photo"
                                    accept="image/jpeg,image/png,image/webp,image/gif"
                                    required
                                >
                                <span class="field-hint">JPG / PNG / WEBP / GIF — الحد الأقصى 2MB</span>
                            </div>
                        </div>
                        <?php if (isset($errors['std_photo'])): ?>
                            <span class="field-error"><?php echo e($errors['std_photo']); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="form-group <?php echo isset($errors['std_name']) ? 'has-error' : ''; ?>">
                        <label for="std_name">اسم الطالب (Student Name)</label>
                        <input
                            type="text"
                            id="std_name"
                            name="std_name"
                            placeholder="مثال: أحمد محمد"
                            value="<?php echo e($old['std_name']); ?>"
                            minlength="2"
                            maxlength="30"
                            required
                        >
                        <?php if (isset($errors['std_name'])): ?>
                            <span class="field-error"><?php echo e($errors['std_name']); ?></span>
                        <?php else: ?>
                            <span class="field-hint">حروف عربية أو إنجليزية فقط (2 إلى 30 حرفاً).</span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group <?php echo isset($errors['std_age']) ? 'has-error' : ''; ?>">
                        <label for="std_age">عمر الطالب (Student Age)</label>
                        <input
                            type="number"
                            id="std_age"
                            name="std_age"
                            placeholder="مثال: 20"
                            value="<?php echo e($old['std_age']); ?>"
                            min="5"
                            max="100"
                            step="1"
                            required
                        >
                        <?php if (isset($errors['std_age'])): ?>
                            <span class="field-error"><?php echo e($errors['std_age']); ?></span>
                        <?php else: ?>
                            <span class="field-hint">عمر صالح بين 5 و 100 سنة.</span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group <?php echo isset($errors['std_degree']) ? 'has-error' : ''; ?>">
                        <label for="std_degree">درجة الطالب (Student Degree)</label>
                        <input
                            type="number"
                            id="std_degree"
                            name="std_degree"
                            placeholder="مثال: 88.5"
                            value="<?php echo e($old['std_degree']); ?>"
                            min="0"
                            max="100"
                            step="0.5"
                            required
                        >
                        <?php if (isset($errors['std_degree'])): ?>
                            <span class="field-error"><?php echo e($errors['std_degree']); ?></span>
                        <?php else: ?>
                            <span class="field-hint">الدرجة يجب أن تكون بين 0 و 100.</span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group <?php echo isset($errors['statuss']) ? 'has-error' : ''; ?>">
                        <label for="statuss">الحالة (Student Status)</label>
                        <select id="statuss" name="statuss" required>
                            <option value="1" <?php echo $old['statuss'] === '1' ? 'selected' : ''; ?>>ناجح</option>
                            <option value="0" <?php echo $old['statuss'] === '0' ? 'selected' : ''; ?>>راسب</option>
                        </select>
                        <?php if (isset($errors['statuss'])): ?>
                            <span class="field-error"><?php echo e($errors['statuss']); ?></span>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn-primary">تحقق وإضافة الطالب + إنشاء البطاقة</button>
                </form>
            </div>
        </div>

        <!-- جدول عرض بيانات الطلاب -->
        <div class="panel">
            <div class="panel-header">
                <h2>جدول الطلاب المسجلين</h2>
                <span class="field-hint">اضغط على أي صف للانتقال إلى بطاقة الطالب</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>رقم الطالب (ID)</th>
                            <th>اسم الطالب</th>
                            <th>العمر</th>
                            <th>الحالة</th>
                            <th>الدرجة</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($count > 0): ?>
                        <?php foreach ($students as $student): ?>
                            <?php
                            $id       = (int)$student['Student_ID'];
                            $name     = (string)$student['Student_Name'];
                            $age      = (int)$student['Student_Age'];
                            $status   = (int)$student['Student_Status'];
                            $degree   = (float)$student['Student_Degree'];
                            $photoUrl = getStudentPhotoUrl($student['Student_Photo'] ?? null);
                            $degStr   = rtrim(rtrim(number_format($degree, 2, '.', ''), '0'), '.');
                            $isAdult  = ($age >= 18);
                            $isPass   = ($status === 1);
                            $rowClass = ($id === $lastAddedId) ? 'row-highlight' : '';
                            ?>
                            <tr class="<?php echo $rowClass; ?>" onclick="focusStudentCard(<?php echo $id; ?>)" title="عرض بطاقة الطالب">
                                <td dir="ltr"><strong>#<?php echo $id; ?></strong></td>
                                <td>
                                    <div class="table-student-cell">
                                        <?php if ($photoUrl !== null): ?>
                                            <img src="<?php echo e($photoUrl); ?>" alt="" class="table-mini-avatar">
                                        <?php else: ?>
                                            <span class="table-mini-avatar" style="background: <?php echo getAvatarGradient($id); ?>;">
                                                <?php echo e(getStudentInitials($name)); ?>
                                            </span>
                                        <?php endif; ?>
                                        <span><?php echo e($name); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <?php echo $age; ?>
                                    <span class="badge <?php echo $isAdult ? 'badge-adult' : 'badge-minor'; ?>">
                                        <?php echo $isAdult ? '18+' : '&lt; 18'; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?php echo $isPass ? 'badge-pass' : 'badge-fail'; ?>">
                                        <?php echo $isPass ? 'ناجح' : 'راسب'; ?>
                                    </span>
                                </td>
                                <td><strong><?php echo e($degStr); ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">لا توجد سجلات في الجدول حالياً. أضف أول طالب من النموذج!</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- الخط الفاصل بين الجدول وبطاقات الطلاب -->
    <div class="section-divider">
        <span>بطاقات هوية الطلاب (Student ID Cards) — <?php echo $count; ?> بطاقة</span>
    </div>

    <!-- شريط البحث والتصفية للبطاقات -->
    <div class="cards-toolbar">
        <input
            type="search"
            id="cardSearch"
            class="search-input"
            placeholder="ابحث بالاسم أو رقم الطالب..."
            aria-label="بحث في بطاقات الطلاب"
        >
        <div class="filter-group" role="group" aria-label="تصفية حسب الحالة">
            <button type="button" class="filter-btn active" data-filter="all">الكل (<?php echo $count; ?>)</button>
            <button type="button" class="filter-btn" data-filter="1">ناجح (<?php echo $passCount; ?>)</button>
            <button type="button" class="filter-btn" data-filter="0">راسب (<?php echo $failCount; ?>)</button>
        </div>
    </div>

    <!-- شبكة بطاقات الطلاب: كل طالب مضاف يحصل على بطاقة تلقائياً -->
    <section class="cards-grid" id="cardsGrid">
        <?php if ($count > 0): ?>
            <?php foreach ($students as $student): ?>
                <?php echo renderStudentIdCard($student, ((int)$student['Student_ID'] === $lastAddedId)); ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                لا توجد بطاقات حالياً. عند إضافة أي طالب ستظهر بطاقته هنا تلقائياً.
            </div>
        <?php endif; ?>
    </section>

</div>

<script>
    // معاينة فورية لصورة الطالب عند اختيارها في النموذج
    const photoInput = document.getElementById('std_photo');
    const photoPreviewCircle = document.getElementById('photoPreviewCircle');
    if (photoInput && photoPreviewCircle) {
        photoInput.addEventListener('change', () => {
            const file = photoInput.files && photoInput.files[0];
            if (!file) {
                photoPreviewCircle.innerHTML = '<span>معاينة</span>';
                return;
            }
            if (!file.type.startsWith('image/')) {
                photoPreviewCircle.innerHTML = '<span>غير صالح</span>';
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                photoPreviewCircle.innerHTML = '';
                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = 'معاينة صورة الطالب';
                photoPreviewCircle.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    }

    // تحديث الحالة تلقائياً عند كتابة الدرجة (مع إمكانية التعديل اليدوي)
    const degreeInput = document.getElementById('std_degree');
    const statusSelect = document.getElementById('statuss');
    if (degreeInput && statusSelect) {
        degreeInput.addEventListener('input', () => {
            const val = parseFloat(degreeInput.value);
            if (!Number.isNaN(val) && val >= 0 && val <= 100) {
                statusSelect.value = val >= 50 ? '1' : '0';
            }
        });
    }

    // الانتقال السلس إلى بطاقة الطالب عند الضغط على صفه في الجدول
    function focusStudentCard(id) {
        const card = document.getElementById('student-card-' + id);
        if (!card) return;
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
        card.classList.add('flash-target');
        setTimeout(() => card.classList.remove('flash-target'), 1800);
    }

    // طباعة بطاقة طالب محددة
    function printSingleCard(id) {
        const card = document.getElementById('student-card-' + id);
        if (!card) return;
        document.querySelectorAll('.id-card.printing').forEach(el => el.classList.remove('printing'));
        card.classList.add('printing');
        window.print();
        setTimeout(() => card.classList.remove('printing'), 300);
    }

    // البحث والتصفية الفورية في بطاقات الطلاب
    const searchInput = document.getElementById('cardSearch');
    const filterButtons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.id-card');
    let activeFilter = 'all';

    function applyCardFilters() {
        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
        cards.forEach(card => {
            const status = card.dataset.status;
            const text = (card.dataset.search || '').toLowerCase();
            const matchesStatus = (activeFilter === 'all') || (status === activeFilter);
            const matchesQuery = (query === '') || text.includes(query);
            card.style.display = (matchesStatus && matchesQuery) ? '' : 'none';
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyCardFilters);
    }

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeFilter = btn.dataset.filter;
            applyCardFilters();
        });
    });
</script>
</body>
</html>

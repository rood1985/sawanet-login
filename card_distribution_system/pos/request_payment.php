<?php
session_start();
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['agent', 'pos'])) {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = floatval($_POST['amount']);
    $method = trim($_POST['method']);

    if ($amount > 0 && !empty($method)) {
        $insert = $conn->prepare("INSERT INTO payments (payer_type, payer_id, amount, method, status) VALUES (?, ?, ?, ?, 'pending')");
        $insert->bind_param("sids", $role, $user_id, $amount, $method);
        if ($insert->execute()) {
            $success = "تم إرسال طلب الدفع بنجاح.";
        } else {
            $error = "حدث خطأ أثناء الإرسال.";
        }
    } else {
        $error = "يرجى تعبئة جميع الحقول بشكل صحيح.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل دفعة جديدة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light text-end">
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="mb-4">تسجيل دفعة جديدة</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="border p-4 bg-white rounded shadow-sm">
        <div class="mb-3">
            <label class="form-label">المبلغ (شيكل)</label>
            <input type="number" step="0.01" name="amount" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">طريقة الدفع</label>
            <input type="text" name="method" class="form-control" placeholder="مثال: تحويل بنكي، نقدًا..." required>
        </div>
        <button type="submit" class="btn btn-primary">إرسال الطلب</button>
    </form>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>

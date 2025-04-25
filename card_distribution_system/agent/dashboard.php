<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'agent') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم الوكيل</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light text-end">
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="mb-4">مرحبًا بك في لوحة تحكم الوكيل</h1>
    <ul>
        <li><a href="manage_points.php">نقاط البيع التابعة</a></li>
        <li><a href="manage_sales.php">إدارة المبيعات</a></li>
        <li><a href="debts_summary.php">ملخص الديون</a></li>
        <li><a href="sales_reports.php">تقارير المبيعات</a></li>
    </ul>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>
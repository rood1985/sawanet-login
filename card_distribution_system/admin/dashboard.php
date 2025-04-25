<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم المدير</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light text-end">
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="mb-4">مرحبًا بك في لوحة تحكم المدير</h1>
    <ul>
        <li><a href="manage_agents.php">إدارة الوكلاء</a></li>
        <li><a href="manage_points.php">إدارة نقاط البيع</a></li>
        <li><a href="manage_clients.php">إدارة العملاء</a></li>
        <li><a href="manage_cards.php">إدارة فئات الكروت</a></li>
        <li><a href="debts_summary.php">ملخص الديون</a></li>
        <li><a href="sales_reports.php">تقارير المبيعات</a></li>
        <li><a href="profit_reports.php">تقارير الأرباح</a></li>
    </ul>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

// استعلام تقارير المبيعات اليومية
$sql = "
    SELECT DATE(s.sale_date) AS sale_day, COUNT(*) AS transactions, SUM(s.quantity) AS total_quantity, SUM(s.price * s.quantity) AS total_amount
    FROM sales s
    GROUP BY sale_day
    ORDER BY sale_day DESC
    LIMIT 30
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقارير الأداء اليومية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light text-end">
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="mb-4">تقارير الأداء اليومية (آخر 30 يوم)</h1>

    <table class="table table-bordered table-striped bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>اليوم</th>
                <th>عدد المعاملات</th>
                <th>إجمالي الكمية المباعة</th>
                <th>إجمالي المبيعات (شيكل)</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['sale_day']) ?></td>
                        <td><?= $row['transactions'] ?></td>
                        <td><?= $row['total_quantity'] ?></td>
                        <td><?= number_format($row['total_amount'], 2) ?> شيكل</td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">لا توجد بيانات بيع لعرضها.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>

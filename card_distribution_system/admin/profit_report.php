<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

// استعلام الأرباح: المبيعات ناقص التكاليف النظرية (سعر الكرت الأصلي)
$sql = "
    SELECT 
        c.name AS card_name,
        SUM(s.quantity) AS total_sold,
        SUM(s.price * s.quantity) AS total_revenue,
        SUM(c.price * s.quantity) AS total_cost,
        (SUM(s.price * s.quantity) - SUM(c.price * s.quantity)) AS total_profit
    FROM sales s
    JOIN card_types c ON s.card_type_id = c.id
    GROUP BY c.name
    ORDER BY total_profit DESC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير الأرباح</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light text-end">
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="mb-4">تقرير الأرباح حسب فئات الكروت</h1>

    <table class="table table-bordered table-striped bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>نوع الكرت</th>
                <th>إجمالي الكمية المباعة</th>
                <th>إجمالي الإيرادات (شيكل)</th>
                <th>إجمالي التكلفة (شيكل)</th>
                <th>صافي الربح (شيكل)</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['card_name']) ?></td>
                        <td><?= $row['total_sold'] ?></td>
                        <td><?= number_format($row['total_revenue'], 2) ?></td>
                        <td><?= number_format($row['total_cost'], 2) ?></td>
                        <td class="<?= $row['total_profit'] >= 0 ? 'text-success' : 'text-danger' ?>">
                            <?= number_format($row['total_profit'], 2) ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">لا توجد بيانات أرباح متاحة.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

// استعلام أفضل نقاط البيع حسب كمية المبيعات
$sql = "
    SELECT u.name AS pos_name, SUM(s.quantity) AS total_quantity, SUM(s.price * s.quantity) AS total_sales
    FROM sales s
    JOIN users u ON s.seller_id = u.id
    WHERE s.seller_type = 'pos'
    GROUP BY u.name
    ORDER BY total_sales DESC
    LIMIT 10
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>أفضل نقاط البيع</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light text-end">
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="mb-4">أفضل 10 نقاط بيع حسب إجمالي المبيعات</h1>

    <table class="table table-bordered table-striped bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>اسم نقطة البيع</th>
                <th>إجمالي الكمية المباعة</th>
                <th>إجمالي قيمة المبيعات (شيكل)</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['pos_name']) ?></td>
                        <td><?= $row['total_quantity'] ?></td>
                        <td><?= number_format($row['total_sales'], 2) ?> شيكل</td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="3">لا توجد بيانات نقاط بيع متاحة حالياً.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>

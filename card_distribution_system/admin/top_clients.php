<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

$sql = "
    SELECT cl.name AS client_name, SUM(s.quantity) AS total_quantity, SUM(s.price * s.quantity) AS total_spent
    FROM sales s
    JOIN clients cl ON s.buyer_id = cl.id
    WHERE s.buyer_type = 'client'
    GROUP BY cl.name
    ORDER BY total_spent DESC
    LIMIT 10
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>أفضل العملاء</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light text-end">
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="mb-4">أفضل 10 عملاء حسب إجمالي الإنفاق</h1>

    <table class="table table-bordered table-striped bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>اسم العميل</th>
                <th>إجمالي الكمية المشتراة</th>
                <th>إجمالي الإنفاق (شيكل)</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['client_name']) ?></td>
                        <td><?= $row['total_quantity'] ?></td>
                        <td><?= number_format($row['total_spent'], 2) ?> شيكل</td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="3">لا توجد بيانات عملاء حالياً.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'agent', 'pos'])) {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

$filter_clause = "";
if ($role === 'agent') {
    $filter_clause = "WHERE s.seller_type = 'agent' AND s.seller_id = $user_id";
} elseif ($role === 'pos') {
    $filter_clause = "WHERE s.seller_type = 'pos' AND s.seller_id = $user_id";
}

$sql = "
    SELECT c.name AS card_name, COUNT(*) AS total_sales, SUM(s.quantity) AS total_quantity, SUM(s.price * s.quantity) AS total_amount, DATE(s.sale_date) AS sale_day
    FROM sales s
    JOIN card_types c ON s.card_type_id = c.id
    $filter_clause
    GROUP BY c.name, sale_day
    ORDER BY sale_day DESC
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير المبيعات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light text-end">
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="mb-4">تقرير المبيعات</h1>

    <table class="table table-bordered table-striped bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>التاريخ</th>
                <th>نوع الكرت</th>
                <th>عدد العمليات</th>
                <th>إجمالي الكمية</th>
                <th>إجمالي المبلغ (شيكل)</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['sale_day']) ?></td>
                        <td><?= htmlspecialchars($row['card_name']) ?></td>
                        <td><?= $row['total_sales'] ?></td>
                        <td><?= $row['total_quantity'] ?></td>
                        <td><?= number_format($row['total_amount'], 2) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">لا توجد بيانات مبيعات متاحة.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

// استعلام لجلب حركة المخزون
$sql = "
    SELECT l.id, l.movement_type, l.owner_type, l.owner_id, c.name AS card_name, l.quantity, l.created_at
    FROM stock_log l
    JOIN card_types c ON l.card_type_id = c.id
    ORDER BY l.created_at DESC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>حركة المخزون</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light text-end">
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="mb-4">سجل حركة المخزون</h1>

    <table class="table table-bordered table-striped bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>نوع الحركة</th>
                <th>المالك</th>
                <th>رقم المالك</th>
                <th>نوع الكرت</th>
                <th>الكمية</th>
                <th>التاريخ</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['movement_type']) ?></td>
                        <td><?= htmlspecialchars($row['owner_type']) ?></td>
                        <td><?= $row['owner_id'] ?></td>
                        <td><?= htmlspecialchars($row['card_name']) ?></td>
                        <td><?= $row['quantity'] ?></td>
                        <td><?= $row['created_at'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">لا توجد حركات مخزون حتى الآن.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

// تحديث حالة الدفع بناءً على الإجراء
if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'] === 'approve' ? 'approved' : 'rejected';

    $update = $conn->prepare("UPDATE payments SET status = ? WHERE id = ?");
    $update->bind_param("si", $action, $id);
    $update->execute();

    header("Location: approve_payments.php");
    exit;
}

// جلب كل الدفعات المعلقة
$result = $conn->query("SELECT id, payer_type, payer_id, amount, method, created_at FROM payments WHERE status = 'pending' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>موافقة على الدفعات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light text-end">
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="mb-4">مراجعة الدفعات المعلقة</h1>

    <table class="table table-bordered table-striped bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>نوع الدافع</th>
                <th>رقم الدافع</th>
                <th>المبلغ</th>
                <th>طريقة الدفع</th>
                <th>التاريخ</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['payer_type']) ?></td>
                        <td><?= htmlspecialchars($row['payer_id']) ?></td>
                        <td><?= number_format($row['amount'], 2) ?> شيكل</td>
                        <td><?= htmlspecialchars($row['method']) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                        <td>
                            <a href="?action=approve&id=<?= $row['id'] ?>" class="btn btn-success btn-sm">موافقة</a>
                            <a href="?action=reject&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">رفض</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">لا توجد دفعات معلقة.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>

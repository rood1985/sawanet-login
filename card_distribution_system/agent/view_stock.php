<?php
session_start();
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['agent', 'pos'])) {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

$title = $role === 'agent' ? "رصيد الكروت - الوكيل" : "رصيد الكروت - نقطة البيع";

$stmt = $conn->prepare("SELECT c.name AS card_name, cs.quantity 
                        FROM card_stock cs 
                        JOIN card_types c ON cs.card_type_id = c.id 
                        WHERE cs.owner_type = ? AND cs.owner_id = ?");
$stmt->bind_param("si", $role, $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light text-end">
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="mb-4"><?= $title ?></h1>

    <table class="table table-bordered table-striped bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>نوع الكرت</th>
                <th>الكمية المتوفرة</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['card_name']) ?></td>
                        <td><?= $row['quantity'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="2">لا يوجد كروت حالياً.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

$success = '';
$error = '';

// عند التحديث
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['client_id'], $_POST['discount_rate'])) {
    $client_id = intval($_POST['client_id']);
    $discount_rate = floatval($_POST['discount_rate']);

    if ($client_id > 0 && $discount_rate >= 0) {
        $update = $conn->prepare("UPDATE clients SET discount_rate = ? WHERE id = ?");
        $update->bind_param("di", $discount_rate, $client_id);
        if ($update->execute()) {
            $success = "تم تحديث نسبة الخصم بنجاح.";
        } else {
            $error = "حدث خطأ أثناء التحديث.";
        }
    } else {
        $error = "يرجى إدخال بيانات صحيحة.";
    }
}

// جلب العملاء
$clients = $conn->query("SELECT id, name, discount_rate FROM clients");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة خصومات العملاء</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light text-end">
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="mb-4">إدارة خصومات العملاء</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <table class="table table-bordered bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>اسم العميل</th>
                <th>نسبة الخصم الحالية (%)</th>
                <th>تحديث النسبة</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($clients && $clients->num_rows > 0): ?>
                <?php while($row = $clients->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['discount_rate']) ?>%</td>
                        <td>
                            <form method="POST" class="d-flex gap-2">
                                <input type="hidden" name="client_id" value="<?= $row['id'] ?>">
                                <input type="number" step="0.01" name="discount_rate" value="<?= $row['discount_rate'] ?>" class="form-control" style="width: 100px;" required>
                                <button type="submit" class="btn btn-sm btn-primary">تحديث</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="3">لا يوجد عملاء.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>

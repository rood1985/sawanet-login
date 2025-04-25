<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'agent') {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

$agent_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $point_id = intval($_POST['point_id']);
    $card_type_id = intval($_POST['card_type_id']);
    $quantity = intval($_POST['quantity']);

    if ($point_id > 0 && $card_type_id > 0 && $quantity > 0) {
        // تحقق من وجود كمية كافية لدى الوكيل
        $check = $conn->prepare("SELECT id, quantity FROM card_stock WHERE owner_type='agent' AND owner_id=? AND card_type_id=?");
        $check->bind_param("ii", $agent_id, $card_type_id);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $stock = $result->fetch_assoc();
            if ($stock['quantity'] >= $quantity) {
                // خصم الكمية من رصيد الوكيل
                $new_quantity = $stock['quantity'] - $quantity;
                $update = $conn->prepare("UPDATE card_stock SET quantity=? WHERE id=?");
                $update->bind_param("ii", $new_quantity, $stock['id']);
                $update->execute();

                // تحديث أو إنشاء مخزون نقطة البيع
                $check_point = $conn->prepare("SELECT id, quantity FROM card_stock WHERE owner_type='pos' AND owner_id=? AND card_type_id=?");
                $check_point->bind_param("ii", $point_id, $card_type_id);
                $check_point->execute();
                $point_result = $check_point->get_result();

                if ($point_result->num_rows > 0) {
                    $row = $point_result->fetch_assoc();
                    $new_q = $row['quantity'] + $quantity;
                    $update_q = $conn->prepare("UPDATE card_stock SET quantity=? WHERE id=?");
                    $update_q->bind_param("ii", $new_q, $row['id']);
                    $update_q->execute();
                } else {
                    $insert = $conn->prepare("INSERT INTO card_stock (owner_type, owner_id, card_type_id, quantity) VALUES ('pos', ?, ?, ?)");
                    $insert->bind_param("iii", $point_id, $card_type_id, $quantity);
                    $insert->execute();
                }

                $success = "تم توزيع $quantity كرت بنجاح إلى نقطة البيع.";
            } else {
                $error = "لا يوجد كمية كافية في رصيدك.";
            }
        } else {
            $error = "لا يوجد رصيد كروت لهذه الفئة.";
        }
    } else {
        $error = "يرجى ملء جميع الحقول بشكل صحيح.";
    }
}

// استعلام نقاط البيع التابعة + الكروت
$points = $conn->query("SELECT id, name FROM users WHERE role='pos'");
$cards = $conn->query("SELECT id, name FROM card_types");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>توزيع الكروت لنقطة بيع</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light text-end">
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="mb-4">توزيع الكروت إلى نقاط البيع</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="border p-4 bg-white rounded shadow-sm">
        <div class="mb-3">
            <label class="form-label">اختر نقطة البيع</label>
            <select name="point_id" class="form-select" required>
                <option value="">-- اختر --</option>
                <?php while ($row = $points->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">اختر نوع الكرت</label>
            <select name="card_type_id" class="form-select" required>
                <option value="">-- اختر --</option>
                <?php while ($row = $cards->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">الكمية</label>
            <input type="number" name="quantity" class="form-control" min="1" required>
        </div>
        <button type="submit" class="btn btn-success">توزيع</button>
    </form>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>

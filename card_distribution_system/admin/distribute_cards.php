<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $agent_id = intval($_POST['agent_id']);
    $card_type_id = intval($_POST['card_type_id']);
    $quantity = intval($_POST['quantity']);

    if ($agent_id > 0 && $card_type_id > 0 && $quantity > 0) {
        // تحقق هل يوجد سجل مخزون مسبق
        $check = $conn->prepare("SELECT id, quantity FROM card_stock WHERE owner_type='agent' AND owner_id=? AND card_type_id=?");
        $check->bind_param("ii", $agent_id, $card_type_id);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $stock = $result->fetch_assoc();
            $new_quantity = $stock['quantity'] + $quantity;
            $update = $conn->prepare("UPDATE card_stock SET quantity=? WHERE id=?");
            $update->bind_param("ii", $new_quantity, $stock['id']);
            $update->execute();
        } else {
            $insert = $conn->prepare("INSERT INTO card_stock (owner_type, owner_id, card_type_id, quantity) VALUES ('agent', ?, ?, ?)");
            $insert->bind_param("iii", $agent_id, $card_type_id, $quantity);
            $insert->execute();
        }

        $success = "تم توزيع $quantity كرت بنجاح.";
    } else {
        $error = "يجب تعبئة جميع الحقول بشكل صحيح.";
    }
}

// استعلام للوكلاء وأنواع الكروت
$agents = $conn->query("SELECT id, name FROM users WHERE role='agent'");
$cards = $conn->query("SELECT id, name FROM card_types");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>توزيع الكروت</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light text-end">
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="mb-4">توزيع الكروت إلى الوكلاء</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="border p-4 bg-white rounded shadow-sm">
        <div class="mb-3">
            <label class="form-label">اختر الوكيل</label>
            <select name="agent_id" class="form-select" required>
                <option value="">-- اختر --</option>
                <?php while ($row = $agents->fetch_assoc()): ?>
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
        <button type="submit" class="btn btn-primary">توزيع</button>
    </form>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>

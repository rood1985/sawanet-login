<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pos') {
    header("Location: ../login.php");
    exit;
}
include '../config/db.php';

$pos_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $card_type_id = intval($_POST['card_type_id']);
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);

    if ($card_type_id > 0 && $quantity > 0 && $price >= 0) {
        $check = $conn->prepare("SELECT id, quantity FROM card_stock WHERE owner_type='pos' AND owner_id=? AND card_type_id=?");
        $check->bind_param("ii", $pos_id, $card_type_id);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $stock = $result->fetch_assoc();
            if ($stock['quantity'] >= $quantity) {
                $new_quantity = $stock['quantity'] - $quantity;
                $update = $conn->prepare("UPDATE card_stock SET quantity=? WHERE id=?");
                $update->bind_param("ii", $new_quantity, $stock['id']);
                $update->execute();

                $insert = $conn->prepare("INSERT INTO sales (seller_type, seller_id, buyer_type, buyer_id, card_type_id, quantity, price) VALUES ('pos', ?, 'client', NULL, ?, ?, ?)");
                $insert->bind_param("iiid", $pos_id, $card_type_id, $quantity, $price);
                $insert->execute();

                $success = "تم تسجيل عملية بيع عدد $quantity كرت بنجاح.";
            } else {
                $error = "لا يوجد كمية كافية في المخزون.";
            }
        } else {
            $error = "لا يوجد رصيد كروت لهذه الفئة.";
        }
    } else {
        $error = "يرجى تعبئة جميع الحقول بشكل صحيح.";
    }
}

$cards = $conn->query("SELECT id, name, price FROM card_types");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>بيع كروت للعميل</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light text-end">
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h1 class="mb-4">بيع كروت للعميل</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="border p-4 bg-white rounded shadow-sm">
        <div class="mb-3">
            <label class="form-label">اختر نوع الكرت</label>
            <select name="card_type_id" class="form-select" required>
                <option value="">-- اختر --</option>
                <?php while ($row = $cards->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?> - <?= $row['price'] ?> شيكل</option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">الكمية</label>
            <input type="number" name="quantity" class="form-control" min="1" required>
        </div>
        <div class="mb-3">
            <label class="form-label">السعر لكل كرت (بعد الخصم)</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">تسجيل البيع</button>
    </form>
</div>
<?php include '../includes/footer.php'; ?>
</body>
</html>

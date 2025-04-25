<?php
// اظهار كل الاخطاء أثناء التشغيل
error_reporting(E_ALL);
ini_set('display_errors', 1);

// الاتصال بقاعدة البيانات
include 'config/db.php';

if (!$conn) {
    die('❌ فشل الاتصال بقاعدة البيانات');
}

// تأكد من أن جدول users موجود
$table_check = $conn->query("SHOW TABLES LIKE 'users'");
if ($table_check->num_rows == 0) {
    die('❌ جدول users غير موجود في قاعدة البيانات.');
}

// حذف كل المستخدمين القدامى
$conn->query("DELETE FROM users");

// إنشاء كلمة سر مشفرة password
$password = password_hash('password', PASSWORD_DEFAULT);

// إعادة إدخال مستخدمين جدد
$sql = "INSERT INTO users (username, password, role, name) VALUES 
('admin', '$password', 'admin', 'مدير عام'),
('agent1', '$password', 'agent', 'وكيل أول'),
('agent2', '$password', 'agent', 'وكيل ثاني'),
('pos1', '$password', 'pos', 'نقطة بيع أولى'),
('pos2', '$password', 'pos', 'نقطة بيع ثانية')";

if ($conn->query($sql) === TRUE) {
    echo "✅ تم حذف جميع المستخدمين السابقين وإعادة إنشاء حسابات جديدة بنجاح.";
} else {
    echo "❌ خطأ أثناء إعادة إدخال المستخدمين: " . $conn->error;
}
?>

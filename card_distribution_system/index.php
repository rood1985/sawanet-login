<?php
session_start();
if (isset($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'admin': header('Location: admin/dashboard.php'); break;
        case 'agent': header('Location: agent/dashboard.php'); break;
        case 'pos': header('Location: pos/dashboard.php'); break;
    }
    exit;
}
header('Location: login.php');
exit;
?>
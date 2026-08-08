<?php
// index.php - Redirige a login o dashboard
session_start();
if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
?>
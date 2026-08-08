<?php
// auth.php - Verifica que el usuario esté logueado
session_start();
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: login.php');
    exit;
}
// Si está logueado, devolvemos el ID de usuario por si se necesita
$admin_id = $_SESSION['admin_id'] ?? null;
?>
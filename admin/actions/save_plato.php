<?php
// actions/save_plato.php - Guardar plato
session_start();
require_once '../../db_config.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: ../login.php');
    exit;
}

if (empty($_POST['nombre']) || empty($_POST['categoria_id'])) {
    $_SESSION['flash'] = 'El nombre del plato y la categoría son obligatorios';
    $_SESSION['flash_type'] = 'error';
    header('Location: ../menu.php');
    exit;
}

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $_SESSION['flash'] = 'Error de conexión: ' . $e->getMessage();
    $_SESSION['flash_type'] = 'error';
    header('Location: ../menu.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$categoria_id = (int)$_POST['categoria_id'];
$nombre = trim($_POST['nombre']);

if ($id > 0) {
    $stmt = $pdo->prepare("UPDATE menu_platos SET nombre = ? WHERE id = ?");
    $result = $stmt->execute([$nombre, $id]);
    $mensaje = 'Plato actualizado';
} else {
    $stmt = $pdo->prepare("SELECT MAX(orden) as max_orden FROM menu_platos WHERE categoria_id = ?");
    $stmt->execute([$categoria_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $orden = ($row['max_orden'] ?? 0) + 1;
    $stmt = $pdo->prepare("INSERT INTO menu_platos (categoria_id, nombre, orden) VALUES (?, ?, ?)");
    $result = $stmt->execute([$categoria_id, $nombre, $orden]);
    $mensaje = 'Plato creado';
}

$_SESSION['flash'] = $result ? '✅ ' . $mensaje : '❌ Error al guardar';
$_SESSION['flash_type'] = $result ? 'success' : 'error';
header('Location: ../menu.php');
exit;
?>
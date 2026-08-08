<?php
// actions/save_categoria.php - Guardar categoría
session_start();
require_once '../../db_config.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: ../login.php');
    exit;
}

if (empty($_POST['nombre'])) {
    $_SESSION['flash'] = 'El nombre de la categoría es obligatorio';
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
$nombre = trim($_POST['nombre']);

if ($id > 0) {
    $stmt = $pdo->prepare("UPDATE menu_categorias SET nombre = ? WHERE id = ?");
    $result = $stmt->execute([$nombre, $id]);
    $mensaje = 'Categoría actualizada';
} else {
    $stmt = $pdo->query("SELECT MAX(orden) as max_orden FROM menu_categorias");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $orden = ($row['max_orden'] ?? 0) + 1;
    $stmt = $pdo->prepare("INSERT INTO menu_categorias (nombre, orden) VALUES (?, ?)");
    $result = $stmt->execute([$nombre, $orden]);
    $mensaje = 'Categoría creada';
}

$_SESSION['flash'] = $result ? '✅ ' . $mensaje : '❌ Error al guardar';
$_SESSION['flash_type'] = $result ? 'success' : 'error';
header('Location: ../menu.php');
exit;
?>
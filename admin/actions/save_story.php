<?php
// actions/save_story.php - Guardar momento de la historia (con limpieza HTML)
session_start();
require_once '../../db_config.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: ../login.php');
    exit;
}

if (empty($_POST['año']) || empty($_POST['titulo']) || empty($_POST['descripcion']) || empty($_POST['icono'])) {
    $_SESSION['flash'] = 'Año, título, descripción e icono son obligatorios';
    $_SESSION['flash_type'] = 'error';
    header('Location: ../story.php');
    exit;
}

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $_SESSION['flash'] = 'Error de conexión: ' . $e->getMessage();
    $_SESSION['flash_type'] = 'error';
    header('Location: ../story.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$año = trim($_POST['año']);
$titulo = trim($_POST['titulo']);
$descripcion = trim($_POST['descripcion']);
$tooltip = trim($_POST['tooltip'] ?? '');
$icono = trim($_POST['icono']);

// Limpiar HTML de la descripción
$descripcion = strip_tags($descripcion, '<a><strong><em><u><br><p><ul><li><blockquote><ol><span>');

if ($id > 0) {
    $stmt = $pdo->prepare("UPDATE momentos_historia SET año = ?, titulo = ?, descripcion = ?, tooltip = ?, icono = ? WHERE id = ?");
    $result = $stmt->execute([$año, $titulo, $descripcion, $tooltip, $icono, $id]);
    $mensaje = 'Momento actualizado correctamente';
} else {
    $stmt = $pdo->query("SELECT MAX(orden) as max_orden FROM momentos_historia");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $orden = ($row['max_orden'] ?? 0) + 1;
    $stmt = $pdo->prepare("INSERT INTO momentos_historia (año, titulo, descripcion, tooltip, icono, orden) VALUES (?, ?, ?, ?, ?, ?)");
    $result = $stmt->execute([$año, $titulo, $descripcion, $tooltip, $icono, $orden]);
    $mensaje = 'Momento creado correctamente';
}

if ($result) {
    $_SESSION['flash'] = '✅ ' . $mensaje;
    $_SESSION['flash_type'] = 'success';
} else {
    $_SESSION['flash'] = '❌ Error al guardar el momento';
    $_SESSION['flash_type'] = 'error';
}

header('Location: ../story.php?celebrate=1');
exit;
?>
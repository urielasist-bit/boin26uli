<?php
// actions/save_news.php - Guardar noticia (con limpieza HTML)
session_start();
require_once '../../db_config.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: ../login.php');
    exit;
}

if (empty($_POST['fecha']) || empty($_POST['texto'])) {
    $_SESSION['flash'] = 'La fecha y el texto son obligatorios';
    $_SESSION['flash_type'] = 'error';
    header('Location: ../news.php');
    exit;
}

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $_SESSION['flash'] = 'Error de conexión: ' . $e->getMessage();
    $_SESSION['flash_type'] = 'error';
    header('Location: ../news.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$fecha = trim($_POST['fecha']);
$texto = trim($_POST['texto']);

// Limpiar HTML del texto de la noticia
$texto = strip_tags($texto, '<a><strong><em><u><br><p><ul><li><blockquote><ol><span>');

if ($id > 0) {
    $stmt = $pdo->prepare("UPDATE noticias SET fecha = ?, texto = ? WHERE id = ?");
    $result = $stmt->execute([$fecha, $texto, $id]);
    $mensaje = 'Noticia actualizada correctamente';
} else {
    $stmt = $pdo->prepare("INSERT INTO noticias (fecha, texto) VALUES (?, ?)");
    $result = $stmt->execute([$fecha, $texto]);
    $mensaje = 'Noticia creada correctamente';
}

if ($result) {
    $_SESSION['flash'] = '✅ ' . $mensaje;
    $_SESSION['flash_type'] = 'success';
} else {
    $_SESSION['flash'] = '❌ Error al guardar la noticia';
    $_SESSION['flash_type'] = 'error';
}

header('Location: ../news.php?celebrate=1');
exit;
?>
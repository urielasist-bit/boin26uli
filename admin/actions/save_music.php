<?php
// actions/save_music.php - Guardar canción
session_start();
require_once '../../db_config.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: ../login.php');
    exit;
}

if (empty($_POST['titulo']) || empty($_POST['artista'])) {
    $_SESSION['flash'] = 'El título y el artista son obligatorios';
    $_SESSION['flash_type'] = 'error';
    header('Location: ../music.php');
    exit;
}

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $_SESSION['flash'] = 'Error de conexión: ' . $e->getMessage();
    $_SESSION['flash_type'] = 'error';
    header('Location: ../music.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$titulo = trim($_POST['titulo']);
$artista = trim($_POST['artista']);
$votos = isset($_POST['votos']) ? (int)$_POST['votos'] : 0;

if ($id > 0) {
    $stmt = $pdo->prepare("UPDATE canciones SET titulo = ?, artista = ?, votos = ? WHERE id = ?");
    $result = $stmt->execute([$titulo, $artista, $votos, $id]);
    $mensaje = 'Canción actualizada';
} else {
    $stmt = $pdo->prepare("INSERT INTO canciones (titulo, artista, votos) VALUES (?, ?, ?)");
    $result = $stmt->execute([$titulo, $artista, $votos]);
    $mensaje = 'Canción creada';
}

$_SESSION['flash'] = $result ? '✅ ' . $mensaje : '❌ Error al guardar';
$_SESSION['flash_type'] = $result ? 'success' : 'error';
header('Location: ../music.php');
exit;
?>
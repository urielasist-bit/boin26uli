<?php
// actions/save_dresscode.php - Guardar look
session_start();
require_once '../../db_config.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: ../login.php');
    exit;
}

if (empty($_POST['titulo'])) {
    $_SESSION['flash'] = 'El título es obligatorio';
    $_SESSION['flash_type'] = 'error';
    header('Location: ../dresscode.php');
    exit;
}

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $_SESSION['flash'] = 'Error de conexión: ' . $e->getMessage();
    $_SESSION['flash_type'] = 'error';
    header('Location: ../dresscode.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$titulo = trim($_POST['titulo']);
$badge = trim($_POST['badge'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$formalidad = trim($_POST['formalidad'] ?? '');
$formality_width = isset($_POST['formality_width']) ? (int)$_POST['formality_width'] : 50;
$icono = trim($_POST['icono'] ?? 'fa-umbrella-beach');
$gradiente_clave = trim($_POST['gradiente_clave'] ?? 'card_1');

// Procesar paleta de colores
$paleta_raw = trim($_POST['paleta_colores'] ?? '');
$paleta_array = array_map('trim', explode(',', $paleta_raw));
$paleta_json = json_encode($paleta_array);

if ($id > 0) {
    $stmt = $pdo->prepare("
        UPDATE dress_looks SET 
            titulo = ?, badge = ?, descripcion = ?, formalidad = ?,
            formality_width = ?, icono = ?, gradiente_clave = ?, paleta_colores = ?
        WHERE id = ?
    ");
    $result = $stmt->execute([
        $titulo, $badge, $descripcion, $formalidad,
        $formality_width, $icono, $gradiente_clave, $paleta_json, $id
    ]);
    $mensaje = 'Look actualizado';
} else {
    $stmt = $pdo->prepare("
        INSERT INTO dress_looks (titulo, badge, descripcion, formalidad, formality_width, icono, gradiente_clave, paleta_colores)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $result = $stmt->execute([
        $titulo, $badge, $descripcion, $formalidad,
        $formality_width, $icono, $gradiente_clave, $paleta_json
    ]);
    $mensaje = 'Look creado';
}

$_SESSION['flash'] = $result ? '✅ ' . $mensaje : '❌ Error al guardar';
$_SESSION['flash_type'] = $result ? 'success' : 'error';
header('Location: ../dresscode.php');
exit;
?>
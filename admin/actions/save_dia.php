<?php
// actions/save_dia.php - Guardar día del programa (con AJAX)
session_start();
require_once '../../db_config.php';

// Verificar sesión
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'No autorizado']);
    } else {
        header('Location: ../login.php');
    }
    exit;
}

if (empty($_POST['clave_dia']) || empty($_POST['nombre'])) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'La clave y el nombre son obligatorios']);
    } else {
        $_SESSION['flash'] = 'La clave y el nombre son obligatorios';
        $_SESSION['flash_type'] = 'error';
        header('Location: ../program.php');
    }
    exit;
}

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Error de conexión: ' . $e->getMessage()]);
    } else {
        $_SESSION['flash'] = 'Error de conexión: ' . $e->getMessage();
        $_SESSION['flash_type'] = 'error';
        header('Location: ../program.php');
    }
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$clave_dia = trim($_POST['clave_dia']);
$nombre = trim($_POST['nombre']);
$fecha = trim($_POST['fecha'] ?? '');
$tema = trim($_POST['tema'] ?? '');
$badge = trim($_POST['badge'] ?? '');
$badge_class = trim($_POST['badge_class'] ?? '');
$dresscode = trim($_POST['dresscode'] ?? '');

if ($id > 0) {
    $stmt = $pdo->prepare("
        UPDATE programa_dias SET 
            clave_dia = ?, nombre = ?, fecha = ?, tema = ?,
            badge = ?, badge_class = ?, dresscode = ?
        WHERE id = ?
    ");
    $result = $stmt->execute([$clave_dia, $nombre, $fecha, $tema, $badge, $badge_class, $dresscode, $id]);
    $mensaje = 'Día actualizado correctamente';
    $newId = $id;
} else {
    $stmt = $pdo->prepare("
        INSERT INTO programa_dias (clave_dia, nombre, fecha, tema, badge, badge_class, dresscode)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $result = $stmt->execute([$clave_dia, $nombre, $fecha, $tema, $badge, $badge_class, $dresscode]);
    $mensaje = 'Día creado correctamente';
    $newId = $pdo->lastInsertId();
}

$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest');

if ($result) {
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => $mensaje, 'id' => $newId]);
    } else {
        $_SESSION['flash'] = '✅ ' . $mensaje;
        $_SESSION['flash_type'] = 'success';
        header('Location: ../program.php');
    }
} else {
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Error al guardar el día']);
    } else {
        $_SESSION['flash'] = '❌ Error al guardar el día';
        $_SESSION['flash_type'] = 'error';
        header('Location: ../program.php');
    }
}
exit;
?>
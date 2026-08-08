<?php
// actions/save_horario.php - Guardar horario del programa (con AJAX)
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

if (empty($_POST['hora']) || empty($_POST['evento']) || empty($_POST['dia_id'])) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Hora, evento y día son obligatorios']);
    } else {
        $_SESSION['flash'] = 'Hora, evento y día son obligatorios';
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
$dia_id = (int)$_POST['dia_id'];
$hora = trim($_POST['hora']);
$evento = trim($_POST['evento']);
$ubicacion = trim($_POST['ubicacion'] ?? '');
$dot_color = trim($_POST['dot_color'] ?? 'muted');
$destacado = isset($_POST['destacado']) ? 1 : 0;

// Limpiar HTML del evento (permitir solo span con clase event-tag)
$evento = strip_tags($evento, '<span>');

if ($id > 0) {
    $stmt = $pdo->prepare("UPDATE programa_horarios SET hora = ?, evento = ?, ubicacion = ?, dot_color = ?, destacado = ? WHERE id = ?");
    $result = $stmt->execute([$hora, $evento, $ubicacion, $dot_color, $destacado, $id]);
    $mensaje = 'Horario actualizado correctamente';
    $newId = $id;
} else {
    $stmt = $pdo->prepare("SELECT MAX(orden) as max_orden FROM programa_horarios WHERE dia_id = ?");
    $stmt->execute([$dia_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $orden = ($row['max_orden'] ?? 0) + 1;
    $stmt = $pdo->prepare("INSERT INTO programa_horarios (dia_id, hora, evento, ubicacion, dot_color, destacado, orden) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $result = $stmt->execute([$dia_id, $hora, $evento, $ubicacion, $dot_color, $destacado, $orden]);
    $mensaje = 'Horario creado correctamente';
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
        header('Location: ../program.php?celebrate=1');
    }
} else {
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Error al guardar el horario']);
    } else {
        $_SESSION['flash'] = '❌ Error al guardar el horario';
        $_SESSION['flash_type'] = 'error';
        header('Location: ../program.php');
    }
}
exit;
?>
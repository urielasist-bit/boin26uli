<?php
// actions/save_curiosidad.php - Guardar curiosidad
session_start();
require_once '../../db_config.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: ../login.php');
    exit;
}

if (empty($_POST['texto'])) {
    $_SESSION['flash'] = 'El texto de la curiosidad es obligatorio';
    $_SESSION['flash_type'] = 'error';
    header('Location: ../curiosidades.php');
    exit;
}

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $_SESSION['flash'] = 'Error de conexión: ' . $e->getMessage();
    $_SESSION['flash_type'] = 'error';
    header('Location: ../curiosidades.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$texto = trim($_POST['texto']);

if ($id > 0) {
    $stmt = $pdo->prepare("UPDATE curiosidades SET texto = ? WHERE id = ?");
    $result = $stmt->execute([$texto, $id]);
    $mensaje = 'Curiosidad actualizada';
} else {
    $stmt = $pdo->query("SELECT MAX(orden) as max_orden FROM curiosidades");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $orden = ($row['max_orden'] ?? 0) + 1;
    
    $stmt = $pdo->prepare("INSERT INTO curiosidades (texto, orden) VALUES (?, ?)");
    $result = $stmt->execute([$texto, $orden]);
    $mensaje = 'Curiosidad creada';
}

$_SESSION['flash'] = $result ? '✅ ' . $mensaje : '❌ Error al guardar';
$_SESSION['flash_type'] = $result ? 'success' : 'error';
header('Location: ../curiosidades.php');
exit;
?>
<?php
// actions/delete_plato.php - Eliminar un plato (AJAX)
session_start();
require_once '../../db_config.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Error de conexión']);
    exit;
}

// Obtener el nombre para el mensaje
$stmt = $pdo->prepare("SELECT nombre FROM menu_platos WHERE id = ?");
$stmt->execute([$id]);
$nombre = $stmt->fetchColumn();

// Eliminar el plato
$stmt = $pdo->prepare("DELETE FROM menu_platos WHERE id = ?");
$result = $stmt->execute([$id]);

if ($result && $stmt->rowCount() > 0) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => "Plato '{$nombre}' eliminado correctamente"
    ]);
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'No se pudo eliminar el plato']);
}
exit;
?>
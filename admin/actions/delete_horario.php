<?php
// actions/delete_horario.php - Eliminar horario (AJAX)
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

$stmt = $pdo->prepare("SELECT evento FROM programa_horarios WHERE id = ?");
$stmt->execute([$id]);
$evento = $stmt->fetchColumn();

$stmt = $pdo->prepare("DELETE FROM programa_horarios WHERE id = ?");
$result = $stmt->execute([$id]);

if ($result && $stmt->rowCount() > 0) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => "Horario '{$evento}' eliminado correctamente"
    ]);
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'No se pudo eliminar el horario']);
}
exit;
?>
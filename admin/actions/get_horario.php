<?php
// actions/get_horario.php - Obtener datos de un horario (AJAX)
session_start();
require_once '../../db_config.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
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

$stmt = $pdo->prepare("SELECT * FROM programa_horarios WHERE id = ?");
$stmt->execute([$id]);
$horario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($horario) {
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'data' => $horario]);
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Horario no encontrado']);
}
exit;
?>
<?php
// actions/get_dia.php - Obtener datos de un día (AJAX)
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

$stmt = $pdo->prepare("SELECT * FROM programa_dias WHERE id = ?");
$stmt->execute([$id]);
$dia = $stmt->fetch(PDO::FETCH_ASSOC);

if ($dia) {
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'data' => $dia]);
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Día no encontrado']);
}
exit;
?>
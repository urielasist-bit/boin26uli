<?php
// actions/get_gift.php - Obtener datos de un regalo (AJAX)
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
    echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM regalos WHERE id = ?");
$stmt->execute([$id]);
$regalo = $stmt->fetch(PDO::FETCH_ASSOC);

if ($regalo) {
    // Escapar campos de texto
    $regalo['titulo'] = htmlspecialchars($regalo['titulo']);
    $regalo['descripcion'] = htmlspecialchars($regalo['descripcion']);
    $regalo['descripcion_larga'] = htmlspecialchars($regalo['descripcion_larga']);
    $regalo['badge'] = htmlspecialchars($regalo['badge']);
    $regalo['reserved_label'] = htmlspecialchars($regalo['reserved_label']);
    $regalo['direccion'] = htmlspecialchars($regalo['direccion']);
    $regalo['telefono'] = htmlspecialchars($regalo['telefono']);
    $regalo['email'] = htmlspecialchars($regalo['email']);
    // No escapamos campos JSON como servicios
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'data' => $regalo]);
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Regalo no encontrado']);
}
exit;
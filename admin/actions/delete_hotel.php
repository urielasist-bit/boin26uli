<?php
/**
 * delete_hotel.php - Eliminar hotel usando HotelService
 */
session_start();
require_once '../../db_config.php';
require_once '../includes/helpers/helpers.php';
require_once '../includes/core/BaseService.php';
require_once '../includes/services/HotelService.php';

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
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    registrarLog('Error de conexión en delete_hotel: ' . $e->getMessage(), 'error');
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Error de conexión']);
    exit;
}

$service = new HotelService($pdo);
$result = $service->delete($id);

header('Content-Type: application/json');
echo json_encode($result);
exit;
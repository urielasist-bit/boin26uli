<?php
/**
 * get_hotel.php - Obtener hotel usando HotelService
 */
session_start();
require_once '../../db_config.php';
require_once '../includes/helpers/helpers.php';
require_once '../includes/core/BaseService.php';
require_once '../includes/services/HotelService.php';

// Configurar respuesta JSON siempre
header('Content-Type: application/json');

// Verificar sesión
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    registrarLog('Error de conexión en get_hotel: ' . $e->getMessage(), 'error');
    echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos: ' . $e->getMessage()]);
    exit;
}

try {
    $service = new HotelService($pdo);
    $hotel = $service->getById($id);

    if ($hotel) {
        echo json_encode(['success' => true, 'data' => $hotel]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Hotel no encontrado']);
    }
} catch (PDOException $e) {
    registrarLog('Error PDO en get_hotel ID ' . $id . ': ' . $e->getMessage(), 'error');
    echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
} catch (Exception $e) {
    registrarLog('Error general en get_hotel ID ' . $id . ': ' . $e->getMessage(), 'error');
    echo json_encode(['success' => false, 'message' => 'Error al cargar el hotel: ' . $e->getMessage()]);
}
exit;
?>
<?php
/**
 * save_hotel.php - Guardar hotel usando HotelService
 */
session_start();
require_once '../../db_config.php';
require_once '../includes/helpers/helpers.php';
require_once '../includes/core/BaseService.php';
require_once '../includes/services/HotelService.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest');
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'No autorizado']);
    } else {
        header('Location: ../login.php');
    }
    exit;
}

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_TIMEOUT, 300);
    $pdo->exec("SET SESSION wait_timeout = 300");
} catch (PDOException $e) {
    registrarLog('Error de conexión en save_hotel: ' . $e->getMessage(), 'error');
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos']);
    exit;
}

// Procesar datos
$data = $_POST;
$files = $_FILES;

// --- CORRECCIÓN PARA ESTRELLAS ---
// Si viene 'puntuacion' como string de estrellas, lo dejamos tal cual.
// Si viene como número, lo convertimos a estrellas (por si acaso).
if (isset($data['puntuacion'])) {
    $puntuacion = $data['puntuacion'];
    // Si es numérico (1-5), lo convertimos a estrellas
    if (is_numeric($puntuacion) && $puntuacion >= 1 && $puntuacion <= 5) {
        $data['puntuacion'] = str_repeat('★', (int)$puntuacion);
    }
    // Si ya es string de estrellas, lo dejamos como está
}

// Procesar portada desde el hidden
if (isset($data['portada_idx'])) {
    $data['portada_idx'] = (int)$data['portada_idx'];
}

// Procesar galería actual
if (isset($data['galeria_actual'])) {
    // La galería se maneja en BaseService
}

// Procesar imágenes a eliminar
if (isset($data['imagenes_eliminar'])) {
    // Se maneja en BaseService
}

$service = new HotelService($pdo);
$result = $service->save($data, $files);

$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest');

if ($result['success']) {
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => $result['message'], 'id' => $result['id']]);
    } else {
        $_SESSION['flash'] = '✅ ' . $result['message'];
        $_SESSION['flash_type'] = 'success';
        header('Location: ../hotels.php');
    }
} else {
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $result['message']]);
    } else {
        $_SESSION['flash'] = '❌ ' . $result['message'];
        $_SESSION['flash_type'] = 'error';
        header('Location: ../hotels.php');
    }
}
exit;
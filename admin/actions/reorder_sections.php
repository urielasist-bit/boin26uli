<?php
// actions/reorder_sections.php - Guardar nuevo orden de secciones (AJAX)
session_start();
require_once '../../db_config.php';

// Verificar sesión
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

// Obtener el orden desde el POST (JSON string)
$orden_json = $_POST['orden'] ?? '';
if (empty($orden_json)) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'No se recibió el orden']);
    exit;
}

// Decodificar JSON a array
$orden = json_decode($orden_json, true);
if (!is_array($orden) || empty($orden)) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Formato de orden inválido']);
    exit;
}

// Asegurar que todos los valores sean enteros
$orden = array_map('intval', $orden);

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Error de conexión: ' . $e->getMessage()]);
    exit;
}

// Actualizar el orden de cada sección
$errores = 0;
foreach ($orden as $index => $id) {
    $nuevo_orden = $index + 1; // Comenzar desde 1
    $stmt = $pdo->prepare("UPDATE secciones SET orden = ? WHERE id = ?");
    $result = $stmt->execute([$nuevo_orden, $id]);
    if (!$result) $errores++;
}

if ($errores === 0) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'Orden actualizado correctamente'
    ]);
} else {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Error al actualizar algunas secciones'
    ]);
}
exit;
?>
<?php
// actions/toggle_section.php - Endpoint AJAX para cambiar estado de sección
session_start();
require_once '../../db_config.php';

// Verificar sesión
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

// Validar datos
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$activa = isset($_POST['activa']) ? (int)$_POST['activa'] : 0;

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

// Actualizar estado
$stmt = $pdo->prepare("UPDATE secciones SET activa = ? WHERE id = ?");
$result = $stmt->execute([$activa, $id]);

if ($result && $stmt->rowCount() > 0) {
    // Obtener el nombre de la sección para el mensaje
    $stmt2 = $pdo->prepare("SELECT nombre FROM secciones WHERE id = ?");
    $stmt2->execute([$id]);
    $nombre = $stmt2->fetchColumn();
    
    $estado = $activa ? 'activada' : 'desactivada';
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true, 
        'message' => "Sección '{$nombre}' {$estado} correctamente"
    ]);
} else {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false, 
        'message' => 'No se pudo actualizar el estado'
    ]);
}
?>
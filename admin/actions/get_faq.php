<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

$db_config_path = '../../db_config.php';
if (!file_exists($db_config_path)) {
    echo json_encode(['success' => false, 'message' => 'Archivo de configuración no encontrado']);
    exit;
}
require_once $db_config_path;

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos: ' . $e->getMessage()]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM faq_items WHERE id = ?");
    $stmt->execute([$id]);
    $faq = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($faq) {
        $faq['pregunta'] = htmlspecialchars($faq['pregunta'], ENT_QUOTES, 'UTF-8');
        $faq['tags'] = htmlspecialchars($faq['tags'], ENT_QUOTES, 'UTF-8');
        $faq['categoria'] = htmlspecialchars($faq['categoria'], ENT_QUOTES, 'UTF-8');
        echo json_encode(['success' => true, 'data' => $faq]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Pregunta no encontrada']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
}
exit;
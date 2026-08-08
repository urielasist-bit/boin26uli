<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

if (empty($_POST['pregunta']) || empty($_POST['respuesta'])) {
    echo json_encode(['success' => false, 'message' => 'La pregunta y la respuesta son obligatorias']);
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
    echo json_encode(['success' => false, 'message' => 'Error de conexión: ' . $e->getMessage()]);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$pregunta = trim($_POST['pregunta']);
$respuesta = trim($_POST['respuesta']);
$categoria = trim($_POST['categoria'] ?? 'llegada');
$tags = trim($_POST['tags'] ?? '');

$respuesta = strip_tags($respuesta, '<a><strong><em><u><br><p><ul><li><blockquote><ol><span><h1><h2><h3><h4><h5><h6><div>');
$tags = trim(preg_replace('/\s+/', ' ', $tags));

try {
    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE faq_items SET pregunta = ?, respuesta = ?, categoria = ?, tags = ? WHERE id = ?");
        $result = $stmt->execute([$pregunta, $respuesta, $categoria, $tags, $id]);
        $mensaje = 'Pregunta actualizada correctamente';
        $newId = $id;
    } else {
        $stmt = $pdo->query("SELECT MAX(orden) as max_orden FROM faq_items");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $orden = ($row['max_orden'] ?? 0) + 1;
        $stmt = $pdo->prepare("INSERT INTO faq_items (pregunta, respuesta, categoria, tags, orden) VALUES (?, ?, ?, ?, ?)");
        $result = $stmt->execute([$pregunta, $respuesta, $categoria, $tags, $orden]);
        $mensaje = 'Pregunta creada correctamente';
        $newId = $pdo->lastInsertId();
    }

    if ($result) {
        echo json_encode(['success' => true, 'message' => $mensaje, 'id' => $newId]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al guardar la pregunta']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
}
exit;
<?php
// actions/save_gift.php - Guardar regalo (con precio mejorado)
session_start();
require_once '../../db_config.php';

// Verificar sesión
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'No autorizado']);
    } else {
        header('Location: ../login.php');
    }
    exit;
}

// Validar campos obligatorios
if (empty($_POST['titulo']) || empty($_POST['categoria'])) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'El título y la categoría son obligatorios']);
    } else {
        $_SESSION['flash'] = 'El título y la categoría son obligatorios';
        $_SESSION['flash_type'] = 'error';
        header('Location: ../gifts.php');
    }
    exit;
}

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Error de conexión: ' . $e->getMessage()]);
    } else {
        $_SESSION['flash'] = 'Error de conexión: ' . $e->getMessage();
        $_SESSION['flash_type'] = 'error';
        header('Location: ../gifts.php');
    }
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$titulo = trim($_POST['titulo']);
$categoria = trim($_POST['categoria']);
$descripcion = trim($_POST['descripcion'] ?? '');
$descripcion_larga = trim($_POST['descripcion_larga'] ?? '');
$badge = trim($_POST['badge'] ?? '');
$badge_class = trim($_POST['badge_class'] ?? 'popular');
$icon = trim($_POST['icon'] ?? 'fa-gift');
$gradiente_clave = trim($_POST['gradiente_clave'] ?? 'card_1');
$reserved_label = trim($_POST['reserved_label'] ?? 'reservados');
$direccion = trim($_POST['direccion'] ?? '');
$coordenadas = trim($_POST['coordenadas'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$email = trim($_POST['email'] ?? '');
$servicios = trim($_POST['servicios'] ?? '');
$imagen_actual = trim($_POST['imagen_actual'] ?? '');

// --- PROCESAR PRECIO ---
$precio_raw = isset($_POST['precio']) ? trim($_POST['precio']) : '';
$precio = $precio_raw; // Ya viene formateado desde el JS (ej: "$1,000")

// Si no tiene formato, intentar extraer número
if (empty($precio)) {
    $precio_num_raw = isset($_POST['precio_num']) ? trim($_POST['precio_num']) : '';
    if (!empty($precio_num_raw) && is_numeric($precio_num_raw)) {
        $precio = '$' . number_format((float)$precio_num_raw, 0, '.', ',');
    }
}

// --- Manejo de imagen ---
$upload_dir = '../../assets/img/regalos/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

$imagen_nueva = '';
if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
    $nombre_archivo = uniqid('regalo_') . '.' . $ext;
    $ruta_destino = $upload_dir . $nombre_archivo;
    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino)) {
        $imagen_nueva = 'assets/img/regalos/' . $nombre_archivo;
        // Si hay imagen anterior y no es la misma, eliminar la anterior
        if (!empty($imagen_actual) && $imagen_actual !== $imagen_nueva) {
            $archivo_anterior = '../../' . $imagen_actual;
            if (file_exists($archivo_anterior)) {
                unlink($archivo_anterior);
            }
        }
    }
}

// Si se subió nueva imagen, usarla; si no, mantener la actual
$imagen_final = !empty($imagen_nueva) ? $imagen_nueva : $imagen_actual;

// Validar coordenadas si se proporcionan
if (!empty($coordenadas)) {
    if (!preg_match('/^-?\d+(\.\d+)?,\s*-?\d+(\.\d+)?$/', $coordenadas)) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Formato de coordenadas inválido (usa lat, lng)']);
        } else {
            $_SESSION['flash'] = 'Formato de coordenadas inválido';
            $_SESSION['flash_type'] = 'error';
            header('Location: ../gifts.php');
        }
        exit;
    }
}

if ($id > 0) {
    // Actualizar
    $stmt = $pdo->prepare("
        UPDATE regalos SET 
            titulo = ?, categoria = ?, precio = ?, descripcion = ?, descripcion_larga = ?,
            badge = ?, badge_class = ?, icon = ?, gradiente_clave = ?,
            reserved_label = ?, imagen = ?, direccion = ?, coordenadas = ?,
            telefono = ?, email = ?, servicios = ?
        WHERE id = ?
    ");
    $result = $stmt->execute([
        $titulo, $categoria, $precio, $descripcion, $descripcion_larga,
        $badge, $badge_class, $icon, $gradiente_clave,
        $reserved_label, $imagen_final, $direccion, $coordenadas,
        $telefono, $email, $servicios, $id
    ]);
    $mensaje = 'Regalo actualizado correctamente';
    $newId = $id;
} else {
    // Insertar nuevo
    $stmt = $pdo->query("SELECT MAX(orden) as max_orden FROM regalos");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $orden = ($row['max_orden'] ?? 0) + 1;
    
    $stmt = $pdo->prepare("
        INSERT INTO regalos (
            titulo, categoria, precio, descripcion, descripcion_larga,
            badge, badge_class, icon, gradiente_clave, reserved_label,
            imagen, direccion, coordenadas, telefono, email, servicios, orden
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $result = $stmt->execute([
        $titulo, $categoria, $precio, $descripcion, $descripcion_larga,
        $badge, $badge_class, $icon, $gradiente_clave, $reserved_label,
        $imagen_final, $direccion, $coordenadas, $telefono, $email, $servicios, $orden
    ]);
    $mensaje = 'Regalo creado correctamente';
    $newId = $pdo->lastInsertId();
}

$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest');

if ($result) {
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => $mensaje,
            'id' => $newId
        ]);
    } else {
        $_SESSION['flash'] = '✅ ' . $mensaje;
        $_SESSION['flash_type'] = 'success';
        header('Location: ../gifts.php');
    }
} else {
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Error al guardar el regalo']);
    } else {
        $_SESSION['flash'] = '❌ Error al guardar el regalo';
        $_SESSION['flash_type'] = 'error';
        header('Location: ../gifts.php');
    }
}
exit;
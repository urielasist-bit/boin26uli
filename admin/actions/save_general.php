<?php
// actions/save_general.php - Guardar configuración general (con limpieza HTML)
session_start();
require_once '../../db_config.php';

// Verificar sesión
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: ../login.php');
    exit;
}

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $_SESSION['flash'] = 'Error de conexión: ' . $e->getMessage();
    $_SESSION['flash_type'] = 'error';
    header('Location: ../config-general.php');
    exit;
}

// ============================================================
// FUNCIÓN DE LIMPIEZA HTML (Permitir solo etiquetas seguras)
// ============================================================
function limpiarHTML($texto) {
    // Permitir solo estas etiquetas y atributos
    return strip_tags($texto, '<span><strong><em><u><a><br><p><ul><li><blockquote><ol>');
}

// ============================================================
// RECORRER TODOS LOS CAMPOS POST
// ============================================================
$errores = 0;
foreach ($_POST as $clave => $valor) {
    // Saltar campos del sistema
    if (in_array($clave, ['submit', 'action'])) continue;
    
    // Limpiar valor
    $valor = trim($valor);
    
    // Si es un campo de texto largo, limpiar HTML
    $campos_largos = ['WELCOME_TEXT', 'RSVP_SUBTITLE', 'GIFTS_THANKS_TEXT', 'HISTORIA_PAREJA', 'RINCON_PULLQUOTE'];
    if (in_array($clave, $campos_largos)) {
        $valor = limpiarHTML($valor);
    } else {
        // Para el resto, solo eliminar etiquetas peligrosas pero mantener texto plano
        $valor = strip_tags($valor);
    }
    
    // Verificar si la clave ya existe
    $stmt = $pdo->prepare("SELECT id FROM config_general WHERE clave = ?");
    $stmt->execute([$clave]);
    $exists = $stmt->fetch();
    
    if ($exists) {
        // Actualizar
        $stmt = $pdo->prepare("UPDATE config_general SET valor = ? WHERE clave = ?");
        $result = $stmt->execute([$valor, $clave]);
    } else {
        // Insertar
        $stmt = $pdo->prepare("INSERT INTO config_general (clave, valor) VALUES (?, ?)");
        $result = $stmt->execute([$clave, $valor]);
    }
    
    if (!$result) $errores++;
}

if ($errores === 0) {
    $_SESSION['flash'] = '✅ Configuración guardada correctamente.';
    $_SESSION['flash_type'] = 'success';
    $_SESSION['flash_toast'] = '✅ Configuración guardada correctamente.';
} else {
    $_SESSION['flash'] = '⚠️ Se encontraron errores al guardar algunos campos.';
    $_SESSION['flash_type'] = 'error';
}

header('Location: ../config-general.php?celebrate=1');
exit;
?>
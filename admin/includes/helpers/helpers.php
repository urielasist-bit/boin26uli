<?php
/**
 * helpers.php - Funciones auxiliares (logs, sanitización, etc.)
 */

/**
 * Registrar mensaje en log
 */
function registrarLog($mensaje, $nivel = 'info')
{
    $logDir = __DIR__ . '/../../logs/';
    if (!file_exists($logDir)) mkdir($logDir, 0755, true);
    $fecha = date('Y-m-d H:i:s');
    $entrada = "[$fecha] [$nivel] $mensaje" . PHP_EOL;
    file_put_contents($logDir . 'admin_errors.log', $entrada, FILE_APPEND);
}

/**
 * Sanitizar texto (eliminar etiquetas HTML)
 */
function sanitizarTexto($input)
{
    return strip_tags(trim($input));
}

/**
 * Sanitizar HTML permitiendo etiquetas seguras
 */
function sanitizarHTML($input)
{
    return strip_tags($input, '<p><br><strong><em><ul><li><a><span><div><h1><h2><h3><h4><h5><h6>');
}

/**
 * Cargar configuración de una sección
 */
function cargarConfigSeccion($seccion)
{
    $archivo = __DIR__ . '/../config/secciones/' . $seccion . '.config.php';
    if (file_exists($archivo)) {
        return require $archivo;
    }
    return null;
}

/**
 * Obtener valor de una variable de configuración
 */
function obtenerConfig($seccion, $clave, $default = null)
{
    $config = cargarConfigSeccion($seccion);
    return isset($config[$clave]) ? $config[$clave] : $default;
}

/**
 * Validar coordenadas (formato lat, lng)
 */
function validarCoordenadas($coordenadas)
{
    return preg_match('/^-?\d+(\.\d+)?,\s*-?\d+(\.\d+)?$/', $coordenadas);
}

/**
 * Formatear precio con coma en miles
 */
function formatearPrecio($numero)
{
    if ($numero > 0) {
        return 'Desde $' . number_format($numero, 0, '.', ',') . ' por noche';
    }
    return '';
}

/**
 * Formatear disponibilidad
 */
function formatearDisponibilidad($numero)
{
    if ($numero > 0) {
        return '⭐ ' . $numero . ' habitaciones disponibles';
    }
    return '';
}
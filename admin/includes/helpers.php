<?php
// helpers.php - Funciones auxiliares para el panel de administración

/**
 * Registrar mensaje en log
 */
function registrarLog($mensaje, $nivel = 'info') {
    $logDir = __DIR__ . '/../../logs/';
    if (!file_exists($logDir)) mkdir($logDir, 0755, true);
    $fecha = date('Y-m-d H:i:s');
    $entrada = "[$fecha] [$nivel] $mensaje" . PHP_EOL;
    file_put_contents($logDir . 'admin_errors.log', $entrada, FILE_APPEND);
}

/**
 * Sanitizar texto (eliminar etiquetas HTML)
 */
function sanitizarTexto($input) {
    return strip_tags(trim($input));
}

/**
 * Sanitizar HTML permitiendo etiquetas seguras
 */
function sanitizarHTML($input) {
    return strip_tags($input, '<p><br><strong><em><ul><li><a><span><div>');
}

/**
 * Generar miniatura con GD
 */
function generarThumbnail($origen, $destino, $ancho, $alto) {
    $info = getimagesize($origen);
    if (!$info) throw new Exception('No se pudo obtener información de la imagen');
    list($origW, $origH, $tipo) = $info;
    
    // Crear imagen de origen según tipo
    switch ($tipo) {
        case IMAGETYPE_JPEG: $src = imagecreatefromjpeg($origen); break;
        case IMAGETYPE_PNG:  $src = imagecreatefrompng($origen); break;
        case IMAGETYPE_GIF:  $src = imagecreatefromgif($origen); break;
        case IMAGETYPE_WEBP: $src = imagecreatefromwebp($origen); break;
        default: throw new Exception('Tipo de imagen no soportado');
    }
    
    // Calcular proporciones
    $ratio = min($ancho / $origW, $alto / $origH);
    $nuevoAncho = round($origW * $ratio);
    $nuevoAlto = round($origH * $ratio);
    
    // Crear lienzo y escalar
    $thumb = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
    imagecopyresampled($thumb, $src, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $origW, $origH);
    
    // Guardar según tipo
    switch ($tipo) {
        case IMAGETYPE_JPEG: imagejpeg($thumb, $destino, 85); break;
        case IMAGETYPE_PNG:  imagepng($thumb, $destino, 8); break;
        case IMAGETYPE_GIF:  imagegif($thumb, $destino); break;
        case IMAGETYPE_WEBP: imagewebp($thumb, $destino, 85); break;
    }
    
    imagedestroy($src);
    imagedestroy($thumb);
}
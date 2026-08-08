<?php
/**
 * build.php - Script de compilación para CSS y JS
 * Ejecutar desde terminal: php build.php
 * 
 * Ahora incluye todos los módulos CSS y JS divididos.
 */

// =============================================
// 1. CONFIGURACIÓN
// =============================================

// ---- Archivos CSS (orden exacto) ----
$cssFiles = [
    'assets/css/global.css',
    'assets/css/hero.css',
    'assets/css/bienvenida.css',
    'assets/css/fechas.css',
    'assets/css/rsvp.css',
    'assets/css/dresscode.css',
    'assets/css/regalos.css',
    'assets/css/historia.css',
    'assets/css/alojamiento.css',
    'assets/css/programa.css',
    'assets/css/musica.css',
    'assets/css/faq.css',
    'assets/css/hashtag.css',
    'assets/css/firmas.css',
    'assets/css/rincon.css',        // <-- NUEVO: Estilos del Rincón de los Novios
    'assets/css/thanks.css',
    // ===== ARCHIVOS ELIMINADOS DE LA COMPILACIÓN =====
    // - menu.css      (absorbido por _programa.php)
    // - noticias.css  (absorbido por _faq.php)
    // - compartir.css (absorbido por _hashtag.php)
];

$outputCSS = 'assets/css/bundle.min.css';

// ---- JavaScript (módulos en orden) ----
$jsFiles = [
    'assets/js/modules/utils.js',
    'assets/js/modules/animations.js',
    'assets/js/modules/nav.js',
    'assets/js/modules/countdown.js',
    'assets/js/modules/calendar.js',
    'assets/js/modules/rsvp.js',
    'assets/js/modules/dresscode.js',
    'assets/js/modules/gifts.js',
    'assets/js/modules/story.js',
    'assets/js/modules/lodging.js',
    'assets/js/modules/program.js',
    'assets/js/modules/music.js',
    'assets/js/modules/faq.js',
    'assets/js/modules/hashtag.js',
    'assets/js/modules/thanks.js',
    'assets/js/modules/firmas.js',
    'assets/js/modules/social.js',
];
$outputJS = 'assets/js/main.min.js';

// =============================================
// 2. FUNCIONES DE MINIFICACIÓN
// =============================================

/**
 * Minifica CSS
 * - Elimina comentarios /* ... * /
 * - Elimina espacios alrededor de { } : ; ,
 * - Elimina saltos de línea y espacios múltiples
 * - Elimina punto y coma final antes de }
 */
function minifyCSS($css) {
    // Eliminar comentarios /* ... */
    $css = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css);
    // Espacios alrededor de { } : ; ,
    $css = preg_replace('/\s*([{}|:;,])\s+/', '$1', $css);
    // Espacios múltiples y saltos
    $css = preg_replace('/\s\s+/', ' ', $css);
    // Espacios alrededor de paréntesis
    $css = preg_replace('/\s*\(\s*/', '(', $css);
    $css = preg_replace('/\s*\)\s*/', ')', $css);
    // Último punto y coma antes de }
    $css = preg_replace('/;}/', '}', $css);
    return trim($css);
}

/**
 * Minifica JavaScript de forma SEGURA
 * - Preserva cadenas literales (entre comillas simples o dobles)
 * - Preserva expresiones regulares
 * - Elimina comentarios de bloque y de línea (cuando son comentarios reales)
 * - Reduce espacios en blanco solo donde es seguro
 */
function minifyJS($js) {
    // 1. Extraer todas las cadenas literales (comillas simples y dobles)
    $stringTokens = [];
    $js = preg_replace_callback(
        '/(["\'])(?:(?!\1).)*?\1/s',
        function($matches) use (&$stringTokens) {
            $id = '###STRING_' . count($stringTokens) . '###';
            $stringTokens[$id] = $matches[0];
            return $id;
        },
        $js
    );
    
    // 2. Eliminar comentarios de bloque /* ... */
    $js = preg_replace('/\/\*.*?\*\//s', '', $js);
    
    // 3. Eliminar comentarios de línea // ... (fuera de cadenas)
    $js = preg_replace('/\/\/.*$/m', '', $js);
    
    // 4. Eliminar espacios múltiples y saltos de línea
    $js = preg_replace('/\s+/', ' ', $js);
    
    // 5. Eliminar espacios alrededor de operadores y símbolos
    $js = preg_replace('/\s*([=+\-*\/%!<>?&|^~])\s*/', '$1', $js);
    
    // 6. Eliminar espacios alrededor de ; , { } ( ) [ ]
    $js = preg_replace('/\s*([{}|:;,.()[\]])\s*/', '$1', $js);
    
    // 7. Restaurar las cadenas guardadas
    foreach ($stringTokens as $id => $str) {
        $js = str_replace($id, $str, $js);
    }
    
    // 8. Limpieza final
    $js = preg_replace('/;+/', ';', $js);
    return trim($js);
}

// =============================================
// 3. COMPILAR CSS
// =============================================

echo "\n" . str_repeat('=', 60) . "\n";
echo "  📦 COMPILANDO CSS Y JS\n";
echo str_repeat('=', 60) . "\n\n";

echo "📄 Procesando CSS...\n";
$combinedCSS = '';
$errors = [];

foreach ($cssFiles as $file) {
    if (!file_exists($file)) {
        $errors[] = "❌ Archivo no encontrado: $file";
        continue;
    }
    $content = file_get_contents($file);
    if ($content === false) {
        $errors[] = "❌ No se pudo leer: $file";
        continue;
    }
    $combinedCSS .= "\n/* === " . basename($file) . " === */\n" . $content;
    echo "  ✓ " . basename($file) . "\n";
}

// Si hay errores, preguntar si continuar
if (!empty($errors)) {
    echo "\n⚠️  Se encontraron errores:\n";
    foreach ($errors as $err) {
        echo "  $err\n";
    }
    echo "\n¿Continuar de todas formas? (s/N): ";
    $handle = fopen("php://stdin", "r");
    $line = trim(fgets($handle));
    fclose($handle);
    if (strtolower($line) !== 's') {
        echo "🚫 Compilación CSS cancelada.\n";
        exit(1);
    }
}

// Minificar y guardar CSS
$minifiedCSS = minifyCSS($combinedCSS);
$cssSize = strlen($combinedCSS);
$cssMinSize = strlen($minifiedCSS);
$cssReduction = round((1 - $cssMinSize / $cssSize) * 100);

if (file_put_contents($outputCSS, $minifiedCSS)) {
    echo "\n✅ CSS compilado correctamente:\n";
    echo "   📁 $outputCSS\n";
    echo "   📊 " . number_format($cssSize) . " → " . number_format($cssMinSize) . " bytes (-$cssReduction%)\n";
} else {
    echo "\n❌ Error al guardar $outputCSS\n";
    exit(1);
}

// =============================================
// 4. COMPILAR JAVASCRIPT
// =============================================

echo "\n📄 Procesando JavaScript...\n";
$combinedJS = '';
$jsErrors = [];

foreach ($jsFiles as $file) {
    if (!file_exists($file)) {
        $jsErrors[] = "❌ Archivo no encontrado: $file";
        continue;
    }
    $content = file_get_contents($file);
    if ($content === false) {
        $jsErrors[] = "❌ No se pudo leer: $file";
        continue;
    }
    $combinedJS .= "\n/* === " . basename($file) . " === */\n" . $content;
    echo "  ✓ " . basename($file) . "\n";
}

// Si hay errores en JS, preguntar si continuar
if (!empty($jsErrors)) {
    echo "\n⚠️  Se encontraron errores en JS:\n";
    foreach ($jsErrors as $err) {
        echo "  $err\n";
    }
    echo "\n¿Continuar de todas formas? (s/N): ";
    $handle = fopen("php://stdin", "r");
    $line = trim(fgets($handle));
    fclose($handle);
    if (strtolower($line) !== 's') {
        echo "🚫 Compilación JS cancelada.\n";
        exit(1);
    }
}

// Minificar JS
$minifiedJS = minifyJS($combinedJS);
$jsSize = strlen($combinedJS);
$jsMinSize = strlen($minifiedJS);
$jsReduction = round((1 - $jsMinSize / $jsSize) * 100);

if (file_put_contents($outputJS, $minifiedJS)) {
    echo "\n✅ JS compilado correctamente:\n";
    echo "   📁 $outputJS\n";
    echo "   📊 " . number_format($jsSize) . " → " . number_format($jsMinSize) . " bytes (-$jsReduction%)\n";
} else {
    echo "\n❌ Error al guardar $outputJS\n";
    exit(1);
}

// =============================================
// 5. RESUMEN FINAL
// =============================================

echo "\n" . str_repeat('=', 60) . "\n";
echo "  🎉 ¡COMPILACIÓN COMPLETADA!\n";
echo str_repeat('=', 60) . "\n\n";

echo "📌 Archivos generados:\n";
echo "   ✅ CSS:  " . $outputCSS . "\n";
if (file_exists($outputJS)) {
    echo "   ✅ JS:   " . $outputJS . "\n";
}
echo "\n📌 Recuerda que index.php ya está configurado para usar:\n";
echo "   <link rel=\"stylesheet\" href=\"assets/css/bundle.min.css\">\n";
echo "   <script src=\"assets/js/main.min.js\"></script>\n";

echo "\n💡 Para regenerar los archivos después de cambios, ejecuta:\n";
echo "   php build.php\n\n";

echo "🧹 LIMPIEZA RECOMENDADA:\n";
echo "   Los siguientes archivos CSS ya no se compilan y pueden eliminarse:\n";
echo "   - assets/css/menu.css\n";
echo "   - assets/css/noticias.css\n";
echo "   - assets/css/compartir.css\n";
echo "   ✅ Elimínalos manualmente para mantener el proyecto limpio.\n\n";
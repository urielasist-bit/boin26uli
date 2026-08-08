<?php
// test_secciones.php - Diagnóstico de secciones activas
require_once 'config.php';

echo "<h2>🔍 Diagnóstico de Secciones Activas</h2>";
echo "<pre>";
echo "SECCIONES ACTIVAS desde config.php:\n";
print_r($SECCIONES_ACTIVAS);
echo "\n";

// Verificar en la BD directamente
echo "Verificación directa desde la BD:\n";
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT id, clave, activa FROM secciones ORDER BY orden");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $estado = $row['activa'] ? '✅ ACTIVA' : '❌ INACTIVA';
        echo "ID: {$row['id']} | Clave: {$row['clave']} | {$estado}\n";
    }
} catch (PDOException $e) {
    echo "Error en BD: " . $e->getMessage();
}
echo "</pre>";
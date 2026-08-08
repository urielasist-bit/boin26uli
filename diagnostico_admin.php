<?php
// diagnostico_admin.php - Verifica el estado de la tabla admins
require_once 'db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Error de conexión: " . $e->getMessage());
}

// Verificar si la tabla existe
try {
    $pdo->query("SELECT 1 FROM admins LIMIT 1");
    echo "✅ La tabla 'admins' existe.\n\n";
} catch (PDOException $e) {
    die("❌ La tabla 'admins' NO existe. Crea la base de datos primero.\n");
}

// Contar registros
$count = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
echo "📊 Total de administradores: $count\n\n";

if ($count == 0) {
    echo "⚠️ No hay administradores. Ejecuta setup_admin.php.\n";
} else {
    // Mostrar usuarios (ocultando hash por seguridad)
    $stmt = $pdo->query("SELECT id, username FROM admins");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "👤 ID: {$row['id']} - Usuario: {$row['username']}\n";
    }
    echo "\n✅ Si ves tu usuario, prueba login con: admin / admin123\n";
}
?>
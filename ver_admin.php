<?php
// ver_admin.php - Muestra todos los administradores en la tabla
require_once 'db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Error de conexión: " . $e->getMessage());
}

$stmt = $pdo->query("SELECT * FROM admins");
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>📋 Lista de administradores en la tabla 'admins'</h3>";
echo "<pre>";
if (empty($admins)) {
    echo "❌ NO HAY NINGÚN ADMINISTRADOR.\n";
    echo "Ejecuta setup_admin.php para crear uno.\n";
} else {
    foreach ($admins as $row) {
        echo "ID: " . $row['id'] . "\n";
        echo "Usuario: '" . $row['username'] . "'\n";
        echo "Hash: " . substr($row['password_hash'], 0, 20) . "...\n";
        echo str_repeat("-", 30) . "\n";
    }
}
echo "</pre>";
echo "<p>🔑 Si ves un usuario, intenta hacer login con ese nombre exacto y contraseña 'admin123'.</p>";
echo "<p>⚠️ Si ves que el username tiene espacios o mayúsculas, cópialo exactamente.</p>";
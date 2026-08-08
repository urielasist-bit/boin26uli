<?php
// update_hash.php - Actualiza el hash de la contraseña del admin
// Ejecutar UNA SOLA VEZ y luego ELIMINAR

require_once 'db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Error de conexión: " . $e->getMessage());
}

// Hash correcto para 'admin123'
$hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

// Actualizar el usuario admin
$stmt = $pdo->prepare("UPDATE admins SET password_hash = ? WHERE username = 'admin'");
$stmt->execute([$hash]);

if ($stmt->rowCount() > 0) {
    echo "✅ Hash actualizado correctamente para el usuario 'admin'.\n";
    echo "🔐 Contraseña: admin123\n\n";
    echo "Ahora puedes eliminar este archivo.\n";
} else {
    echo "⚠️ No se encontró el usuario 'admin'. Ejecuta setup_admin.php primero.\n";
}
?>
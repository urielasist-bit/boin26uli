<?php
require_once 'db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Error de conexión: " . $e->getMessage());
}

// Verificar si ya existe
$stmt = $pdo->query("SELECT COUNT(*) FROM admins");
if ($stmt->fetchColumn() > 0) {
    die("⚠️ Ya hay administradores. No es necesario ejecutar esto.");
}

// Hash para 'admin123'
$hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

$stmt = $pdo->prepare("INSERT INTO admins (username, password_hash) VALUES (?, ?)");
$stmt->execute(['admin', $hash]);

echo "✅ Usuario 'admin' creado con contraseña 'admin123'.\n";
echo "⚠️ ELIMINA ESTE ARCHIVO AHORA.\n";
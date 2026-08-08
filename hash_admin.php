<?php
// hash_admin.php - Genera un nuevo hash para 'admin123' y actualiza la BD
require_once 'db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Error de conexión: " . $e->getMessage());
}

// La contraseña que queremos usar
$password = 'admin123';

// Generar un NUEVO hash con PHP (siempre correcto)
$nuevo_hash = password_hash($password, PASSWORD_DEFAULT);

echo "🔑 Nuevo hash generado para '$password':\n";
echo $nuevo_hash . "\n\n";

// Verificar si existe el usuario 'admin'
$stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
$stmt->execute(['admin']);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if ($admin) {
    // Actualizar el hash
    $stmt = $pdo->prepare("UPDATE admins SET password_hash = ? WHERE username = 'admin'");
    $stmt->execute([$nuevo_hash]);
    echo "✅ Hash actualizado correctamente para el usuario 'admin'.\n";
} else {
    // Si no existe, lo creamos
    $stmt = $pdo->prepare("INSERT INTO admins (username, password_hash) VALUES (?, ?)");
    $stmt->execute(['admin', $nuevo_hash]);
    echo "✅ Usuario 'admin' creado con la nueva contraseña.\n";
}

echo "\n🔑 Ahora puedes hacer login con:\n";
echo "   Usuario: admin\n";
echo "   Contraseña: admin123\n";
echo "\n⚠️ ELIMINA ESTE ARCHIVO AHORA.\n";
<?php
require_once 'db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Error de conexión: " . $e->getMessage());
}

$username = 'admin';
$password = 'admin123'; // La contraseña que estás probando

$stmt = $pdo->prepare("SELECT password_hash FROM admins WHERE username = ?");
$stmt->execute([$username]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row) {
    if (password_verify($password, $row['password_hash'])) {
        echo "✅ La contraseña ES CORRECTA. El login debería funcionar.\n";
    } else {
        echo "❌ La contraseña NO COINCIDE con el hash.\n";
        echo "Estás usando: '$password'\n";
        echo "Prueba con 'admin123' exactamente (sin comillas).\n";
    }
} else {
    echo "❌ Usuario '$username' no encontrado.\n";
}
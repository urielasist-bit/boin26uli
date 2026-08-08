<?php
require_once 'db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Error: " . $e->getMessage());
}

$password = 'admin123';

$stmt = $pdo->prepare("SELECT password_hash FROM admins WHERE username = 'admin'");
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row && password_verify($password, $row['password_hash'])) {
    echo "✅ ¡LA CONTRASEÑA ES CORRECTA! El login funcionará.\n";
} else {
    echo "❌ Sigue sin coincidir. Revisa el script hash_admin.php.\n";
}
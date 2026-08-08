<?php
session_start();
require_once '../../db_config.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    header('Location: ../login.php?error=Usuario y contraseña son requeridos');
    exit;
}

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    header('Location: ../login.php?error=Error de conexión a la base de datos');
    exit;
}

$stmt = $pdo->prepare("SELECT id, username, password_hash FROM admins WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['admin_logged'] = true;
    $_SESSION['admin_id'] = $user['id'];
    $_SESSION['admin_user'] = $user['username'];
    header('Location: ../dashboard.php');
    exit;
} else {
    header('Location: ../login.php?error=Usuario o contraseña incorrectos');
    exit;
}
?>
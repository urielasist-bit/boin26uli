<?php
// migrar_hoteles.php - Migrar estructura de hoteles (precio, puntuacion, servicios)
// Ejecutar UNA SOLA VEZ desde terminal o navegador, luego eliminar.
require_once 'db_config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}

// 1. Agregar columnas numéricas (temporales)
$pdo->exec("ALTER TABLE hoteles ADD COLUMN precio_num DECIMAL(10,2) DEFAULT 0");
$pdo->exec("ALTER TABLE hoteles ADD COLUMN puntuacion_num DECIMAL(2,1) DEFAULT 0");

// 2. Migrar datos existentes
$hoteles = $pdo->query("SELECT id, precio, puntuacion FROM hoteles")->fetchAll();
$stmt = $pdo->prepare("UPDATE hoteles SET precio_num = ?, puntuacion_num = ? WHERE id = ?");
foreach ($hoteles as $h) {
    $precio = 0;
    if (preg_match('/\$(\d+)/', $h['precio'], $m)) $precio = (int)$m[1];
    $puntuacion = strlen($h['puntuacion'] ?? '');
    $stmt->execute([$precio, $puntuacion, $h['id']]);
}

echo "✅ Migración de precio y puntuación completada.\n";

// 3. Opcional: normalizar servicios (convertir CSV a JSON array)
// Esto depende de si quieres migrar, pero recomiendo dejar el campo servicios como JSON.
// Para ello, puedes hacer:
$pdo->exec("ALTER TABLE hoteles ADD COLUMN servicios_json JSON");
$hoteles = $pdo->query("SELECT id, servicios FROM hoteles")->fetchAll();
$stmt = $pdo->prepare("UPDATE hoteles SET servicios_json = ? WHERE id = ?");
foreach ($hoteles as $h) {
    $arr = array_map('trim', explode(',', $h['servicios'] ?? ''));
    $arr = array_filter($arr);
    $json = json_encode(array_values($arr));
    $stmt->execute([$json, $h['id']]);
}
echo "✅ Servicios migrados a JSON.\n";

// 4. Renombrar columnas antiguas (opcional, mantenerlas o eliminarlas)
// $pdo->exec("ALTER TABLE hoteles DROP COLUMN precio, DROP COLUMN puntuacion, DROP COLUMN servicios");
// $pdo->exec("ALTER TABLE hoteles CHANGE COLUMN precio_num precio DECIMAL(10,2)");
// $pdo->exec("ALTER TABLE hoteles CHANGE COLUMN puntuacion_num puntuacion DECIMAL(2,1)");
// $pdo->exec("ALTER TABLE hoteles CHANGE COLUMN servicios_json servicios JSON");

echo "✅ Migración completada. Ahora elimina este archivo.\n";
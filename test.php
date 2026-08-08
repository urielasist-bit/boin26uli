<?php
// test.php - Para depurar la carga de config
include 'config.php';

echo "<pre>";
echo "NOVIA: " . ($NOVIA ?? 'NO DEFINIDA') . "\n";
echo "COLOR_GOLD: " . ($COLOR_GOLD ?? 'NO DEFINIDO') . "\n";
echo "SECCIONES ACTIVAS: " . print_r($SECCIONES_ACTIVAS, true) . "\n";
echo "HOTELES: " . count($HOTEL_DATA ?? []) . "\n";
echo "REGALOS: " . count($GIFTS_DATA ?? []) . "\n";
echo "</pre>";
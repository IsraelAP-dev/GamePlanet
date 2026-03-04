<?php
// conexion.php - Usar mysqli (consistente con el resto de archivos)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "gameplanet";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}

// Forzar UTF-8 (utf8mb4 recomendado)
$conn->set_charset("utf8mb4");

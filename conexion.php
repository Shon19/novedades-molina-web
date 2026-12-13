<?php
$host = "127.0.0.1";
$port = "3307";
$db = "electronica";
$user = "root";
$pass = ""; // Escribe aquí la contraseña de tu MySQL local (no la subas a GitHub)

try {
    $conexion = new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexión exitosa a Electrónica";
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>

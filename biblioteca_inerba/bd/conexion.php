<?php
// Configuración de la base de datos
$servername = "localhost";
$username = "root"; // Reemplaza con tu usuario de MySQL (por lo general, 'root')
$dbname = "biblioteca_inerba"; // Reemplaza con el nombre de tu base de datos

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    // Establece el modo de error de PDO a excepción
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
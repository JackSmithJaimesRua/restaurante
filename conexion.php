<?php
$servername = "localhost";
$username = "root";
$password = ""; // Contraseña en blanco para desarrollo local
$database = "mi_restaurante";

$port = 33065; 

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database, $port);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if (!$conn->set_charset("utf8")) {
    die("Error cargando el conjunto de caracteres utf8: " . $conn->error);
}

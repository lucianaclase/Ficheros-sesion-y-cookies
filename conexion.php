<?php
$host = "localhost";
$usuarioBD = "php";
$passwordBD = "clave_php_123";
$nombreBD = "IAW";

$conexion = mysqli_connect($host, $usuarioBD, $passwordBD, $nombreBD);

if (!$conexion) {
    die("Error de conexion a la base de datos: " . mysqli_connect_error());
}

mysqli_set_charset($conexion, "utf8mb4");

// Comprobar si existe Admin; si no existe, crearlo con password encriptado
$sqlAdmin = "SELECT id FROM usuario WHERE nombre = 'Admin'";
$resAdmin = mysqli_query($conexion, $sqlAdmin);

if ($resAdmin && mysqli_num_rows($resAdmin) == 0) {
    $passAdminHash = password_hash("1234", PASSWORD_DEFAULT);
    $sqlInsertAdmin = "INSERT INTO usuario (nombre, password, rol) VALUES ('Admin', '$passAdminHash', 'admin')";
    mysqli_query($conexion, $sqlInsertAdmin);
}
<<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "panel_control";

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
<?php
$conexion = new mysqli("localhost", "root", "", "energia_web");
if ($conexion->connect_error) {
    die("Error de conexión");
}
?>
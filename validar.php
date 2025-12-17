<?php
include("conexion.php");

$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

$consulta = $conexion->query("SELECT * FROM alumnos WHERE correo='$correo'");
if ($consulta->num_rows > 0) {
    $fila = $consulta->fetch_assoc();
    if (password_verify($contrasena, $fila['contrasena'])) {
        header("Location: menu.php");
    } else {
        echo "Contraseña incorrecta";
    }
} else {
    echo "Usuario no encontrado";
}
?>

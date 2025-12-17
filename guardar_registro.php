<?php
include("conexion.php");

// Recibir datos del formulario
$nombre      = $_POST['nombre'];
$apellido    = $_POST['apellido'];
$edad        = $_POST['edad'];
$genero      = $_POST['genero'];
$correo      = $_POST['correo'];
$contrasena  = $_POST['contrasena'];
$semestre    = $_POST['semestre'];
$grupo       = $_POST['grupo'];
$escuela     = $_POST['escuela'];
$fecha       = date("Y-m-d");

// Verificar que el correo NO se repita
$verificar = $conexion->query("SELECT id FROM alumnos WHERE correo='$correo'");
if ($verificar->num_rows > 0) {
    echo "<script>
        alert('Este correo ya está registrado');
        window.location='registro.html';
    </script>";
    exit;
}

// Encriptar contraseña
$contrasena_segura = password_hash($contrasena, PASSWORD_DEFAULT);

// Insertar datos
$insertar = $conexion->query("
INSERT INTO alumnos 
(nombre, apellido, edad, genero, correo, contrasena, semestre, grupo, escuela, fecha_registro)
VALUES 
('$nombre','$apellido','$edad','$genero','$correo','$contrasena_segura',
 '$semestre','$grupo','$escuela','$fecha')
");

// Verificar inserción
if ($insertar) {
    echo "<script>
        alert('Registro exitoso. Ahora puedes iniciar sesión.');
        window.location='index.html';
    </script>";
} else {
    echo "Error al registrar alumno";
}
?>

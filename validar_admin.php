<?php
include 'conexion.php';
session_start();

$usuario = $_POST['usuario'];
$password = $_POST['password'];

// Consultamos si existe el administrador
$consulta = "SELECT * FROM admins_maestros WHERE usuario = '$usuario' AND password = '$password'";
$resultado = mysqli_query($conexion, $consulta);

if (mysqli_num_rows($resultado) > 0) {
    $_SESSION['admin_maestro'] = $usuario;
    echo "success";
} else {
    echo "error";
}

mysqli_free_result($resultado);
mysqli_close($conexion);
?>
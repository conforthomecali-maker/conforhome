<?php
include 'conexion.php';

$cedula = $_POST['cedula'];
$empresa_nombre = $_POST['nombre_empresa'];

// Buscamos primero el ID de la empresa por su nombre
$sql_empresa = "SELECT id FROM config_empresas WHERE nombre_empresa = '$empresa_nombre'";
$res_empresa = mysqli_query($conexion, $sql_empresa);
$row_empresa = mysqli_fetch_assoc($res_empresa);
$empresa_id = $row_empresa['id'];

// Ahora buscamos al asociado que tenga esa cédula Y pertenezca a esa empresa
$sql = "SELECT * FROM nomina_asociados WHERE cedula = '$cedula' AND empresa_id = '$empresa_id' AND estado = 'Activo'";
$resultado = mysqli_query($conexion, $sql);

if (mysqli_num_rows($resultado) > 0) {
    $usuario = mysqli_fetch_assoc($resultado);
    echo json_encode(["status" => "success", "usuario" => $usuario]);
} else {
    echo json_encode(["status" => "error", "message" => "Cédula no autorizada para el portal de $empresa_nombre."]);
}

mysqli_close($conexion);
?>
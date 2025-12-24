<?php
include('conexion.php');

$id_integrante = $_POST['id_integrante'];
$fecha_nacimiento = $_POST['fecha_nacimiento'];
$edad = $_POST['edad'];
$sexo = $_POST['sexo'];
$telefono = $_POST['telefono'];
$estado_civil = $_POST['estado_civil'];

$query = "UPDATE identificaciones SET fecha_nacimiento=?, edad=?, sexo=?, telefono=?, estado_civil=? WHERE id_integrante=?";
$stmt = $conn->prepare($query);

// Asegúrate de que bind_param tiene el número correcto de tipos de datos y variables
$stmt->bind_param("sisssi", $fecha_nacimiento, $edad, $sexo, $telefono, $estado_civil, $id_integrante);

if ($stmt->execute()) {
     header("Location: /proyectoWeb2/index/actualizarI.php");
} else {
    echo "Error al actualizar el registro: " . $conn->error;
}

$stmt->close();
$conn->close();
?>

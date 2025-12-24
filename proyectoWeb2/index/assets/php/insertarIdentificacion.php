<?php
include('conexion.php');

$id_integrante = $_POST['id_integrante'];
$fecha_nacimiento = $_POST['fecha_nacimiento'];
$edad = $_POST['edad'];
$sexo = $_POST['sexo'];
$telefono = $_POST['telefono'];
$estado_civil = $_POST['estado_civil'];

$sql = "INSERT INTO identificaciones (id_integrante, fecha_nacimiento, edad, sexo, telefono, estado_civil)
        VALUES ('$id_integrante', '$fecha_nacimiento', '$edad', '$sexo', '$telefono', '$estado_civil')";

if ($conn->query($sql) === TRUE) {
    header("Location: /proyectoWeb2/index/insertI.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>

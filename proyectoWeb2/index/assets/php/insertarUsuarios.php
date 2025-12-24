<?php
include('conexion.php');

$usuario = $_POST['usuario'];
$password = $_POST['password'];
$rol = $_POST['rol'];

// Inserta el nuevo usuario en la base de datos
$sql = "INSERT INTO usuarios (usuario, password, tipo) VALUES ('$usuario', '$password', '$rol')";

if ($conn->query($sql) === TRUE) {
    header("Location: /proyectoWeb2/index/insertU.php"); // Redirige a la página deseada después de insertar
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>

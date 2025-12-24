<?php
session_start();
require_once 'conexion.php'; // Asegúrate de incluir tu archivo de conexión a la base de datos

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_SESSION['username']; // Nombre de usuario desde la sesión
    $newPassword = $_POST['password']; // Nueva contraseña desde el formulario

    // Verifica que los datos no estén vacíos
    if (!empty($username) && !empty($newPassword)) {
        // Actualizar contraseña en la base de datos
        $sql = "UPDATE usuarios SET password = ? WHERE usuario = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $newPassword, $username);

        if ($stmt->execute()) {
            header("Location: /proyectoWeb2/index/actualizarUsuario.php?mensaje=success");
        } else {
            echo "Error al actualizar la contraseña: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Todos los campos son obligatorios.";
    }

    $conn->close();
}
?>

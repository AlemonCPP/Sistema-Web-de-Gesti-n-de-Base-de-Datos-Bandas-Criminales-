<?php
include('conexion.php');

// Obtener datos del formulario
$id_pandilla = $_POST['id_pandilla'];
$nombre = $_POST['nombre'];
$alias = $_POST['alias'];
$edad = $_POST['edad'];
$sexo = $_POST['Sexo'];
$fecha_nacimiento = $_POST['fecha_nacimiento'];
$delitos = $_POST['delitos']; // Array
$faltas = $_POST['faltas'];   // Array
$url = $_POST['url'];
$direccion = $_POST['direccion'];

// Inicia la transacción para asegurar integridad
$conn->begin_transaction();

try {
    // Inserta al integrante en la tabla `integrantes`
    $sql_integrante = "INSERT INTO integrantes (id_pandilla, nombre, alias, edad, sexo, fecha_nacimiento, url, direccion) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql_integrante);
    $stmt->bind_param("ississss", $id_pandilla, $nombre, $alias, $edad, $sexo, $fecha_nacimiento, $url, $direccion);
    $stmt->execute();
    
    // Obtiene el último ID del integrante insertado
    $id_integrante = $conn->insert_id;

    // Inserta los delitos del integrante en la tabla `integrante_delitos`
    $sql_delito = "INSERT INTO integrante_delitos (id_integrante, id_delito) VALUES (?, ?)";
    $stmt_delito = $conn->prepare($sql_delito);
    foreach ($delitos as $id_delito) {
        $stmt_delito->bind_param("ii", $id_integrante, $id_delito);
        $stmt_delito->execute();
    }

    // Inserta las faltas del integrante en la tabla `integrante_faltas`
    $sql_falta = "INSERT INTO integrante_faltas (id_integrante, id_falta) VALUES (?, ?)";
    $stmt_falta = $conn->prepare($sql_falta);
    foreach ($faltas as $id_falta) {
        $stmt_falta->bind_param("ii", $id_integrante, $id_falta);
        $stmt_falta->execute();
    }

    // Confirma la transacción
    $conn->commit();
    header("Location: /proyectoWeb2/index/insertI.php?mensaje=success");
} catch (Exception $e) {
    // Si ocurre un error, revierte la transacción
    $conn->rollback();
    echo "Error: " . $e->getMessage();
}

// Cierra la conexión
$conn->close();
?>

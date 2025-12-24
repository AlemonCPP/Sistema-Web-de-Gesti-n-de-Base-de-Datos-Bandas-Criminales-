<?php
include('conexion.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $zona = $_POST['zona'];
    $descripcion = $_POST['descripcion'];
    $lider = $_POST['lider'];
    $num_integrantes = $_POST['num_integrantes'];
    $promedio_edad = $_POST['promedio_edad'];
    $horario_reunion = $_POST['horario_reunion'];
    $delitos = $_POST['delitos'];
    $faltas = $_POST['faltas'];
    $peligrosidad = $_POST['peligrosidad'];
    $direccion = $_POST['direccion'];
    $lugar_reunion = $_POST['lugar_reunion'];
    $lat = $_POST['lat'];
    $lng = $_POST['lng'];

    $conn->begin_transaction();

    try {
        $sql = "INSERT INTO pandillas (nombre, zona, descripcion, lider, num_integrantes, promedio_edad, horario_reunion, peligrosidad, direccion, lugar_reunion, lat, lng) 
                VALUES ('$nombre', '$zona', '$descripcion', '$lider', $num_integrantes, $promedio_edad, '$horario_reunion', '$peligrosidad', '$direccion', '$lugar_reunion', '$lat', '$lng')";

        if (!$conn->query($sql)) {
            throw new Exception("Error al insertar en la tabla `pandillas`: " . $conn->error);
        }

        $id_pandilla = $conn->insert_id;

        foreach ($delitos as $id_delito) {
            $sql_delito = "INSERT INTO pandilla_delitos (id_pandilla, id_delito) VALUES ($id_pandilla, $id_delito)";
            if (!$conn->query($sql_delito)) {
                throw new Exception("Error al insertar en la tabla `pandilla_delitos`: " . $conn->error);
            }
        }

        foreach ($faltas as $id_falta) {
            $sql_falta = "INSERT INTO pandilla_faltas (id_pandilla, id_falta) VALUES ($id_pandilla, $id_falta)";
            if (!$conn->query($sql_falta)) {
                throw new Exception("Error al insertar en la tabla `pandilla_faltas`: " . $conn->error);
            }
        }

        $conn->commit();
        header("Location: /proyectoWeb2/index/insertP.php?mensaje=success");
    } catch (Exception $e) {
        $conn->rollback();
        echo "Error: " . $e->getMessage();
    }

    $conn->close();
}
?>

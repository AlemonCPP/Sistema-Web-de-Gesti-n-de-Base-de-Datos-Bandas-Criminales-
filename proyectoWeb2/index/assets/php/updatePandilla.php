<?php
include('conexion.php');
$id = $_POST['id_pandilla'];
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$lider = $_POST['lider'];
$num_integrantes = $_POST['num_integrantes'];
$promedio_edad = $_POST['promedio_edad'];
$horario_reunion = $_POST['horario_reunion'];
$direccion = $_POST['direccion'];
$lugar_reunion = $_POST['lugar_reunion'];
$lat = $_POST['lat'];
$lng = $_POST['lng'];
$zona = $_POST['zona'];
$delitos = $_POST['delitos'];
$faltas = $_POST['faltas'];
$peligrosidad = $_POST['peligrosidad'];

$query = "UPDATE pandillas SET nombre=?, descripcion=?, lider=?, num_integrantes=?, promedio_edad=?, horario_reunion=?, direccion=?, lugar_reunion=?, lat=?, lng=?, zona=?, delitos=?, faltas=?, peligrosidad=? WHERE id_pandilla=?";
$stmt = $conn->prepare($query);
$stmt->bind_param("sssissssddssssi", $nombre, $descripcion, $lider, $num_integrantes, $promedio_edad, $horario_reunion, $direccion, $lugar_reunion, $lat, $lng, $zona, $delitos, $faltas, $peligrosidad, $id);

if ($stmt->execute()) {
     header("Location: /proyectoWeb2/index/actualizarP.php");echo
} else {
    echo "Error al actualizar el registro: " . $conexion->error;
}

$stmt->close();
$conn->close();
?>

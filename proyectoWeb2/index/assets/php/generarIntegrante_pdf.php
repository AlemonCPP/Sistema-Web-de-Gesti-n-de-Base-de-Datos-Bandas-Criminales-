<?php
require 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;
use Dompdf\Options;

// Capturar los datos del formulario
$fecha = $_POST['fecha'] ?? null;
$ordenar_por = $_POST['ordenar_por'] ?? null;
$delito = $_POST['delito'] ?? null;
$falta = $_POST['falta'] ?? null;

// Configurar Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

// Conectar a la base de datos
$conexion = new mysqli("localhost", "root", "", "proyectoweb2");
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

// Construir las condiciones dinámicas del WHERE
$whereClauses = [];

if (!empty($fecha)) {
    $fecha = $conexion->real_escape_string($fecha);
    $whereClauses[] = "i.fecha_creacion = '$fecha'";
}

if (!empty($delito)) {
    $delito = $conexion->real_escape_string($delito);
    $whereClauses[] = "d.id_delito = '$delito'";
}

if (!empty($falta)) {
    $falta = $conexion->real_escape_string($falta);
    $whereClauses[] = "f.id_falta = '$falta'";
}

// Construye el WHERE final
$whereSQL = '';
if (!empty($whereClauses)) {
    $whereSQL = 'WHERE ' . implode(' AND ', $whereClauses);
}

// Construir la consulta base
$query = "
    SELECT 
        i.id_integrante,
        i.nombre AS nombre_integrante,
        i.alias,
        i.edad,
        i.sexo,
        i.fecha_nacimiento,
        i.url,
        i.direccion,
        GROUP_CONCAT(DISTINCT d.nombre SEPARATOR ', ') AS delitos,
        GROUP_CONCAT(DISTINCT f.nombre SEPARATOR ', ') AS faltas
    FROM integrantes i
    LEFT JOIN integrante_delitos id ON i.id_integrante = id.id_integrante
    LEFT JOIN delitos d ON id.id_delito = d.id_delito
    LEFT JOIN integrante_faltas ifa ON i.id_integrante = ifa.id_integrante
    LEFT JOIN faltas f ON ifa.id_falta = f.id_falta
    $whereSQL
    GROUP BY 
        i.id_integrante, 
        i.nombre, 
        i.alias, 
        i.edad, 
        i.sexo, 
        i.fecha_nacimiento, 
        i.url, 
        i.direccion
";

// Ordenar por el criterio seleccionado
if ($ordenar_por) {
    if ($ordenar_por === 'delito') {
        $query .= " ORDER BY d.nombre ASC";
    } elseif ($ordenar_por === 'falta') {
        $query .= " ORDER BY f.nombre ASC";
    } elseif ($ordenar_por === 'edad') {
        $query .= " ORDER BY i.edad DESC";
    }
}

// Ejecutar la consulta
$resultado = $conexion->query($query);
if (!$resultado) {
    die("Error en la consulta: " . $conexion->error);
}

// Generar el contenido HTML para el PDF
$html = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Integrantes</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        h1 { text-align: center; }
    </style>
</head>
<body>
    <h1>Reporte de Integrantes</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Alias</th>
                <th>Edad</th>
                <th>Sexo</th>
                <th>Fecha de Nacimiento</th>
                <th>URL</th>
                <th>Dirección</th>
                <th>Delitos</th>
                <th>Faltas</th>
            </tr>
        </thead>
        <tbody>';

// Agregar las filas con los datos obtenidos
if ($resultado && $resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $html .= '
            <tr>
                <td>' . htmlspecialchars($row['id_integrante']) . '</td>
                <td>' . htmlspecialchars($row['nombre_integrante']) . '</td>
                <td>' . htmlspecialchars($row['alias']) . '</td>
                <td>' . htmlspecialchars($row['edad']) . '</td>
                <td>' . htmlspecialchars($row['sexo']) . '</td>
                <td>' . htmlspecialchars($row['fecha_nacimiento']) . '</td>
                <td>' . htmlspecialchars($row['url']) . '</td>
                <td>' . htmlspecialchars($row['direccion']) . '</td>
                <td>' . htmlspecialchars($row['delitos'] ?: 'Ninguno') . '</td>
                <td>' . htmlspecialchars($row['faltas'] ?: 'Ninguna') . '</td>
            </tr>';
    }
} else {
    $html .= '<tr><td colspan="10">No se encontraron resultados.</td></tr>';
}

$html .= '
        </tbody>
    </table>
</body>
</html>';

// Cerrar la conexión
$conexion->close();

// Generar el PDF con Dompdf
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("Reporte_Integrantes.pdf", ["Attachment" => false]); // Cambiar a true para forzar descarga
?>

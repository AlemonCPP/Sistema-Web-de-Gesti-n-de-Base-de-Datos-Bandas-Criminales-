<?php
require 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;
use Dompdf\Options;

// Capturar los datos del formulario
$fecha = $_POST['fecha'] ?? null;
$ordenar_por = $_POST['ordenar_por'] ?? null;
$delito = $_POST['delito'] ?? null;
$falta = $_POST['falta'] ?? null;
$peligrosidad = $_POST['nivel_peligrosidad'] ?? null;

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
    $whereClauses[] = "p.fecha_creacion = '$fecha'";
}

if (!empty($delito)) {
    $delito = $conexion->real_escape_string($delito);
    $whereClauses[] = "d.id_delito = '$delito'";
}

if (!empty($falta)) {
    $falta = $conexion->real_escape_string($falta);
    $whereClauses[] = "f.id_falta = '$falta'";
}

if (!empty($peligrosidad)) {
    $peligrosidad = $conexion->real_escape_string($peligrosidad);
    $whereClauses[] = "p.peligrosidad = '$peligrosidad'";
}

// Construye el WHERE final
$whereSQL = '';
if (!empty($whereClauses)) {
    $whereSQL = 'WHERE ' . implode(' AND ', $whereClauses);
}

// Construir la consulta base
$query = "
    SELECT 
        p.id_pandilla,
        p.nombre AS nombre_pandilla, 
        p.zona,
        p.descripcion,
        p.lider,
        p.num_integrantes,
        p.promedio_edad,
        p.horario_reunion,
        p.peligrosidad,
        p.direccion,
        p.lugar_reunion,
        GROUP_CONCAT(DISTINCT d.nombre SEPARATOR ', ') AS delitos,
        GROUP_CONCAT(DISTINCT f.nombre SEPARATOR ', ') AS faltas
    FROM pandillas p
    LEFT JOIN pandilla_delitos pd ON p.id_pandilla = pd.id_pandilla
    LEFT JOIN delitos d ON pd.id_delito = d.id_delito
    LEFT JOIN pandilla_faltas pf ON p.id_pandilla = pf.id_pandilla
    LEFT JOIN faltas f ON pf.id_falta = f.id_falta
    $whereSQL
    GROUP BY 
        p.id_pandilla, 
        p.nombre, 
        p.zona, 
        p.descripcion, 
        p.lider, 
        p.num_integrantes, 
        p.promedio_edad, 
        p.horario_reunion, 
        p.peligrosidad, 
        p.direccion, 
        p.lugar_reunion
";

// Ordenar por el criterio seleccionado
if ($ordenar_por) {
    if ($ordenar_por === 'delito') {
        $query .= " ORDER BY d.nombre ASC";
    } elseif ($ordenar_por === 'falta') {
        $query .= " ORDER BY f.nombre ASC";
    } elseif ($ordenar_por === 'peligrosidad') {
        $query .= " ORDER BY p.peligrosidad DESC";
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
    <title>Reporte de Pandillas</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        h1 { text-align: center; }
    </style>
</head>
<body>
    <h1>Reporte de Pandillas</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Zona</th>
                <th>Descripción</th>
                <th>Líder</th>
                <th>Integrantes</th>
                <th>Edad Promedio</th>
                <th>Horario Reunión</th>
                <th>Peligrosidad</th>
                <th>Dirección</th>
                <th>Lugar de Reunión</th>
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
                <td>' . htmlspecialchars($row['id_pandilla']) . '</td>
                <td>' . htmlspecialchars($row['nombre_pandilla']) . '</td>
                <td>' . htmlspecialchars($row['zona']) . '</td>
                <td>' . htmlspecialchars($row['descripcion']) . '</td>
                <td>' . htmlspecialchars($row['lider']) . '</td>
                <td>' . htmlspecialchars($row['num_integrantes']) . '</td>
                <td>' . htmlspecialchars($row['promedio_edad']) . '</td>
                <td>' . htmlspecialchars($row['horario_reunion']) . '</td>
                <td>' . htmlspecialchars($row['peligrosidad']) . '</td>
                <td>' . htmlspecialchars($row['direccion']) . '</td>
                <td>' . htmlspecialchars($row['lugar_reunion']) . '</td>
                <td>' . htmlspecialchars($row['delitos'] ?: 'Ninguno') . '</td>
                <td>' . htmlspecialchars($row['faltas'] ?: 'Ninguna') . '</td>
            </tr>';
    }
} else {
    $html .= '<tr><td colspan="13">No se encontraron resultados.</td></tr>';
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
$dompdf->stream("Reporte_Pandillas.pdf", ["Attachment" => false]); // Cambiar a true para forzar descarga
?>

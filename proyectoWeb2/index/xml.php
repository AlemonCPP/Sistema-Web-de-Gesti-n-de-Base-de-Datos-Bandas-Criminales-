<?php
require("assets/php/conexion.php");

// Configurar la codificación de la base de datos
mysqli_set_charset($conn, "utf8");

// Función para convertir caracteres especiales a formato XML
function parseToXML($htmlStr)
{
    $xmlStr = str_replace('<', '&lt;', $htmlStr);
    $xmlStr = str_replace('>', '&gt;', $xmlStr);
    $xmlStr = str_replace('"', '&quot;', $xmlStr);
    $xmlStr = str_replace("'", '&#39;', $xmlStr);
    $xmlStr = str_replace("&", '&amp;', $xmlStr);
    return $xmlStr;
}

// Consulta para obtener datos de pandillas, delitos y faltas
$query = "
SELECT 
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
    p.lugar_reunion, 
    p.lat, 
    p.lng,
    GROUP_CONCAT(DISTINCT d.nombre ORDER BY d.nombre ASC SEPARATOR ', ') AS delitos,
    GROUP_CONCAT(DISTINCT f.nombre ORDER BY f.nombre ASC SEPARATOR ', ') AS faltas
FROM pandillas p
LEFT JOIN pandilla_delitos pd ON p.id_pandilla = pd.id_pandilla
LEFT JOIN delitos d ON pd.id_delito = d.id_delito
LEFT JOIN pandilla_faltas pf ON p.id_pandilla = pf.id_pandilla
LEFT JOIN faltas f ON pf.id_falta = f.id_falta
GROUP BY p.id_pandilla;
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die('Consulta inválida: ' . mysqli_error($conn));
}

// Configuración de encabezado XML
header("Content-type: text/xml; charset=UTF-8");

// Inicia el documento XML
echo "<?xml version='1.0' encoding='UTF-8'?>";
echo '<markers>';

// Procesa los resultados de la consulta
while ($row = mysqli_fetch_assoc($result)) {
    echo '<marker ';
    echo 'id_pandilla="' . $row['id_pandilla'] . '" ';
    echo 'nombre="' . parseToXML($row['nombre']) . '" ';
    echo 'zona="' . parseToXML($row['zona']) . '" ';
    echo 'descripcion="' . parseToXML($row['descripcion']) . '" ';
    echo 'lider="' . parseToXML($row['lider']) . '" ';
    echo 'num_integrantes="' . $row['num_integrantes'] . '" ';
    echo 'promedio_edad="' . $row['promedio_edad'] . '" ';
    echo 'horario_reunion="' . $row['horario_reunion'] . '" ';
    echo 'delitos="' . parseToXML($row['delitos']) . '" ';
    echo 'faltas="' . parseToXML($row['faltas']) . '" ';
    echo 'peligrosidad="' . $row['peligrosidad'] . '" ';
    echo 'direccion="' . parseToXML($row['direccion']) . '" ';
    echo 'lugar_reunion="' . parseToXML($row['lugar_reunion']) . '" ';
    echo 'lat="' . $row['lat'] . '" ';
    echo 'lng="' . $row['lng'] . '" ';
    echo '/>';
}

// Cierra el documento XML
echo '</markers>';
?>

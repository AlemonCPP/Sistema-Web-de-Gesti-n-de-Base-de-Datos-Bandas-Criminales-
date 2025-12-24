<?php
// Incluir la librería FPDF
require('pdf/fpdf.php');
require('conexion.php');

// Crear una nueva instancia de FPDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);

// Título del documento
$pdf->Cell(0, 10, 'Reporte de Integrantes con Delitos y Faltas', 0, 1, 'C');
$pdf->Ln(10); // Salto de línea

// Encabezado de la tabla
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(200, 220, 255);
$pdf->Cell(40, 10, 'Nombre', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Alias', 1, 0, 'C', true);
$pdf->Cell(50, 10, 'Delitos', 1, 0, 'C', true);
$pdf->Cell(50, 10, 'Faltas', 1, 0, 'C', true);
$pdf->Ln();

// Consultar datos de los integrantes
$query = "
    SELECT 
        integrantes.nombre AS integrante_nombre,
        integrantes.alias,
        GROUP_CONCAT(DISTINCT delitos.nombre SEPARATOR ', ') AS delitos,
        GROUP_CONCAT(DISTINCT faltas.nombre SEPARATOR ', ') AS faltas
    FROM 
        integrantes
    LEFT JOIN integrante_delitos ON integrantes.id_integrante = integrante_delitos.id_integrante
    LEFT JOIN delitos ON integrante_delitos.id_delito = delitos.id_delito
    LEFT JOIN integrante_faltas ON integrantes.id_integrante = integrante_faltas.id_integrante
    LEFT JOIN faltas ON integrante_faltas.id_falta = faltas.id_falta
    GROUP BY 
        integrantes.id_integrante;
";

$result = $conn->query($query);

// Agregar filas a la tabla
$pdf->SetFont('Arial', '', 10);
while ($row = $result->fetch_assoc()) {
    $pdf->Cell(40, 10, utf8_decode($row['integrante_nombre']), 1);
    $pdf->Cell(30, 10, utf8_decode($row['alias']), 1);
    $pdf->Cell(50, 10, utf8_decode($row['delitos']), 1);
    $pdf->Cell(50, 10, utf8_decode($row['faltas']), 1);
    $pdf->Ln();
}

// Cerrar la conexión a la base de datos
$conn->close();

// Generar y guardar el PDF
$pdf->Output('D', 'Reporte_Integrantes.pdf'); // Descargar el archivo
// $pdf->Output(); // Mostrar el archivo en el navegador
?>

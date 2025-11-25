<?php
// reportes/mantenimientos_pendientes.php
require_once '../config/pdf_config.php';
require_once '../config/database.php';
require_once '../includes/auth.php';
verificar_sesion();
// Obtener datos para el reporte
$stmt = $pdo->query("
SELECT
m.id,
CONCAT(m.marca, ' ', m.modelo) as maquina,
m.tipo,
m.horas_uso,
m.estado,
COALESCE(MAX(man.fecha_realizado), m.fecha_registro) as ultimo_mantenimiento,
DATEDIFF(CURDATE(), COALESCE(MAX(man.fecha_realizado), m.fecha_registro)) as dias_sin_mantenimiento,
-- Próximo mantenimiento programado
CASE
WHEN m.horas_uso >= 500 THEN 'SERVICIO MAYOR URGENTE'
WHEN m.horas_uso >= 250 THEN 'SERVICIO MENOR REQUERIDO'
WHEN DATEDIFF(CURDATE(), COALESCE(MAX(man.fecha_realizado), m.fecha_registro)) >= 180
THEN 'REVISIÓN PREVENTIVA'
ELSE 'AL DÍA'
END as estado_mantenimiento,
-- Prioridad
CASE
WHEN DATEDIFF(CURDATE(), COALESCE(MAX(man.fecha_realizado), m.fecha_registro)) >= 365
THEN 'CRÍTICO'
WHEN DATEDIFF(CURDATE(), COALESCE(MAX(man.fecha_realizado), m.fecha_registro)) >= 180
THEN 'ALTO'
WHEN m.horas_uso >= 500 THEN 'ALTO'
WHEN m.horas_uso >= 250 THEN 'MEDIO'
ELSE 'BAJO'
END as prioridad
FROM maquinaria m
LEFT JOIN mantenimientos man ON m.id = man.maquinaria_id
WHERE m.estado != 'baja_tecnica'
GROUP BY m.id
HAVING estado_mantenimiento != 'AL DÍA'
ORDER BY
CASE prioridad
WHEN 'CRÍTICO' THEN 1
WHEN 'ALTO' THEN 2
WHEN 'MEDIO' THEN 3
ELSE 4
END,
dias_sin_mantenimiento DESC
");
$mantenimientos_pendientes = $stmt->fetchAll();
// Crear PDF
$pdf = new PDFGenerator('P', 'mm', 'A4');
$pdf->SetCreator('Sistema de Maquinaria Agrícola');
$pdf->SetAuthor($_SESSION['usuario_nombre']);
$pdf->SetTitle('Reporte de Mantenimientos Pendientes');
$pdf->SetSubject('Mantenimientos Requeridos');
$pdf->AddPage();
// Título del reporte
$pdf->SetFont('helvetica', 'B', 16);
$pdf->SetTextColor(26, 45, 122);
$pdf->Cell(0, 10, 'REPORTE DE MANTENIMIENTOS PENDIENTES', 0, 1, 'C');
$pdf->Ln(5);
// Información del reporte
$pdf->SetFont('helvetica', '', 10);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(40, 6, 'Fecha del reporte:', 0, 0, 'L');
$pdf->Cell(0, 6, date('d/m/Y H:i:s'), 0, 1, 'L');
$pdf->Cell(40, 6, 'Generado por:', 0, 0, 'L');
$pdf->Cell(0, 6, $_SESSION['usuario_nombre'], 0, 1, 'L');
$pdf->Cell(40, 6, 'Total de alertas:', 0, 0, 'L');
$pdf->Cell(0, 6, count($mantenimientos_pendientes), 0, 1, 'L');
$pdf->Ln(5);
// Estadísticas rápidas
$criticos = array_filter($mantenimientos_pendientes, function($item) { return $item['prioridad'] == 'CRÍTICO'; });
$altos = array_filter($mantenimientos_pendientes, function($item) { return $item['prioridad'] == 'ALTO'; });
$pdf->SetFillColor(255, 236, 236); // Fondo rojo claro
$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(60, 8, 'Mantenimientos CRÍTICOS:', 1, 0, 'L', true);
$pdf->SetFont('helvetica', '', 11);
$pdf->Cell(30, 8, count($criticos), 1, 0, 'C', true);
$pdf->SetFillColor(255, 248, 220); // Fondo amarillo claro
$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(60, 8, 'Prioridad ALTA:', 1, 0, 'L', true);
$pdf->SetFont('helvetica', '', 11);
$pdf->Cell(30, 8, count($altos), 1, 1, 'C', true);
$pdf->Ln(10);
// Tabla de mantenimientos
$pdf->SetFont('helvetica', 'B', 9);
$pdf->SetFillColor(26, 45, 122);
$pdf->SetTextColor(255, 255, 255);
// Cabeceras de tabla
$pdf->Cell(15, 8, 'ID', 1, 0, 'C', true);
$pdf->Cell(45, 8, 'MÁQUINA', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'TIPO', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'HORAS', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'DÍAS SIN', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'TIPO MANTENIMIENTO', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'PRIORIDAD', 1, 1, 'C', true);
// Contenido de tabla
$pdf->SetFont('helvetica', '', 8);
$pdf->SetTextColor(0, 0, 0);
foreach ($mantenimientos_pendientes as $item) {
// Color de fondo según prioridad
switch ($item['prioridad']) {
case 'CRÍTICO':
$pdf->SetFillColor(255, 205, 205);
break;
case 'ALTO':
$pdf->SetFillColor(255, 235, 153);
break;
case 'MEDIO':
$pdf->SetFillColor(255, 255, 204);
break;
default:
$pdf->SetFillColor(240, 240, 240);
}
$pdf->Cell(15, 6, $item['id'], 1, 0, 'C', true);
$pdf->Cell(45, 6, substr($item['maquina'], 0, 20), 1, 0, 'L', true);
$pdf->Cell(25, 6, ucfirst($item['tipo']), 1, 0, 'C', true);
$pdf->Cell(20, 6, number_format($item['horas_uso']), 1, 0, 'C', true);
$pdf->Cell(25, 6, $item['dias_sin_mantenimiento'] . ' días', 1, 0, 'C', true);
$pdf->Cell(40, 6, substr($item['estado_mantenimiento'], 0, 18), 1, 0, 'L', true);
$pdf->Cell(20, 6, $item['prioridad'], 1, 1, 'C', true);
}
// Recomendaciones
$pdf->Ln(10);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetTextColor(26, 45, 122);
$pdf->Cell(0, 8, 'RECOMENDACIONES:', 0, 1, 'L');
$pdf->SetFont('helvetica', '', 10);
$pdf->SetTextColor(0, 0, 0);
$recomendaciones = [
'• Priorizar mantenimientos CRÍTICOS en las próximas 48 horas',
'• Programar servicios de prioridad ALTA dentro de una semana',
'• Verificar disponibilidad de repuestos para mantenimientos mayores',
'• Contactar técnicos especializados para equipos con más de 500 horas de uso',
'• Considerar alquiler temporal de equipos durante mantenimientos críticos'
];
foreach ($recomendaciones as $recomendacion) {
$pdf->Cell(0, 6, $recomendacion, 0, 1, 'L');
$pdf->Ln(1);
}
// Generar y descargar PDF
$filename = 'mantenimientos_pendientes_' . date('Y-m-d_H-i-s') . '.pdf';
$pdf->Output($filename, 'D'); // 'D' = Forzar descarga
?>
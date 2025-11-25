<?php
// reportes/costos_operativos.php
require_once '../config/pdf_config.php';
require_once '../config/database.php';
require_once '../includes/auth.php';
verificar_sesion();
// Parámetros del reporte
$fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01'); // Primer día del mes actual
$fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-t'); // Último día del mes actual
// Consulta principal de costos
$stmt = $pdo->prepare("
SELECT
m.id,
CONCAT(m.marca, ' ', m.modelo) as maquina,
m.tipo,
-- Costos de combustible
COALESCE(SUM(c.costo_total), 0) as costo_combustible,
COALESCE(SUM(c.cantidad_litros), 0) as litros_consumidos,
-- Costos de mantenimiento
COALESCE(SUM(man.costo), 0) as costo_mantenimiento,
COUNT(man.id) as mantenimientos_realizados,
-- Cálculos de rendimiento
CASE
WHEN SUM(c.horas_uso_fin - c.horas_uso_inicio) > 0
THEN SUM(c.cantidad_litros) / SUM(c.horas_uso_fin - c.horas_uso_inicio)
ELSE NULL
END as rendimiento_promedio,
-- Horas trabajadas
COALESCE(SUM(c.horas_uso_fin - c.horas_uso_inicio), 0) as horas_trabajadas,
-- Costo total
(COALESCE(SUM(c.costo_total), 0) + COALESCE(SUM(man.costo), 0)) as costo_total
FROM maquinaria m
LEFT JOIN combustible c ON m.id = c.maquinaria_id
AND c.fecha BETWEEN ? AND ?
AND c.horas_uso_fin IS NOT NULL
LEFT JOIN mantenimientos man ON m.id = man.maquinaria_id
AND man.fecha_realizado BETWEEN ? AND ?
WHERE m.estado != 'baja_tecnica'
GROUP BY m.id
HAVING costo_total > 0
ORDER BY costo_total DESC
");
$stmt->execute([$fecha_inicio, $fecha_fin, $fecha_inicio, $fecha_fin]);
$costos_maquinas = $stmt->fetchAll();
// Estadísticas generales
$total_combustible = array_sum(array_column($costos_maquinas, 'costo_combustible'));
$total_mantenimiento = array_sum(array_column($costos_maquinas, 'costo_mantenimiento'));
$total_general = $total_combustible + $total_mantenimiento;
$total_horas = array_sum(array_column($costos_maquinas, 'horas_trabajadas'));
// Crear PDF en formato horizontal (landscape) para más espacio
$pdf = new PDFGenerator('L', 'mm', 'A4');
$pdf->SetCreator('Sistema de Maquinaria Agrícola');
$pdf->SetAuthor($_SESSION['usuario_nombre']);
$pdf->SetTitle('Reporte de Costos Operativos');
$pdf->SetSubject('Análisis de Costos por Período');
$pdf->AddPage();
// Título del reporte
$pdf->SetFont('helvetica', 'B', 16);
$pdf->SetTextColor(26, 45, 122);
$pdf->Cell(0, 10, 'REPORTE DE COSTOS OPERATIVOS', 0, 1, 'C');
$pdf->Ln(3);
// Período del reporte
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 8, 'Período: ' . date('d/m/Y', strtotime($fecha_inicio)) . ' - ' . date('d/m/Y', strtotime($fecha_fin)), 0, 1, 'C');
$pdf->Ln(8);
// Resumen ejecutivo en cajas
$pdf->SetFont('helvetica', 'B', 11);
// Primera fila de estadísticas
$box_width = 70;
$box_height = 20;
// Caja 1: Costo Total
$pdf->SetFillColor(26, 45, 122);
$pdf->SetTextColor(255, 255, 255);
$pdf->Rect($pdf->GetX(), $pdf->GetY(), $box_width, $box_height, 'F');
$pdf->Cell($box_width, 8, 'COSTO TOTAL', 0, 0, 'C');
$pdf->Ln(6);
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell($box_width, 8, '$' . number_format($total_general, 2), 0, 0, 'C');
// Caja 2: Combustible
$pdf->SetXY($pdf->GetX() + 5, $pdf->GetY() - 14);
$pdf->SetFillColor(220, 53, 69);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 11);
$pdf->Rect($pdf->GetX(), $pdf->GetY(), $box_width, $box_height, 'F');
$pdf->Cell($box_width, 8, 'COMBUSTIBLE', 0, 0, 'C');
$pdf->Ln(6);
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell($box_width, 8, '$' . number_format($total_combustible, 2), 0, 0, 'C');
// Caja 3: Mantenimiento
$pdf->SetXY($pdf->GetX() + 5, $pdf->GetY() - 14);
$pdf->SetFillColor(255, 193, 7);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', 'B', 11);
$pdf->Rect($pdf->GetX(), $pdf->GetY(), $box_width, $box_height, 'F');
$pdf->Cell($box_width, 8, 'MANTENIMIENTO', 0, 0, 'C');
$pdf->Ln(6);
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell($box_width, 8, '$' . number_format($total_mantenimiento, 2), 0, 0, 'C');
// Caja 4: Horas Trabajadas
$pdf->SetXY($pdf->GetX() + 5, $pdf->GetY() - 14);
$pdf->SetFillColor(40, 167, 69);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 11);
$pdf->Rect($pdf->GetX(), $pdf->GetY(), $box_width, $box_height, 'F');
$pdf->Cell($box_width, 8, 'HORAS TRABAJADAS', 0, 0, 'C');
$pdf->Ln(6);
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell($box_width, 8, number_format($total_horas) . ' hrs', 0, 1, 'C');
$pdf->Ln(15);
// Tabla detallada
$pdf->SetFont('helvetica', 'B', 9);
$pdf->SetFillColor(26, 45, 122);
$pdf->SetTextColor(255, 255, 255);
// Cabeceras de tabla (ajustadas para formato horizontal)
$pdf->Cell(20, 8, 'ID', 1, 0, 'C', true);
$pdf->Cell(50, 8, 'MÁQUINA', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'TIPO', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'HORAS TRAB.', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'COMBUSTIBLE', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'LITROS', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'MANTENIMIENTO', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'SERVICIOS', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'COSTO TOTAL', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'COSTO/HORA', 1, 1, 'C', true);
// Contenido de tabla
$pdf->SetFont('helvetica', '', 8);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFillColor(248, 249, 250);
foreach ($costos_maquinas as $index => $maquina) {
$fill = ($index % 2 == 0);
$costo_por_hora = $maquina['horas_trabajadas'] > 0 ? $maquina['costo_total'] / $maquina['horas_trabajadas'] : 0;
$pdf->Cell(20, 6, $maquina['id'], 1, 0, 'C', $fill);
$pdf->Cell(50, 6, substr($maquina['maquina'], 0, 22), 1, 0, 'L', $fill);
$pdf->Cell(25, 6, ucfirst($maquina['tipo']), 1, 0, 'C', $fill);
$pdf->Cell(25, 6, number_format($maquina['horas_trabajadas']), 1, 0, 'C', $fill);
$pdf->Cell(30, 6, '$' . number_format($maquina['costo_combustible'], 2), 1, 0, 'R', $fill);
$pdf->Cell(20, 6, number_format($maquina['litros_consumidos']), 1, 0, 'C', $fill);
$pdf->Cell(30, 6, '$' . number_format($maquina['costo_mantenimiento'], 2), 1, 0, 'R', $fill);
$pdf->Cell(20, 6, $maquina['mantenimientos_realizados'], 1, 0, 'C', $fill);
$pdf->Cell(30, 6, '$' . number_format($maquina['costo_total'], 2), 1, 0, 'R', $fill);
$pdf->Cell(25, 6, '$' . number_format($costo_por_hora, 2), 1, 1, 'R', $fill);
}
// Fila de totales
$pdf->SetFont('helvetica', 'B', 9);
$pdf->SetFillColor(26, 45, 122);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(120, 8, 'TOTALES:', 1, 0, 'R', true);
$pdf->Cell(30, 8, '$' . number_format($total_combustible, 2), 1, 0, 'R', true);
$pdf->Cell(20, 8, '', 1, 0, 'C', true);
$pdf->Cell(30, 8, '$' . number_format($total_mantenimiento, 2), 1, 0, 'R', true);
$pdf->Cell(20, 8, '', 1, 0, 'C', true);
$pdf->Cell(30, 8, '$' . number_format($total_general, 2), 1, 0, 'R', true);
$pdf->Cell(25, 8, '$' . number_format($total_horas > 0 ? $total_general / $total_horas : 0, 2), 1, 1, 'R', true);
// Análisis y observaciones
$pdf->Ln(10);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetTextColor(26, 45, 122);
$pdf->Cell(0, 8, 'ANÁLISIS Y OBSERVACIONES:', 0, 1, 'L');
$pdf->SetFont('helvetica', '', 10);
$pdf->SetTextColor(0, 0, 0);
// Calcular máquina más costosa
$maquina_costosa = $costos_maquinas[0] ?? null;
$porcentaje_combustible = $total_general > 0 ? ($total_combustible / $total_general) * 100 : 0;
$observaciones = [
"• La máquina con mayor costo operativo es: " . ($maquina_costosa['maquina'] ?? 'N/A') .
" con $" . number_format($maquina_costosa['costo_total'] ?? 0, 2),
"• El combustible representa el " . number_format($porcentaje_combustible, 1) . "% del costo total",
"• Costo promedio por hora de operación: $" . number_format($total_horas > 0 ? $total_general / $total_horas : 0, 2),
"• Total de máquinas operativas en el período: " . count($costos_maquinas),
"• Se recomienda optimizar el consumo de combustible para reducir costos operativos"
];
foreach ($observaciones as $observacion) {
$pdf->Cell(0, 6, $observacion, 0, 1, 'L');
$pdf->Ln(1);
}
// Generar y descargar PDF
$filename = 'costos_operativos_' . $fecha_inicio . '_' . $fecha_fin . '.pdf';
$pdf->Output($filename, 'D');
?>
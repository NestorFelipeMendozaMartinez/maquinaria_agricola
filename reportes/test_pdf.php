<?php
// reportes/test_pdf.php
require_once __DIR__ . '/../vendor/autoload.php';

use TCPDF as TCPDF;

$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, '¡PDF funciona desde reportes/!', 0, 1, 'C');
$pdf->Output('test.pdf', 'D');
?>
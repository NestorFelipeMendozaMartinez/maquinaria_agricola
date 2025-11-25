<?php
require_once 'vendor/autoload.php';

use TCPDF as TCPDF;

try {
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 10, 'TCPDF funciona correctamente!', 0, 1, 'C');
    $pdf->Output('test.pdf', 'I');
    echo "TCPDF funciona correctamente";
} catch (Exception $e) {
    echo "Error con TCPDF: " . $e->getMessage();
}
?>
<?php require_once 'config/pdf_config.php';
$pdf = new PDFGenerator();
$pdf->AddPage();
$pdf->Write(0, '✅ TCPDF está funcionando 
correctamente.'); $pdf->Output('test.pdf', 'I');
 ?>
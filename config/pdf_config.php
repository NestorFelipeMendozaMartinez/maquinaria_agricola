<?php
require_once __DIR__ . '/../vendor/autoload.php';

class PDFGenerator extends TCPDF {
    public function __construct() {
        parent::__construct();
        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor('Sistema de Maquinaria Agrícola');
        $this->SetTitle('Reporte PDF');
        $this->SetMargins(15, 20, 15);
        $this->SetAutoPageBreak(true, 20);
    }

    public function Header() {
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 10, 'SISTEMA DE MAQUINARIA AGRÍCOLA', 0, 1, 'C');
        $this->Ln(5);
    }

    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Página '.$this->getAliasNumPage().' de '.$this->getAliasNbPages(), 0, 0, 'C');
    }
}

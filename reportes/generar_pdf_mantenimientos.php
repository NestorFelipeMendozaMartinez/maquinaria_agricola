<?php
// reportes/generar_pdf_mantenimientos.php
session_start();
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../vendor/autoload.php';

// Verificar autenticación
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

use TCPDF as TCPDF;

// Obtener datos de la base de datos (misma consulta que en generar.php)
$query = "SELECT m.id, CONCAT(m.marca,' ',m.modelo) as maquina, m.horas_uso, m.estado, COALESCE(MAX(man.fecha_realizado), m.fecha_registro) as ultimo_mantenimiento FROM maquinaria m LEFT JOIN mantenimientos man ON m.id = man.maquinaria_id GROUP BY m.id ORDER BY m.id";
$stmt = $pdo->prepare($query);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Crear PDF
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

// Configurar documento
$pdf->SetCreator('Sistema Maquinaria Agrícola');
$pdf->SetAuthor('Sistema Mantenimiento');
$pdf->SetTitle('Reporte de Mantenimiento y Maquinaria');

// Eliminar header y footer por defecto
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

$pdf->SetMargins(15, 15, 15);
$pdf->SetAutoPageBreak(TRUE, 15);

$pdf->AddPage();

// Contenido HTML
$html = '
<style>
    .header { 
        text-align:center; 
        color:#2c3e50; 
        margin-bottom: 10px;
    }
    .titulo {
        font-size: 16px;
        font-weight: bold;
    }
    .fecha {
        text-align:center; 
        font-size:10px; 
        color:#666666;
        margin-bottom: 10px;
    }
    table { 
        border-collapse: collapse; 
        width: 100%; 
        font-size: 9px;
    }
    th { 
        background-color: #34495e; 
        color: white; 
        padding: 5px; 
        border: 1px solid #dddddd;
        text-align: center;
        font-weight: bold;
    }
    td { 
        padding: 4px; 
        border: 1px solid #dddddd;
    }
    .disponible { color: #27ae60; }
</style>

<div class="header">
    <div class="titulo">REPORTE: MANTENIMIENTOS & MAQUINARIA</div>
    <div class="fecha">Generado el: ' . date('d/m/Y H:i:s') . '</div>
</div>

<table>
    <thead>
        <tr>
            <th width="8%">ID</th>
            <th width="42%">MÁQUINA</th>
            <th width="10%">HORAS</th>
            <th width="15%">ESTADO</th>
            <th width="25%">ÚLTIMO MANTENIMIENTO</th>
        </tr>
    </thead>
    <tbody>';

foreach ($rows as $r) {
    $estado_class = ($r['estado'] == 'disponible') ? 'disponible' : '';
    $ultimo_mant = $r['ultimo_mantenimiento'] ? date('d/m/Y H:i', strtotime($r['ultimo_mantenimiento'])) : 'N/A';
    
    $html .= '
        <tr>
            <td style="text-align:center;">' . $r['id'] . '</td>
            <td>' . htmlspecialchars($r['maquina']) . '</td>
            <td style="text-align:center;">' . $r['horas_uso'] . '</td>
            <td style="text-align:center;" class="' . $estado_class . '">' . ($r['estado'] ?: 'N/A') . '</td>
            <td style="text-align:center;">' . $ultimo_mant . '</td>
        </tr>';
}

$html .= '
    </tbody>
</table>

<div style="margin-top: 15px; font-size: 7px; color: #888888; text-align: center;">
    Reporte generado automáticamente por el Sistema de Mantenimiento de Maquinaria Agrícola
</div>';

// Generar PDF
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('reporte_mantenimiento_' . date('Y-m-d') . '.pdf', 'D');
?>
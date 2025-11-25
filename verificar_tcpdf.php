<?php
// verificar_tcpdf.php
echo "<h3>Verificación de TCPDF</h3>";

// Verificar si vendor existe
if (file_exists('vendor/autoload.php')) {
    echo "✅ vendor/autoload.php EXISTE<br>";
    
    // Verificar si TCPDF existe
    if (file_exists('vendor/tecnickcom/tcpdf/tcpdf.php')) {
        echo "✅ TCPDF EXISTE en vendor/tecnickcom/tcpdf/<br>";
    } else {
        echo "❌ TCPDF NO existe en vendor/tecnickcom/tcpdf/<br>";
    }
} else {
    echo "❌ vendor/autoload.php NO EXISTE<br>";
}

// Verificar extensiones PHP
echo "<h4>Extensiones PHP cargadas:</h4>";
echo "CURL: " . (extension_loaded('curl') ? '✅ ACTIVADA' : '❌ NO ACTIVADA') . "<br>";
echo "GD: " . (extension_loaded('gd') ? '✅ ACTIVADA' : '❌ NO ACTIVADA') . "<br>";
echo "MBSTRING: " . (extension_loaded('mbstring') ? '✅ ACTIVADA' : '❌ NO ACTIVADA') . "<br>";
echo "ZLIB: " . (extension_loaded('zlib') ? '✅ ACTIVADA' : '❌ NO ACTIVADA') . "<br>";

// Verificar versión PHP
echo "<h4>Versión PHP: " . phpversion() . "</h4>";

// Probar a cargar TCPDF
echo "<h4>Probando carga de TCPDF:</h4>";
try {
    require_once 'vendor/autoload.php';
    $pdf = new TCPDF();
    echo "✅ TCPDF se cargó CORRECTAMENTE<br>";
    
    // Probar a generar un PDF simple
    $pdf->AddPage();
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 10, '¡TCPDF funciona perfectamente!', 0, 1, 'C');
    echo "✅ PDF generado CORRECTAMENTE<br>";
    
} catch (Exception $e) {
    echo "❌ Error al cargar TCPDF: " . $e->getMessage() . "<br>";
}
?>
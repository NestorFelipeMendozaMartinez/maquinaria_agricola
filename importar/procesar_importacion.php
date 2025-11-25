<?php
session_start();
require_once '../config/conexion.php';
require_once '../includes/importador_excel.php';
require_once '../includes/logger.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'administrador') {
    http_response_code(403);
    echo json_encode(['error' => 'Acceso denegado']);
    exit;
}

header('Content-Type: application/json');

try {
    if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Error al subir archivo');
    }

    $tipo = $_POST['tipo'] ?? 'maquinaria';
    $archivoTmp = $_FILES['archivo']['tmp_name'];
    $usuarioId = $_SESSION['usuario']['id'];

    // Validar tipo de archivo
    $extension = strtolower(pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ['xlsx', 'xls', 'csv'])) {
        throw new Exception('Formato de archivo no soportado');
    }

    // Procesar según el tipo
    if ($tipo === 'maquinaria') {
        $importador = new ImportadorMaquinaria($pdo);
        $resultado = $importador->importarDesdeExcel($archivoTmp, $usuarioId);
    } elseif ($tipo === 'combustible') {
        $importador = new ImportadorCombustible($pdo);
        $resultado = $importador->importarDesdeExcel($archivoTmp, $usuarioId);
    } else {
        throw new Exception('Tipo de importación no válido');
    }

    // Registrar en auditoría
    $logger = new AuditoriaLogger($pdo);
    $logger->registrarAccion('IMPORT', $tipo, null, null, [
        'tipo' => $tipo,
        'archivo' => $_FILES['archivo']['name'],
        'resultado' => $resultado
    ]);

    echo json_encode($resultado);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
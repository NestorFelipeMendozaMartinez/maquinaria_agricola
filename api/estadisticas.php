<?php
// api/estadisticas.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/conexion.php';
try {
    $out = [];
    $stmt = $pdo->query("SELECT COUNT(*) FROM maquinaria");
    $out['total_maquinas'] = (int)$stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM maquinaria WHERE estado = 'disponible'");
    $out['disponibles'] = (int)$stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM maquinaria WHERE estado = 'en_mantenimiento'");
    $out['en_mantenimiento'] = (int)$stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM maquinaria WHERE estado = 'alquilado'");
    $out['alquiladas'] = (int)$stmt->fetchColumn();

    // alertas ejemplo: máquinas con dias > 90 sin mantenimiento
    $out['alertas_mantenimiento'] = 0;
    echo json_encode($out);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}

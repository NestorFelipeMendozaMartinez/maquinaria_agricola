<?php
require_once '../config/database.php';
require_once '../config/database_offline.php';

// Sincronizar maquinaria
$stmt = $sqlite->query("SELECT * FROM maquinaria_offline WHERE sincronizado = 0");
$pendientes = $stmt->fetchAll();

foreach ($pendientes as $fila) {
    $insert = $pdo->prepare("
        INSERT INTO maquinaria (tipo, marca, modelo, año, numero_serie, horas_uso, estado)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $insert->execute([
        $fila['tipo'],
        $fila['marca'],
        $fila['modelo'],
        $fila['año'],
        $fila['numero_serie'],
        $fila['horas_uso'],
        $fila['estado']
    ]);

    // Marcar como sincronizado
    $update = $sqlite->prepare("UPDATE maquinaria_offline SET sincronizado = 1 WHERE id = ?");
    $update->execute([$fila['id']]);
}

echo "✅ Sincronización completa.";
?>

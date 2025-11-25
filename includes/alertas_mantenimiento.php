<?php
// includes/alertas_mantenimiento.php

function obtener_alertas_mantenimiento($pdo) {
    $sql = "SELECT 
                m.id_maquina,
                m.marca,
                m.modelo,
                m.horas_uso,
                mp.horas_mantenimiento,
                CASE 
                    WHEN m.horas_uso >= mp.horas_mantenimiento THEN 'Mantenimiento requerido'
                    WHEN m.horas_uso >= (mp.horas_mantenimiento * 0.8) THEN 'Próximo mantenimiento'
                    ELSE 'OK'
                END AS tipo_alerta,
                CASE 
                    WHEN m.horas_uso >= mp.horas_mantenimiento THEN 'Alta'
                    WHEN m.horas_uso >= (mp.horas_mantenimiento * 0.8) THEN 'Media'
                    ELSE 'Baja'
                END AS urgencia
            FROM maquinaria m
            INNER JOIN mantenimiento_preventivo mp ON m.id_maquina = mp.id_maquina
            WHERE m.estado = 'Activo'
            ORDER BY urgencia DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

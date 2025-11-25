<?php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}

try {
    // Obtener estadísticas de rendimiento por máquina - CORREGIDO: maquinaria no maquinarias
    $stmt = $pdo->query("
        SELECT
            m.id,
            CONCAT(m.marca, ' ', m.modelo) as maquina,
            m.tipo,
            COUNT(c.id) as total_cargas,
            SUM(c.cantidad_litros) as total_litros,
            SUM(c.costo_total) as total_costo,
            -- Rendimiento promedio
            AVG(c.rendimiento) as rendimiento_promedio,
            -- Costo promedio por hora
            AVG(CASE
                WHEN c.horas_trabajadas IS NOT NULL AND c.horas_trabajadas > 0
                THEN c.costo_total / c.horas_trabajadas
                ELSE NULL
            END) as costo_promedio_hora,
            MAX(c.fecha) as ultima_carga
        FROM maquinaria m
        LEFT JOIN combustible c ON m.id = c.maquinaria_id
        WHERE m.estado != 'baja_tecnica'
        GROUP BY m.id
        HAVING total_cargas > 0
        ORDER BY rendimiento_promedio DESC
    ");
    $analisis = $stmt->fetchAll();

    // Obtener alertas de consumo excesivo - CORREGIDO: maquinaria no maquinarias
    $stmt_alertas = $pdo->query("
        SELECT
            m.id,
            CONCAT(m.marca, ' ', m.modelo) as maquina,
            AVG(c.rendimiento) as rendimiento_actual,
            -- Rendimiento histórico promedio (últimos 6 meses)
            (SELECT AVG(c2.rendimiento)
             FROM combustible c2
             WHERE c2.maquinaria_id = m.id
             AND c2.fecha >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
             AND c2.rendimiento IS NOT NULL
            ) as rendimiento_historico
        FROM maquinaria m
        JOIN combustible c ON m.id = c.maquinaria_id
        WHERE c.fecha >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)
        AND c.rendimiento IS NOT NULL
        GROUP BY m.id
        HAVING rendimiento_actual > rendimiento_historico * 1.2 -- 20% más consumo
    ");
    $alertas_consumo = $stmt_alertas->fetchAll();

} catch (PDOException $e) {
    $error = "Error en la consulta: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Análisis de Rendimiento - Combustible</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h2 class="mb-0">📊 Análisis de Rendimiento de Combustible</h2>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <!-- Alertas de consumo excesivo -->
                <?php if (!empty($alertas_consumo)): ?>
                    <div class="alert alert-warning">
                        <h5>⚠ Alertas de Consumo Excesivo</h5>
                        <ul class="mb-0">
                            <?php foreach ($alertas_consumo as $alerta): ?>
                                <li>
                                    <strong><?= htmlspecialchars($alerta['maquina']) ?></strong> 
                                    está consumiendo más de lo normal
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Tabla de análisis -->
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Máquina</th>
                                <th>Tipo</th>
                                <th>Total Cargas</th>
                                <th>Total Litros</th>
                                <th>Total Costo</th>
                                <th>Rendimiento (L/h)</th>
                                <th>Costo/Hora</th>
                                <th>Última Carga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($analisis)): ?>
                                <?php foreach ($analisis as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['maquina']) ?></td>
                                        <td><?= htmlspecialchars($item['tipo']) ?></td>
                                        <td><?= $item['total_cargas'] ?></td>
                                        <td><?= number_format($item['total_litros'], 2) ?> L</td>
                                        <td>$<?= number_format($item['total_costo'], 2) ?></td>
                                        <td>
                                            <?= $item['rendimiento_promedio'] ? 
                                                number_format($item['rendimiento_promedio'], 2) . ' L/h' : 
                                                'N/A' ?>
                                        </td>
                                        <td>
                                            <?= $item['costo_promedio_hora'] ? 
                                                '$' . number_format($item['costo_promedio_hora'], 2) : 
                                                'N/A' ?>
                                        </td>
                                        <td><?= $item['ultima_carga'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No hay datos de análisis disponibles</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Gráfico simple -->
                <?php if (!empty($analisis)): ?>
                    <div class="mt-4">
                        <h5>Rendimiento por Máquina (L/h - menor es mejor)</h5>
                        <canvas id="rendimientoChart" width="400" height="200"></canvas>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-3">
            <a href="listar.php" class="btn btn-secondary">← Volver a la lista</a>
            <a href="../dashboard_admin.php" class="btn btn-primary">🏠 Ir al Dashboard</a>
        </div>
    </div>

    <?php if (!empty($analisis)): ?>
    <script>
        const ctx = document.getElementById('rendimientoChart').getContext('2d');
        const rendimientoChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [<?php 
                    foreach ($analisis as $item) {
                        echo "'" . htmlspecialchars($item['maquina']) . "',";
                    }
                ?>],
                datasets: [{
                    label: 'Rendimiento (L/h)',
                    data: [<?php 
                        foreach ($analisis as $item) {
                            echo $item['rendimiento_promedio'] ?: '0,';
                        }
                    ?>],
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Litros por Hora'
                        }
                    }
                }
            }
        });
    </script>
    <?php endif; ?>
</body>
</html>
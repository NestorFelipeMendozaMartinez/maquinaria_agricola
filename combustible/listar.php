<?php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}

// Obtener registros de combustible
$query = "SELECT c.*, CONCAT(m.marca, ' ', m.modelo) as maquina, u.nombre as operador
          FROM combustible c
          JOIN maquinarias m ON c.maquinaria_id = m.id
          JOIN usuarios u ON c.operador_id = u.id
          ORDER BY c.fecha DESC, c.created_at DESC";
$stmt = $pdo->query($query);
$registros = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registros de Combustible</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h2 class="mb-0">📋 Registros de Combustible</h2>
                <a href="crear.php" class="btn btn-success btn-sm">➕ Nuevo Registro</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Fecha</th>
                                <th>Máquina</th>
                                <th>Litros</th>
                                <th>Costo/L</th>
                                <th>Total</th>
                                <th>Horas Trab.</th>
                                <th>Rendimiento</th>
                                <th>Operador</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($registros as $registro): ?>
                                <tr>
                                    <td><?= $registro['fecha'] ?></td>
                                    <td><?= htmlspecialchars($registro['maquina']) ?></td>
                                    <td><?= number_format($registro['cantidad_litros'], 2) ?> L</td>
                                    <td>$<?= number_format($registro['costo_por_litro'], 2) ?></td>
                                    <td>$<?= number_format($registro['costo_total'], 2) ?></td>
                                    <td>
                                        <?= $registro['horas_trabajadas'] ? 
                                            number_format($registro['horas_trabajadas'], 2) . ' h' : 
                                            'N/A' ?>
                                    </td>
                                    <td>
                                        <?= $registro['rendimiento'] ? 
                                            number_format($registro['rendimiento'], 2) . ' L/h' : 
                                            'N/A' ?>
                                    </td>
                                    <td><?= htmlspecialchars($registro['operador']) ?></td>
                                    <td>
                                        <a href="editar.php?id=<?= $registro['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                                        <a href="eliminar.php?id=<?= $registro['id'] ?>" class="btn btn-danger btn-sm" 
                                           onclick="return confirm('¿Eliminar este registro?')">🗑️</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    <a href="../dashboard_admin.php" class="btn btn-secondary">← Volver al Dashboard</a>
                    <a href="analisis.php" class="btn btn-info">📊 Ver Análisis</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}

$error = '';
$success = '';

// Obtener el ID del registro a editar
$id = $_GET['id'] ?? 0;

// Obtener lista de máquinas
$stmt_maquinas = $pdo->query("SELECT id, CONCAT(marca, ' ', modelo) as nombre FROM maquinaria WHERE estado = 'activo'");
$maquinas = $stmt_maquinas->fetchAll();

// Obtener el registro actual
$stmt = $pdo->prepare("SELECT * FROM combustible WHERE id = ?");
$stmt->execute([$id]);
$registro = $stmt->fetch();

if (!$registro) {
    $error = "Registro no encontrado";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $maquinaria_id = $_POST['maquinaria_id'];
        $fecha = $_POST['fecha'];
        $cantidad_litros = $_POST['cantidad_litros'];
        $costo_por_litro = $_POST['costo_por_litro'];
        $horas_uso_inicio = $_POST['horas_uso_inicio'] ?? null;
        $horas_uso_fin = $_POST['horas_uso_fin'] ?? null;
        $proveedor = $_POST['proveedor'] ?? '';
        $numero_factura = $_POST['numero_factura'] ?? '';
        $observaciones = $_POST['observaciones'] ?? '';
        
        // Calcular costo total
        $costo_total = $cantidad_litros * $costo_por_litro;
        
        // Calcular horas trabajadas y rendimiento
        $horas_trabajadas = null;
        $rendimiento = null;
        
        if ($horas_uso_fin && $horas_uso_inicio) {
            $horas_trabajadas = $horas_uso_fin - $horas_uso_inicio;
            if ($horas_trabajadas > 0) {
                $rendimiento = $cantidad_litros / $horas_trabajadas;
            }
        }
        
        // Actualizar en la base de datos
        $stmt = $pdo->prepare("UPDATE combustible SET 
            maquinaria_id = ?, fecha = ?, cantidad_litros = ?, costo_por_litro = ?, 
            costo_total = ?, horas_uso_inicio = ?, horas_uso_fin = ?, 
            horas_trabajadas = ?, rendimiento = ?, proveedor = ?, 
            numero_factura = ?, observaciones = ?, updated_at = CURRENT_TIMESTAMP 
            WHERE id = ?");
        
        $stmt->execute([
            $maquinaria_id, $fecha, $cantidad_litros, $costo_por_litro, $costo_total,
            $horas_uso_inicio, $horas_uso_fin, $horas_trabajadas, $rendimiento,
            $proveedor, $numero_factura, $observaciones, $id
        ]);
        
        $success = "✅ Registro actualizado exitosamente";
        
        // Recargar los datos actualizados
        $stmt = $pdo->prepare("SELECT * FROM combustible WHERE id = ?");
        $stmt->execute([$id]);
        $registro = $stmt->fetch();
        
    } catch (PDOException $e) {
        $error = "❌ Error al actualizar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Registro de Combustible</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h2 class="mb-0">✏️ Editar Registro de Combustible</h2>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>

                <?php if ($registro): ?>
                <form method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Máquina *</label>
                                <select name="maquinaria_id" class="form-select" required>
                                    <option value="">Seleccionar máquina</option>
                                    <?php foreach ($maquinas as $maquina): ?>
                                        <option value="<?= $maquina['id'] ?>" 
                                            <?= $maquina['id'] == $registro['maquinaria_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($maquina['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Fecha *</label>
                                <input type="date" name="fecha" class="form-control" 
                                       value="<?= $registro['fecha'] ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Cantidad (Litros) *</label>
                                <input type="number" step="0.01" name="cantidad_litros" 
                                       class="form-control" value="<?= $registro['cantidad_litros'] ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Costo por Litro *</label>
                                <input type="number" step="0.01" name="costo_por_litro" 
                                       class="form-control" value="<?= $registro['costo_por_litro'] ?>" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Horas de Uso - Inicio</label>
                                <input type="number" step="0.01" name="horas_uso_inicio" 
                                       class="form-control" value="<?= $registro['horas_uso_inicio'] ?>" 
                                       placeholder="Ej: 100.50">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Horas de Uso - Fin</label>
                                <input type="number" step="0.01" name="horas_uso_fin" 
                                       class="form-control" value="<?= $registro['horas_uso_fin'] ?>" 
                                       placeholder="Ej: 108.75">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Proveedor</label>
                                <input type="text" name="proveedor" class="form-control" 
                                       value="<?= htmlspecialchars($registro['proveedor']) ?>" 
                                       placeholder="Nombre de la estación de servicio">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Número de Factura</label>
                                <input type="text" name="numero_factura" class="form-control" 
                                       value="<?= htmlspecialchars($registro['numero_factura']) ?>" 
                                       placeholder="Número de factura o ticket">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea name="observaciones" class="form-control" rows="3" 
                                  placeholder="Notas adicionales..."><?= htmlspecialchars($registro['observaciones']) ?></textarea>
                    </div>
                    
                    <!-- Mostrar cálculos actuales -->
                    <?php if ($registro['horas_trabajadas']): ?>
                    <div class="alert alert-info">
                        <strong>Métricas calculadas:</strong><br>
                        Horas trabajadas: <?= number_format($registro['horas_trabajadas'], 2) ?> h<br>
                        Rendimiento: <?= number_format($registro['rendimiento'], 2) ?> L/h
                    </div>
                    <?php endif; ?>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="listar.php" class="btn btn-secondary me-md-2">← Volver a la lista</a>
                        <button type="submit" class="btn btn-warning">Actualizar Registro</button>
                    </div>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
<?php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}

$error = '';
$success = '';

// Obtener lista de máquinas
$stmt_maquinas = $pdo->query("SELECT id, CONCAT(marca, ' ', modelo) as nombre FROM maquinarias WHERE estado = 'activo'");
$maquinas = $stmt_maquinas->fetchAll();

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
        
        // Insertar en la base de datos
        $stmt = $pdo->prepare("INSERT INTO combustible 
            (maquinaria_id, fecha, cantidad_litros, costo_por_litro, costo_total, 
             horas_uso_inicio, horas_uso_fin, operador_id, proveedor, numero_factura, observaciones) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $maquinaria_id, $fecha, $cantidad_litros, $costo_por_litro, $costo_total,
            $horas_uso_inicio, $horas_uso_fin, $_SESSION['usuario']['id'],
            $proveedor, $numero_factura, $observaciones
        ]);
        
        $success = "✅ Registro de combustible guardado exitosamente";
        
    } catch (PDOException $e) {
        $error = "❌ Error al guardar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Combustible</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h2 class="mb-0">⛽ Registrar Carga de Combustible</h2>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Máquina *</label>
                                <select name="maquinaria_id" class="form-select" required>
                                    <option value="">Seleccionar máquina</option>
                                    <?php foreach ($maquinas as $maquina): ?>
                                        <option value="<?= $maquina['id'] ?>">
                                            <?= htmlspecialchars($maquina['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Fecha *</label>
                                <input type="date" name="fecha" class="form-control" 
                                       value="<?= date('Y-m-d') ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Cantidad (Litros) *</label>
                                <input type="number" step="0.01" name="cantidad_litros" 
                                       class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Costo por Litro *</label>
                                <input type="number" step="0.01" name="costo_por_litro" 
                                       class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Horas de Uso - Inicio</label>
                                <input type="number" step="0.01" name="horas_uso_inicio" 
                                       class="form-control" placeholder="Ej: 100.50">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Horas de Uso - Fin</label>
                                <input type="number" step="0.01" name="horas_uso_fin" 
                                       class="form-control" placeholder="Ej: 108.75">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Proveedor</label>
                                <input type="text" name="proveedor" class="form-control" 
                                       placeholder="Nombre de la estación de servicio">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Número de Factura</label>
                                <input type="text" name="numero_factura" class="form-control" 
                                       placeholder="Número de factura o ticket">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea name="observaciones" class="form-control" rows="3" 
                                  placeholder="Notas adicionales..."></textarea>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="../dashboard_admin.php" class="btn btn-secondary me-md-2">Cancelar</a>
                        <button type="submit" class="btn btn-success">Guardar Registro</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
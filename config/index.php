
<?php
session_start();
require_once '../config/conexion.php';
require_once '../includes/configuracion.php';
require_once '../includes/logger.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'administrador') {
    header("Location: ../login.php");
    exit;
}

$configSistema = new ConfiguracionSistema($pdo);
$logger = new AuditoriaLogger($pdo);

// Obtener categorías
$categorias = $configSistema->obtenerCategorias();
$categoriaActual = $_GET['categoria'] ?? ($categorias[0] ?? 'sistema');

// Obtener configuraciones de la categoría actual
$configuraciones = $configSistema->obtenerTodasPorCategoria($categoriaActual);

// Procesar guardado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cambios = 0;
    foreach ($_POST['config'] as $clave => $valor) {
        if ($configSistema->establecer($categoriaActual, $clave, $valor, $_SESSION['usuario']['id'])) {
            $cambios++;
        }
    }
    
    if ($cambios > 0) {
        $logger->registrarAccion('UPDATE', 'configuraciones', null, null, [
            'categoria' => $categoriaActual,
            'cambios' => $cambios
        ]);
        $mensaje = "✅ {$cambios} configuraciones actualizadas correctamente";
        $tipoMensaje = 'success';
        
        // Recargar configuraciones
        $configuraciones = $configSistema->obtenerTodasPorCategoria($categoriaActual);
    } else {
        $mensaje = "⚠️ No se realizaron cambios";
        $tipoMensaje = 'warning';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Configuraciones del Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container-fluid mt-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">⚙️ Categorías</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php foreach ($categorias as $categoria): ?>
                            <a href="?categoria=<?= $categoria ?>" 
                               class="list-group-item list-group-item-action <?= $categoria === $categoriaActual ? 'active' : '' ?>">
                                <i class="fas fa-cog me-2"></i>
                                <?= ucfirst($categoria) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Contenido principal -->
            <div class="col-md-9">
                <div class="card shadow">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0" id="tituloCategoria">
                            <i class="fas fa-sliders-h me-2"></i>
                            Configuraciones de <?= ucfirst($categoriaActual) ?>
                        </h4>
                        <a href="../dashboard_admin.php" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left"></i> Dashboard
                        </a>
                    </div>

                    <div class="card-body">
                        <?php if (isset($mensaje)): ?>
                            <div class="alert alert-<?= $tipoMensaje ?> alert-dismissible fade show">
                                <?= $mensaje ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="post" id="formConfiguraciones">
                            <div class="row">
                                <?php foreach ($configuraciones as $clave => $config): ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <label class="form-label fw-bold">
                                                    <?= ucfirst(str_replace('_', ' ', $clave)) ?>
                                                </label>
                                                
                                                <?php if ($config['tipo_dato'] === 'boolean'): ?>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="config[<?= $clave ?>]" value="true"
                                                               <?= $config['valor'] ? 'checked' : '' ?>>
                                                        <label class="form-check-label">
                                                            <?= $config['valor'] ? 'Activado' : 'Desactivado' ?>
                                                        </label>
                                                    </div>
                                                
                                                <?php elseif ($config['tipo_dato'] === 'integer'): ?>
                                                    <input type="number" class="form-control" 
                                                           name="config[<?= $clave ?>]" 
                                                           value="<?= $config['valor'] ?>" 
                                                           step="1">
                                                
                                                <?php elseif ($config['tipo_dato'] === 'float'): ?>
                                                    <input type="number" class="form-control" 
                                                           name="config[<?= $clave ?>]" 
                                                           value="<?= $config['valor'] ?>" 
                                                           step="0.01">
                                                
                                                <?php elseif ($config['tipo_dato'] === 'json' && is_array($config['valor'])): ?>
                                                    <textarea class="form-control" name="config[<?= $clave ?>]" 
                                                              rows="3" style="font-family: monospace;"><?= implode("\n", $config['valor']) ?></textarea>
                                                    <small class="text-muted">Una opción por línea</small>
                                                
                                                <?php else: ?>
                                                    <input type="text" class="form-control" 
                                                           name="config[<?= $clave ?>]" 
                                                           value="<?= htmlspecialchars($config['valor']) ?>">
                                                <?php endif; ?>

                                                <?php if (!empty($config['descripcion'])): ?>
                                                    <div class="form-text"><?= $config['descripcion'] ?></div>
                                                <?php endif; ?>
                                                
                                                <?php if ($config['valor'] != $config['valor_por_defecto']): ?>
                                                    <small class="text-warning">
                                                        <i class="fas fa-info-circle"></i>
                                                        Valor por defecto: <?= $config['valor_por_defecto'] ?>
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <?php if (!empty($configuraciones)): ?>
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-save"></i> Guardar Cambios
                                    </button>
                                    <a href="?categoria=<?= $categoriaActual ?>" class="btn btn-secondary">
                                        <i class="fas fa-undo"></i> Restablecer
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    No hay configuraciones definidas para esta categoría.
                                </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <!-- Estadísticas -->
                <div class="card mt-4 shadow">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Estadísticas</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="border rounded p-3">
                                    <h3 class="text-primary"><?= count($configuraciones) ?></h3>
                                    <small class="text-muted">Configuraciones</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border rounded p-3">
                                    <h3 class="text-success"><?= count($categorias) ?></h3>
                                    <small class="text-muted">Categorías</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border rounded p-3">
                                    <h3 class="text-warning"><?= date('Y-m-d H:i') ?></h3>
                                    <small class="text-muted">Última carga</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border rounded p-3">
                                    <h3 class="text-danger">v2.0</h3>
                                    <small class="text-muted">Versión Sistema</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
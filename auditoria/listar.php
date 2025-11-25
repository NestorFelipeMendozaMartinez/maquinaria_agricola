<?php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'administrador') {
    header("Location: ../login.php");
    exit;
}

// Paginación
$pagina = $_GET['pagina'] ?? 1;
$porPagina = 20;
$offset = ($pagina - 1) * $porPagina;

// Filtros
$filtroAccion = $_GET['accion'] ?? '';
$filtroTabla = $_GET['tabla'] ?? '';
$filtroUsuario = $_GET['usuario'] ?? '';

// Consulta con filtros
$where = [];
$params = [];

if ($filtroAccion) {
    $where[] = "al.accion = ?";
    $params[] = $filtroAccion;
}

if ($filtroTabla) {
    $where[] = "al.tabla_afectada = ?";
    $params[] = $filtroTabla;
}

if ($filtroUsuario) {
    $where[] = "u.nombre LIKE ?";
    $params[] = "%$filtroUsuario%";
}

$whereClause = $where ? "WHERE " . implode(" AND ", $where) : "";

// Obtener logs
$query = "SELECT al.*, u.nombre as usuario_nombre 
          FROM auditoria_logs al 
          LEFT JOIN usuarios u ON al.usuario_id = u.id 
          $whereClause 
          ORDER BY al.fecha_accion DESC 
          LIMIT $offset, $porPagina";
          
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$logs = $stmt->fetchAll();

// Total para paginación
$queryTotal = "SELECT COUNT(*) as total FROM auditoria_logs al LEFT JOIN usuarios u ON al.usuario_id = u.id $whereClause";
$stmtTotal = $pdo->prepare($queryTotal);
$stmtTotal->execute($params);
$total = $stmtTotal->fetch()['total'];
$totalPaginas = ceil($total / $porPagina);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Auditoría del Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h2 class="mb-0">📋 Registros de Auditoría</h2>
            </div>
            <div class="card-body">
                <!-- Filtros -->
                <form method="get" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label">Acción</label>
                        <select name="accion" class="form-select">
                            <option value="">Todas</option>
                            <option value="CREATE" <?= $filtroAccion === 'CREATE' ? 'selected' : '' ?>>Crear</option>
                            <option value="UPDATE" <?= $filtroAccion === 'UPDATE' ? 'selected' : '' ?>>Editar</option>
                            <option value="DELETE" <?= $filtroAccion === 'DELETE' ? 'selected' : '' ?>>Eliminar</option>
                            <option value="LOGIN" <?= $filtroAccion === 'LOGIN' ? 'selected' : '' ?>>Login</option>
                            <option value="LOGOUT" <?= $filtroAccion === 'LOGOUT' ? 'selected' : '' ?>>Logout</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tabla</label>
                        <select name="tabla" class="form-select">
                            <option value="">Todas</option>
                            <option value="usuarios" <?= $filtroTabla === 'usuarios' ? 'selected' : '' ?>>Usuarios</option>
                            <option value="maquinaria" <?= $filtroTabla === 'maquinaria' ? 'selected' : '' ?>>Maquinaria</option>
                            <option value="combustible" <?= $filtroTabla === 'combustible' ? 'selected' : '' ?>>Combustible</option>
                            <option value="mantenimientos" <?= $filtroTabla === 'mantenimientos' ? 'selected' : '' ?>>Mantenimientos</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Usuario</label>
                        <input type="text" name="usuario" class="form-control" value="<?= htmlspecialchars($filtroUsuario) ?>">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">Filtrar</button>
                        <a href="listar.php" class="btn btn-secondary">Limpiar</a>
                    </div>
                </form>

                <!-- Tabla de logs -->
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Fecha/Hora</th>
                                <th>Usuario</th>
                                <th>Acción</th>
                                <th>Tabla</th>
                                <th>Registro ID</th>
                                <th>IP</th>
                                <th>Detalles</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td><?= $log['fecha_accion'] ?></td>
                                    <td><?= htmlspecialchars($log['usuario_nombre'] ?? 'Sistema') ?></td>
                                    <td>
                                        <span class="badge bg-<?= 
                                            $log['accion'] === 'CREATE' ? 'success' : 
                                            ($log['accion'] === 'UPDATE' ? 'warning' : 
                                            ($log['accion'] === 'DELETE' ? 'danger' : 'info'))
                                        ?>">
                                            <?= $log['accion'] ?>
                                        </span>
                                    </td>
                                    <td><?= $log['tabla_afectada'] ?></td>
                                    <td><?= $log['registro_id'] ?></td>
                                    <td><?= $log['ip_address'] ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-info" onclick="mostrarDetalles(<?= $log['id'] ?>)">
                                            Ver
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <?php if ($totalPaginas > 1): ?>
                <nav>
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                            <li class="page-item <?= $i == $pagina ? 'active' : '' ?>">
                                <a class="page-link" href="?pagina=<?= $i ?>&accion=<?= $filtroAccion ?>&tabla=<?= $filtroTabla ?>&usuario=<?= $filtroUsuario ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-3">
            <a href="../dashboard_admin.php" class="btn btn-secondary">← Volver al Dashboard</a>
        </div>
    </div>

    <!-- Modal para detalles -->
    <div class="modal fade" id="modalDetalles" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalles de Auditoría</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detallesContenido">
                    <!-- Contenido cargado por JavaScript -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function mostrarDetalles(logId) {
        fetch(`obtener_detalles.php?id=${logId}`)
            .then(response => response.json())
            .then(data => {
                let contenido = `
                    <p><strong>ID:</strong> ${data.id}</p>
                    <p><strong>Fecha:</strong> ${data.fecha_accion}</p>
                    <p><strong>Usuario:</strong> ${data.usuario_nombre || 'Sistema'}</p>
                    <p><strong>Acción:</strong> ${data.accion}</p>
                    <p><strong>Tabla:</strong> ${data.tabla_afectada}</p>
                    <p><strong>Registro ID:</strong> ${data.registro_id}</p>
                    <p><strong>IP:</strong> ${data.ip_address}</p>
                    <p><strong>User Agent:</strong> ${data.user_agent}</p>
                `;
                
                if (data.datos_anteriores) {
                    contenido += `<p><strong>Datos Anteriores:</strong></p><pre>${JSON.stringify(JSON.parse(data.datos_anteriores), null, 2)}</pre>`;
                }
                
                if (data.datos_nuevos) {
                    contenido += `<p><strong>Datos Nuevos:</strong></p><pre>${JSON.stringify(JSON.parse(data.datos_nuevos), null, 2)}</pre>`;
                }
                
                document.getElementById('detallesContenido').innerHTML = contenido;
                new bootstrap.Modal(document.getElementById('modalDetalles')).show();
            });
    }
    </script>
</body>
</html>
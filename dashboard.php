<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: usuarios/login.php");
    exit;
}

$nombre = $_SESSION['usuario']['nombre'];
$rol = $_SESSION['usuario']['rol'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Principal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container text-center mt-5">
    <div class="card shadow p-4">
        <h2 class="mb-3">👋 Bienvenido, <?= htmlspecialchars($nombre) ?></h2>
        <h5 class="text-muted">(Rol: <?= htmlspecialchars($rol) ?>)</h5>

        <hr>

        <?php if ($rol === 'administrador'): ?>
            <h4 class="text-success mt-4">Panel de Administrador</h4>
            <div class="d-grid gap-2 col-6 mx-auto">
                <a href="mantenimientos/listar.php" class="btn btn-primary">📋 Ver todos los mantenimientos</a>
                <a href="mantenimientos/crear.php" class="btn btn-success">➕ Registrar nuevo mantenimiento</a>
                <a href="usuarios/listar.php" class="btn btn-warning">👥 Ver usuarios</a>
                <a href="estadisticas.php" class="btn btn-info text-white">📊 Ver estadísticas</a>
            </div>
        <?php else: ?>
            <h4 class="text-primary mt-4">Panel de Operador</h4>
            <div class="d-grid gap-2 col-6 mx-auto">
                <a href="mantenimientos/crear.php" class="btn btn-success">➕ Registrar mantenimiento</a>
                <a href="mantenimientos/listar.php" class="btn btn-secondary">📋 Ver mis mantenimientos</a>
            </div>
        <?php endif; ?>

        <hr>
        <a href="usuarios/logout.php" class="btn btn-danger">Cerrar Sesión</a>
    </div>
</div>
<!-- En dashboard.php, después de la tabla -->
<div class="row mt-4">
    <div class="col-12">
        <a href="reportes/generar_pdf_mantenimientos.php" class="btn btn-danger btn-sm">
            <i class="fas fa-file-pdf"></i> Exportar a PDF
        </a>
        <a href="reportes/generar.php" class="btn btn-primary btn-sm">
            <i class="fas fa-chart-bar"></i> Otros Reportes
        </a>
    </div>
</div>
</body>
</html>

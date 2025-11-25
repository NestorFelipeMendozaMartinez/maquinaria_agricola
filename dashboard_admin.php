<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Verificar que sea administrador
if ($_SESSION['usuario']['rol'] !== 'administrador' && $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: dashboard_operador.php");
    exit;
}

$nombre = $_SESSION['usuario']['nombre'];
$rol = $_SESSION['usuario']['rol'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container text-center mt-5">
    <div class="card shadow p-4">
        <h2 class="mb-3">👑 Panel de Administrador</h2>
        <h5 class="text-muted">Bienvenido, <?= htmlspecialchars($nombre) ?></h5>
        
        <hr>
        
        <div class="d-grid gap-2 col-6 mx-auto">
            <a href="mantenimientos/listar.php" class="btn btn-primary">📋 Ver todos los mantenimientos</a>
            <a href="mantenimientos/crear.php" class="btn btn-success">➕ Registrar nuevo mantenimiento</a>
            <a href="usuarios/listar.php" class="btn btn-warning">👥 Gestionar usuarios</a>
            <a href="api/estadisticas.php" class="btn btn-info text-white">📊 Ver estadísticas</a>
            <a href="maquinaria/listar.php" class="btn btn-primary"> Maquinaria</a>
            <a href="reportes/generar.php" class="btn btn-danger">📋 Reportes</a>
            <a href="combustible/analisis.php" class="btn btn-info text-white">📊 Análisis Combustible</a>


            <div class="mt-3">
                <a href="reportes/generar_pdf_mantenimientos.php" class="btn btn-danger btn-sm">
                    📄 Descargar PDF
                </a>
            </div>
        </div>
        
        <hr>
        <a href="usuarios/logout.php" class="btn btn-danger">Cerrar Sesión</a>
    </div>
</div>
</body>
</html>
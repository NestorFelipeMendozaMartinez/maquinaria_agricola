<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'operador') {
    header("Location: login.php");
    exit;
}
$nombre = $_SESSION['usuario']['nombre'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Operador</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-center mt-5">
<h2>👷‍♂️ Bienvenido Operador, <?php echo htmlspecialchars($nombre); ?> 👋</h2>
<div class="mt-4">
    <a href="maquinaria/listar.php" class="btn btn-success m-2">🚜 Ver Maquinaria</a>
    <a href="mantenimientos/crear.php" class="btn btn-warning m-2">🧰 Registrar Mantenimiento</a>
    <a href="mantenimientos/listar.php" class="btn btn-info m-2">📋 Ver Mantenimientos</a>
    <a href="reportes/generar.php" class="btn btn-secondary m-2">📄 Generar Reporte</a>
    <a href="logout.php" class="btn btn-danger m-2">🚪 Cerrar Sesión</a>
</div>
</body>
</html>

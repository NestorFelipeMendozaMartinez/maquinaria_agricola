<?php
// maquinaria/crear.php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/auth.php';
verificar_sesion();

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'] ?? '';
    $marca = $_POST['marca'] ?? '';
    $modelo = $_POST['modelo'] ?? '';
    $anio = $_POST['año'] ?? date('Y');
    $numero_serie = $_POST['numero_serie'] ?? 'SIN_SERIE_' . time();
    $horas_uso = $_POST['horas_uso'] ?? 0;

    $stmt = $pdo->prepare("INSERT INTO maquinaria (tipo, marca, modelo, año, numero_serie, horas_uso, estado) VALUES (?, ?, ?, ?, ?, ?, 'disponible')");
    $stmt->execute([$tipo, $marca, $modelo, $anio, $numero_serie, $horas_uso]);
    $mensaje = "Máquina creada.";
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Crear Máquina</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <a href="listar.php" class="btn btn-link">&larr; Volver</a>
  <h4>Agregar Máquina</h4>
  <?php if($mensaje): ?><div class="alert alert-success"><?php echo $mensaje; ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3">
      <label>Tipo</label>
      <select name="tipo" class="form-select" required>
        <option value="tractor">tractor</option>
        <option value="cosechadora">cosechadora</option>
        <option value="sembradora">sembradora</option>
        <option value="fumigadora">fumigadora</option>
      </select>
    </div>
    <div class="mb-3">
      <label>Marca</label>
      <input name="marca" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Modelo</label>
      <input name="modelo" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Año</label>
      <input name="año" class="form-control" type="number" value="<?php echo date('Y'); ?>" required>
    </div>
    <div class="mb-3">
      <label>Número de serie</label>
      <input name="numero_serie" class="form-control">
    </div>
    <div class="mb-3">
      <label>Horas de uso</label>
      <input name="horas_uso" class="form-control" type="number" value="0">
    </div>
    <button class="btn btn-primary">Crear</button>
  </form>
</div>
</body>
</html>

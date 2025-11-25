<?php
// mantenimientos/crear.php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/auth.php';
verificar_sesion();

$mensaje = '';
// obtener máquinas para el select
$stm = $pdo->query("SELECT id, marca, modelo FROM maquinaria WHERE estado != 'baja_tecnica' ORDER BY marca");
$maquinas = $stm->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $maquinaria_id = $_POST['maquinaria_id'] ?? null;
    $tipo = $_POST['tipo_mantenimiento'] ?? 'preventivo';
    $fecha_realizado = $_POST['fecha_realizado'] ?? date('Y-m-d');
    $proxima_fecha = $_POST['proxima_fecha'] ?? null;
    $costo = floatval($_POST['costo'] ?? 0);
    $tecnico = $_POST['tecnico'] ?? 'Desconocido';
    $descripcion = $_POST['descripcion'] ?? '';
    $repuestos_usados = $_POST['repuestos_usados'] ?? '';

    if (!$maquinaria_id) {
        $mensaje = "Selecciona una máquina.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO mantenimientos (maquinaria_id, tipo_mantenimiento, fecha_realizado, proxima_fecha, costo, tecnico, descripcion, repuestos_usados) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$maquinaria_id, $tipo, $fecha_realizado, $proxima_fecha, $costo, $tecnico, $descripcion, $repuestos_usados]);
        $mensaje = "Mantenimiento registrado.";
        // opcional: marcar maquina en mantenimiento
        $pdo->prepare("UPDATE maquinaria SET estado = 'en_mantenimiento' WHERE id = ?")->execute([$maquinaria_id]);
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Registrar Mantenimiento</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <a href="listar.php" class="btn btn-link">&larr; Volver</a>
  <h4>Registrar Mantenimiento</h4>
  <?php if($mensaje): ?><div class="alert alert-success"><?php echo $mensaje; ?></div><?php endif; ?>

  <form method="post">
    <div class="mb-3">
      <label>Máquina</label>
      <select name="maquinaria_id" class="form-select" required>
        <option value="">Seleccione una máquina</option>
        <?php foreach($maquinas as $m): ?>
          <option value="<?php echo $m['id']; ?>"><?php echo htmlspecialchars($m['marca'].' '.$m['modelo']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Tipo de mantenimiento</label>
      <select name="tipo_mantenimiento" class="form-select">
        <option value="preventivo">Preventivo</option>
        <option value="correctivo">Correctivo</option>
        <option value="revision_tecnica">Revisión técnica</option>
      </select>
    </div>
    <div class="mb-3">
      <label>Fecha realizado</label>
      <input type="date" name="fecha_realizado" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
    </div>
    <div class="mb-3">
      <label>Próxima fecha</label>
      <input type="date" name="proxima_fecha" class="form-control">
    </div>
    <div class="mb-3">
      <label>Costo</label>
      <input type="number" step="0.01" name="costo" class="form-control" placeholder="150000">
    </div>
    <div class="mb-3">
      <label>Técnico</label>
      <input name="tecnico" class="form-control">
    </div>
    <div class="mb-3">
      <label>Descripción</label>
      <textarea name="descripcion" class="form-control"></textarea>
    </div>
    <div class="mb-3">
      <label>Repuestos usados</label>
      <input name="repuestos_usados" class="form-control">
    </div>
    <button class="btn btn-primary">Registrar</button>
  </form>
</div>
</body>
</html>

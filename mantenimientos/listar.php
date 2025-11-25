<?php
// mantenimientos/listar.php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/auth.php';
verificar_sesion();

$stmt = $pdo->query("SELECT m.*, ma.marca, ma.modelo FROM mantenimientos m JOIN maquinaria ma ON m.maquinaria_id = ma.id ORDER BY m.id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Mantenimientos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between">
    <h4>🧰 Mantenimientos</h4>
    <div>
      <a href="/maquinaria_agricola/dashboard_<?php echo $_SESSION['usuario']['rol']; ?>.php" class="btn btn-outline-secondary">Volver</a>
      <a href="crear.php" class="btn btn-primary">Registrar Mantenimiento</a>
    </div>
  </div>

  <table class="table table-striped mt-3">
    <thead><tr><th>ID</th><th>Máquina</th><th>Tipo</th><th>Fecha</th><th>Próx</th><th>Costo</th><th>Técnico</th></tr></thead>
    <tbody>
    <?php foreach($rows as $r): ?>
      <tr>
        <td><?php echo $r['id']; ?></td>
        <td><?php echo htmlspecialchars($r['marca'].' '.$r['modelo']); ?></td>
        <td><?php echo htmlspecialchars($r['tipo_mantenimiento']); ?></td>
        <td><?php echo $r['fecha_realizado']; ?></td>
        <td><?php echo $r['proxima_fecha']; ?></td>
        <td><?php echo $r['costo']; ?></td>
        <td><?php echo htmlspecialchars($r['tecnico']); ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>

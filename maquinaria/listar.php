<?php
// maquinaria/listar.php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/auth.php';
verificar_sesion();

$stmt = $pdo->query("SELECT * FROM maquinaria ORDER BY id DESC");
$maquinas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Maquinaria</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between">
    <h4>🚜 Maquinaria</h4>
    <div>
      <a href="/maquinaria_agricola/dashboard_<?php echo $_SESSION['usuario']['rol']; ?>.php" class="btn btn-outline-secondary">Volver</a>
      <a href="crear.php" class="btn btn-primary">Agregar Máquina</a>
    </div>
  </div>
  <table class="table table-striped mt-3">
    <thead>
      <tr><th>ID</th><th>Tipo</th><th>Marca</th><th>Modelo</th><th>Horas</th><th>Estado</th></tr>
    </thead>
    <tbody>
      <?php foreach($maquinas as $m): ?>
        <tr>
          <td><?php echo $m['id']; ?></td>
          <td><?php echo htmlspecialchars($m['tipo']); ?></td>
          <td><?php echo htmlspecialchars($m['marca']); ?></td>
          <td><?php echo htmlspecialchars($m['modelo']); ?></td>
          <td><?php echo $m['horas_uso']; ?></td>
          <td><?php echo $m['estado']; ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>

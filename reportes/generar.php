<?php
// reportes/generar.php
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../includes/auth.php';
verificar_sesion();

$stmt = $pdo->query("SELECT m.id, CONCAT(m.marca,' ',m.modelo) as maquina, m.horas_uso, m.estado, COALESCE(MAX(man.fecha_realizado), m.fecha_registro) as ultimo_mantenimiento FROM maquinaria m LEFT JOIN mantenimientos man ON m.id = man.maquinaria_id GROUP BY m.id ORDER BY m.id");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Reportes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <a href="/maquinaria_agricola/dashboard_<?php echo $_SESSION['usuario']['rol']; ?>.php" class="btn btn-link">&larr; Volver</a>
  <h4>📄 Reporte: Mantenimientos & Maquinaria</h4>
  
  <!-- TABLA -->
  <table class="table table-sm mt-3">
    <thead><tr><th>ID</th><th>Máquina</th><th>Horas</th><th>Estado</th><th>Último mantenimiento</th></tr></thead>
    <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?php echo $r['id']; ?></td>
          <td><?php echo htmlspecialchars($r['maquina']); ?></td>
          <td><?php echo $r['horas_uso']; ?></td>
          <td><?php echo $r['estado']; ?></td>
          <td><?php echo $r['ultimo_mantenimiento']; ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  
  <!-- BOTÓN PDF (CORREGIDO) -->
  <div class="mt-3">
    <a href="generar_pdf_mantenimientos.php" class="btn btn-danger btn-sm">
      📄 Descargar PDF
    </a>
  </div>
</div>
</body>
</html>
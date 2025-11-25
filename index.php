<?php
require_once 'config/database.php';

// Obtener lista de maquinaria
$stmt = $pdo->query("SELECT * FROM maquinaria ORDER BY id");
$maquinas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Listado de Maquinaria</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h1 class="mb-4">Listado de Maquinaria</h1>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Tipo</th>
        <th>Marca</th>
        <th>Modelo</th>
        <th>Año</th>
        <th>Horas de Uso</th>
        <th>Estado</th>
        <th>Fecha Registro</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($maquinas as $m): ?>
        <tr>
          <td><?= htmlspecialchars($m['id']) ?></td>
          <td><?= htmlspecialchars($m['tipo']) ?></td>
          <td><?= htmlspecialchars($m['marca']) ?></td>
          <td><?= htmlspecialchars($m['modelo']) ?></td>
          <td><?= htmlspecialchars($m['año']) ?></td>
          <td><?= htmlspecialchars($m['horas_uso']) ?></td>
          <td><?= htmlspecialchars($m['estado']) ?></td>
          <td><?= htmlspecialchars($m['fecha_registro']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>

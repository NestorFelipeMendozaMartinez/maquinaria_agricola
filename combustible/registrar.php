<?php
// combustible/registrar.php
require_once '../includes/auth.php';
require_once '../config/database.php';
verificar_sesion();

// Obtener máquinas disponibles
$stmt = $pdo->query("
SELECT id, CONCAT(marca, ' ', modelo, ' (', tipo, ')') AS nombre_completo, horas_uso
FROM maquinaria
WHERE estado IN ('disponible', 'alquilado')
ORDER BY marca, modelo
");
$maquinas = $stmt->fetchAll();

if ($_POST) {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO combustible
            (maquinaria_id, fecha, cantidad_litros, precio_por_litro,
            horas_uso_inicio, operador, ubicacion, observaciones)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $resultado = $stmt->execute([
            $_POST['maquinaria_id'],
            $_POST['fecha'],
            $_POST['cantidad_litros'],
            $_POST['precio_por_litro'],
            $_POST['horas_uso_inicio'],
            $_POST['operador'],
            $_POST['ubicacion'],
            $_POST['observaciones']
        ]);

        if ($resultado) {
            $mensaje = "✅ Registro de combustible guardado correctamente.";
        } else {
            $error = "❌ Error al guardar el registro.";
        }

    } catch (Exception $e) {
        $error = "⚠️ Ocurrió un error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Carga de Combustible</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-4">⛽ Registrar Carga de Combustible</h2>

    <?php if (isset($mensaje)): ?>
        <div class="alert alert-success"><?= $mensaje ?></div>
    <?php elseif (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="maquinaria_id" class="form-label">Máquina</label>
            <select name="maquinaria_id" id="maquinaria_id" class="form-select" required>
                <option value="">Seleccionar...</option>
                <?php foreach ($maquinas as $m): ?>
                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nombre_completo']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="fecha" class="form-label">Fecha</label>
            <input type="date" name="fecha" id="fecha" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="cantidad_litros" class="form-label">Cantidad (litros)</label>
            <input type="number" step="0.01" name="cantidad_litros" id="cantidad_litros" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="precio_por_litro" class="form-label">Precio por litro</label>
            <input type="number" step="0.01" name="precio_por_litro" id="precio_por_litro" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="horas_uso_inicio" class="form-label">Horas de uso (inicio)</label>
            <input type="number" name="horas_uso_inicio" id="horas_uso_inicio" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="operador" class="form-label">Operador</label>
            <input type="text" name="operador" id="operador" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="ubicacion" class="form-label">Ubicación</label>
            <input type="text" name="ubicacion" id="ubicacion" class="form-control">
        </div>

        <div class="mb-3">
            <label for="observaciones" class="form-label">Observaciones</label>
            <textarea name="observaciones" id="observaciones" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Guardar Registro</button>
        <a href="../dashboard.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
</body>
</html>

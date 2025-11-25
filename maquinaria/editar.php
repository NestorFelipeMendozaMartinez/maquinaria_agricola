<?php
require_once "../config/conexion.php";

session_start();

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM maquinaria WHERE id = ?");
$stmt->execute([$id]);
$maq = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE maquinaria SET tipo=?, marca=?, modelo=?, año=?, numero_serie=?, horas_uso=?, estado=?, fecha_registro=?, latitud=?, longitud=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['tipo'],
        $_POST['marca'],
        $_POST['modelo'],
        $_POST['año'],
        $_POST['numero_serie'],
        $_POST['horas_uso'],
        $_POST['estado'],
        $_POST['fecha_registro'],
        $_POST['latitud'],
        $_POST['longitud'],
        $id
    ]);
    header("Location: listar.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Maquinaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="text-center mb-4">✏️ Editar Maquinaria</h2>
    <form method="POST" class="card p-4 shadow-lg">
        <?php foreach ($maq as $campo => $valor): if($campo != 'id'): ?>
            <div class="mb-3">
                <label><?= ucfirst(str_replace('_', ' ', $campo)) ?>:</label>
                <input type="text" name="<?= $campo ?>" class="form-control" value="<?= htmlspecialchars($valor) ?>">
            </div>
        <?php endif; endforeach; ?>
        <div class="text-center">
            <button type="submit" class="btn btn-warning">Actualizar</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
</body>
</html>

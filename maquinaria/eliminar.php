<?php
require_once "../config/conexion.php";
$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM maquinaria WHERE id = ?");
$stmt->execute([$id]);
header("Location: listar.php");
exit();
?>

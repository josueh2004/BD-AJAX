<?php
require_once '../config/database.php';

$conexion = conectar();
$resultado = $conexion->query("SELECT * FROM productos ORDER BY clave ASC");

$productos = [];
while ($p = $resultado->fetch_assoc()) {
    $productos[] = $p;
}

$conexion->close();
header('Content-Type: application/json');
echo json_encode($productos);
?>
<?php
require_once '../config/database.php';

$response = ['success' => false, 'producto' => null];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $conexion = conectar();
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE clave = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($producto = $resultado->fetch_assoc()) {
        $response['success'] = true;
        $response['producto'] = $producto;
    }
    $stmt->close();
    $conexion->close();
}

header('Content-Type: application/json');
echo json_encode($response);
?>
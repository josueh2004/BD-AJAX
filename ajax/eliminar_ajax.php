<?php
require_once '../config/database.php';

$response = ['success' => false, 'message' => ''];

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id > 0) {
    $conexion = conectar();
    
    $stmt = $conexion->prepare("SELECT clave FROM productos WHERE clave = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->close();
        
        $stmt = $conexion->prepare("DELETE FROM productos WHERE clave = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Producto eliminado correctamente.';
        } else {
            $response['message'] = 'Error al eliminar el producto.';
        }
        $stmt->close();
    } else {
        $response['message'] = 'Producto no encontrado.';
    }
    $conexion->close();
} else {
    $response['message'] = 'ID inválido.';
}

header('Content-Type: application/json');
echo json_encode($response);
?>
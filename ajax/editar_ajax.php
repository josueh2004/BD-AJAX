<?php
require_once '../config/database.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $nombre = trim(htmlspecialchars($_POST['nombre'] ?? ''));
    $precio = trim($_POST['precio'] ?? '');
    $descripcion = trim(htmlspecialchars($_POST['descripcion'] ?? ''));
    
    $errores = [];
    
    if ($id <= 0) $errores[] = 'ID inválido.';
    if (empty($nombre)) $errores[] = 'El nombre es obligatorio.';
    if (empty($precio)) $errores[] = 'El precio es obligatorio.';
    if (!is_numeric($precio) || $precio < 0) $errores[] = 'El precio debe ser un número válido.';
    if (empty($descripcion)) $errores[] = 'La descripción es obligatoria.';
    
    if (empty($errores)) {
        $conexion = conectar();
        $stmt = $conexion->prepare("UPDATE productos SET nombre=?, precio=?, descripcion=? WHERE clave=?");
        $stmt->bind_param("sdsi", $nombre, $precio, $descripcion, $id);
        
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Producto actualizado correctamente.';
        } else {
            $response['message'] = 'Error al actualizar: ' . $conexion->error;
        }
        $stmt->close();
        $conexion->close();
    } else {
        $response['message'] = implode(', ', $errores);
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>
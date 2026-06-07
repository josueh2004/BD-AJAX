<?php
require_once '../config/database.php';

$response = ['success' => false, 'message' => '', 'producto' => null];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim(htmlspecialchars($_POST['nombre'] ?? ''));
    $precio = trim($_POST['precio'] ?? '');
    $descripcion = trim(htmlspecialchars($_POST['descripcion'] ?? ''));
    
    $errores = [];
    
    if (empty($nombre)) $errores[] = 'El nombre es obligatorio.';
    if (empty($precio)) $errores[] = 'El precio es obligatorio.';
    if (!is_numeric($precio) || $precio < 0) $errores[] = 'El precio debe ser un número válido.';
    if (empty($descripcion)) $errores[] = 'La descripción es obligatoria.';
    
    if (empty($errores)) {
        $conexion = conectar();
        $stmt = $conexion->prepare("INSERT INTO productos (nombre, precio, descripcion) VALUES (?, ?, ?)");
        $stmt->bind_param("sds", $nombre, $precio, $descripcion);
        
        if ($stmt->execute()) {
            $id = $conexion->insert_id;
            $response['success'] = true;
            $response['message'] = 'Producto creado correctamente.';
            $response['producto'] = [
                'clave' => $id,
                'nombre' => $nombre,
                'precio' => $precio,
                'descripcion' => $descripcion
            ];
        } else {
            $response['message'] = 'Error al guardar: ' . $conexion->error;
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
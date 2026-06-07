<?php
require_once 'config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php?msg=error");
    exit;
}

$conexion = conectar();
$stmt = $conexion->prepare("SELECT nombre FROM productos WHERE clave = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$producto = $resultado->fetch_assoc();
$stmt->close();

if (!$producto) {
    $conexion->close();
    header("Location: index.php?msg=error");
    exit;
}

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0"><i class="bi bi-trash"></i> Eliminar Producto</h2>
    <a href="index.php" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div id="alertContainer"></div>

<div class="card shadow-sm border-danger">
    <div class="card-header bg-danger text-white fw-semibold">
        <i class="bi bi-exclamation-triangle"></i> Confirmar Eliminación
    </div>
    <div class="card-body text-center">
        <i class="bi bi-question-circle fs-1 text-danger mb-3 d-block"></i>
        <h4>¿Estás seguro de eliminar este producto?</h4>
        <p class="mb-3">
            <strong>Producto:</strong> <?php echo htmlspecialchars($producto['nombre']); ?>
        </p>
        <p class="text-muted">Esta acción no se puede deshacer.</p>
        
        <div class="d-flex gap-2 justify-content-center mt-4">
            <button id="btnEliminar" class="btn btn-danger">
                <i class="bi bi-check-circle"></i> Sí, Eliminar
            </button>
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle"></i> Cancelar
            </a>
        </div>
    </div>
</div>

<script>
document.getElementById('btnEliminar').addEventListener('click', function() {
    const id = <?php echo $id; ?>;
    const formData = new FormData();
    formData.append('id', id);
    
    fetch('ajax/eliminar_ajax.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            mostrarAlerta(data.message, 'success');
            setTimeout(() => {
                window.location.href = 'index.php?msg=eliminado';
            }, 1500);
        } else {
            mostrarAlerta(data.message, 'danger');
        }
    })
    .catch(error => {
        mostrarAlerta('Error al eliminar el producto', 'danger');
    });
});

function mostrarAlerta(mensaje, tipo) {
    const container = document.getElementById('alertContainer');
    const alerta = `
        <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    container.innerHTML = alerta;
}
</script>

<?php
$conexion->close();
include 'includes/footer.php';
?>
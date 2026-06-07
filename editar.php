<?php
require_once 'config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: index.php?msg=error");
    exit;
}

$conexion = conectar();
$stmt = $conexion->prepare("SELECT * FROM productos WHERE clave = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$producto = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conexion->close();

if (!$producto) {
    header("Location: index.php?msg=error");
    exit;
}

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0"><i class="bi bi-pencil-square"></i> Editar Producto</h2>
    <a href="index.php" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>

<div id="alertContainer"></div>

<div class="alert alert-warning">
    <i class="bi bi-info-circle"></i>
    Editando: <strong><?php echo htmlspecialchars($producto['nombre']); ?></strong>
    &mdash; Clave: <strong>#<?php echo $producto['clave']; ?></strong>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">
        <i class="bi bi-clipboard-check"></i> Datos del Producto
    </div>
    <div class="card-body">
        <form id="formEditarProducto">
            <input type="hidden" id="edit_id" value="<?php echo $producto['clave']; ?>">
            <div class="row g-3">
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Clave</label>
                    <input type="text" class="form-control bg-light text-muted" value="#<?php echo $producto['clave']; ?>" disabled>
                </div>
                <div class="col-md-5">
                    <label for="edit_nombre" class="form-label fw-semibold">Nombre</label>
                    <input type="text" id="edit_nombre" class="form-control" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
                </div>
                <div class="col-md-5">
                    <label for="edit_precio" class="form-label fw-semibold">Precio ($)</label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" id="edit_precio" class="form-control" step="0.01" value="<?php echo $producto['precio']; ?>" required>
                    </div>
                </div>
                <div class="col-12">
                    <label for="edit_descripcion" class="form-label fw-semibold">Descripción</label>
                    <textarea id="edit_descripcion" class="form-control" rows="4" required><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-arrow-repeat"></i> Actualizar Producto
                </button>
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('formEditarProducto').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('edit_id').value;
    const nombre = document.getElementById('edit_nombre').value;
    const precio = document.getElementById('edit_precio').value;
    const descripcion = document.getElementById('edit_descripcion').value;
    
    const formData = new FormData();
    formData.append('id', id);
    formData.append('nombre', nombre);
    formData.append('precio', precio);
    formData.append('descripcion', descripcion);
    
    fetch('ajax/editar_ajax.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            mostrarAlerta(data.message, 'success');
            setTimeout(() => {
                window.location.href = 'index.php?msg=actualizado';
            }, 1500);
        } else {
            mostrarAlerta(data.message, 'danger');
        }
    })
    .catch(error => {
        mostrarAlerta('Error al actualizar el producto', 'danger');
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
    setTimeout(() => {
        const alert = container.querySelector('.alert');
        if (alert) alert.remove();
    }, 3000);
}
</script>

<?php include 'includes/footer.php'; ?>
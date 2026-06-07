// Variables globales
let productoAEditar = null;

// Cargar productos al iniciar
document.addEventListener('DOMContentLoaded', function() {
    cargarProductos();
    iniciarEventos();
});

function iniciarEventos() {
    // Formulario crear producto
    const formCrear = document.getElementById('formCrearProducto');
    if (formCrear) {
        formCrear.addEventListener('submit', function(e) {
            e.preventDefault();
            crearProducto();
        });
    }
    
    // Formulario editar producto
    const formEditar = document.getElementById('formEditarProducto');
    if (formEditar) {
        formEditar.addEventListener('submit', function(e) {
            e.preventDefault();
            actualizarProducto();
        });
    }
}

function cargarProductos() {
    fetch('ajax/listar.php')
        .then(response => response.json())
        .then(productos => {
            mostrarProductos(productos);
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarAlerta('Error al cargar los productos', 'danger');
        });
}

function mostrarProductos(productos) {
    const tbody = document.getElementById('tablaProductos');
    if (!tbody) return;
    
    if (productos.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-muted py-5">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    No hay productos registrados.
                    <a href="crear.php">Crea el primero</a>.
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = '';
    productos.forEach(p => {
        const descripcionCorta = p.descripcion.length > 60 ? 
            p.descripcion.substring(0, 60) + '...' : p.descripcion;
        
        const row = `
            <tr data-id="${p.clave}">
                <td><span class="badge bg-primary">#${p.clave}</span></td>
                <td><strong>${escapeHtml(p.nombre)}</strong></td>
                <td>$${parseFloat(p.precio).toFixed(2)}</td>
                <td class="text-muted small">${escapeHtml(descripcionCorta)}</td>
                <td class="text-center">
                    <button class="btn btn-warning btn-sm me-1 btn-editar" data-id="${p.clave}">
                        <i class="bi bi-pencil"></i> Editar
                    </button>
                    <button class="btn btn-danger btn-sm btn-eliminar" data-id="${p.clave}" data-nombre="${escapeHtml(p.nombre)}">
                        <i class="bi bi-trash"></i> Eliminar
                    </button>
                </td>
            </tr>
        `;
        tbody.insertAdjacentHTML('beforeend', row);
    });
    
    // Agregar eventos a los nuevos botones
    document.querySelectorAll('.btn-editar').forEach(btn => {
        btn.addEventListener('click', () => editarProducto(btn.dataset.id));
    });
    
    document.querySelectorAll('.btn-eliminar').forEach(btn => {
        btn.addEventListener('click', () => eliminarProducto(btn.dataset.id, btn.dataset.nombre));
    });
}

function crearProducto() {
    const nombre = document.getElementById('nombre')?.value || '';
    const precio = document.getElementById('precio')?.value || '';
    const descripcion = document.getElementById('descripcion')?.value || '';
    
    const formData = new FormData();
    formData.append('nombre', nombre);
    formData.append('precio', precio);
    formData.append('descripcion', descripcion);
    
    fetch('ajax/crear_ajax.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            mostrarAlerta(data.message, 'success');
            cerrarModal('modalCrearProducto');
            cargarProductos();
            limpiarFormulario('formCrearProducto');
        } else {
            mostrarAlerta(data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('Error al crear el producto', 'danger');
    });
}

function editarProducto(id) {
    fetch(`ajax/obtener_producto.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                productoAEditar = data.producto;
                abrirModalEdicion();
            } else {
                mostrarAlerta('Error al cargar el producto', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarAlerta('Error al cargar el producto', 'danger');
        });
}

function abrirModalEdicion() {
    // Crear modal dinámicamente si no existe
    let modal = document.getElementById('modalEditarProducto');
    if (!modal) {
        crearModalEdicion();
        modal = document.getElementById('modalEditarProducto');
    }
    
    // Llenar el formulario
    document.getElementById('edit_id').value = productoAEditar.clave;
    document.getElementById('edit_nombre').value = productoAEditar.nombre;
    document.getElementById('edit_precio').value = productoAEditar.precio;
    document.getElementById('edit_descripcion').value = productoAEditar.descripcion;
    
    const modalBootstrap = new bootstrap.Modal(modal);
    modalBootstrap.show();
}

function crearModalEdicion() {
    const modalHTML = `
        <div class="modal fade" id="modalEditarProducto" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Editar Producto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="formEditarProducto">
                            <input type="hidden" id="edit_id" name="id">
                            <div class="mb-3">
                                <label class="form-label">Nombre del Producto</label>
                                <input type="text" id="edit_nombre" name="nombre" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Precio ($)</label>
                                <input type="number" id="edit_precio" name="precio" class="form-control" step="0.01" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <textarea id="edit_descripcion" name="descripcion" class="form-control" rows="3" required></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-warning" onclick="actualizarProducto()">Actualizar</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

function actualizarProducto() {
    const id = document.getElementById('edit_id')?.value;
    const nombre = document.getElementById('edit_nombre')?.value;
    const precio = document.getElementById('edit_precio')?.value;
    const descripcion = document.getElementById('edit_descripcion')?.value;
    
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
            cerrarModal('modalEditarProducto');
            cargarProductos();
        } else {
            mostrarAlerta(data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('Error al actualizar el producto', 'danger');
    });
}

function eliminarProducto(id, nombre) {
    if (confirm(`¿Eliminar "${nombre}"? No se puede deshacer.`)) {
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
                cargarProductos();
            } else {
                mostrarAlerta(data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarAlerta('Error al eliminar el producto', 'danger');
        });
    }
}

// Funciones auxiliares
function mostrarAlerta(mensaje, tipo) {
    const contenedor = document.getElementById('alertContainer');
    if (!contenedor) return;
    
    const alerta = `
        <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    contenedor.insertAdjacentHTML('beforeend', alerta);
    
    setTimeout(() => {
        const alertaDiv = contenedor.querySelector('.alert');
        if (alertaDiv) alertaDiv.remove();
    }, 3000);
}

function cerrarModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        const modalBootstrap = bootstrap.Modal.getInstance(modal);
        if (modalBootstrap) modalBootstrap.hide();
    }
}

function limpiarFormulario(formId) {
    const form = document.getElementById(formId);
    if (form) form.reset();
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
} 
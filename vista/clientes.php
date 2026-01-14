<div class="container mt-4">
<?php
// El controlador ya fue instanciado en index.php
$stmt = $controlador->leerClientes();
$num = $stmt->rowCount();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="section-title">Gestión de Clientes</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearClienteModal">
        <i class="bi bi-person-plus"></i> Crear Nuevo Cliente
    </button>
</div>

<?php if ($num > 0): ?>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre Completo</th>
                <th>Documento de Identidad</th>
                <th>Teléfono</th>
                <th>Correo Electrónico</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <?php extract($row); ?>
                <tr>
                    <td><?php echo htmlspecialchars($id); ?></td>
                    <td><?php echo htmlspecialchars($nombre_completo); ?></td>
                    <td><?php echo htmlspecialchars($documento_identidad); ?></td>
                    <td><?php echo htmlspecialchars($telefono); ?></td>
                    <td><?php echo htmlspecialchars($correo_electronico); ?></td>
                    <td>
                        <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editarClienteModal" data-id="<?php echo $id; ?>">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#eliminarClienteModal" data-id="<?php echo $id; ?>">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <div class="alert alert-info">No se encontraron clientes.</div>
<?php endif; ?>

<!-- Modal para Crear Cliente -->
<div class="modal fade" id="crearClienteModal" tabindex="-1" aria-labelledby="crearClienteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="crearClienteModalLabel">Crear Nuevo Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="procesar.php?accion=crear_cliente" method="POST">
                    <div class="mb-3">
                        <label for="nombre_completo" class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" required>
                    </div>
                    <div class="mb-3">
                        <label for="documento_identidad" class="form-label">Documento de Identidad</label>
                        <input type="text" class="form-control" id="documento_identidad" name="documento_identidad" required>
                    </div>
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono">
                    </div>
                    <div class="mb-3">
                        <label for="correo_electronico" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="correo_electronico" name="correo_electronico" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar Cliente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Editar Cliente -->
<div class="modal fade" id="editarClienteModal" tabindex="-1" aria-labelledby="editarClienteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarClienteModalLabel">Editar Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formEditarCliente" action="procesar.php?accion=modificar_cliente" method="POST">
                    <input type="hidden" id="edit_cliente_id" name="id">
                    <div class="mb-3">
                        <label for="edit_cliente_nombre_completo" class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" id="edit_cliente_nombre_completo" name="nombre_completo" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_cliente_documento_identidad" class="form-label">Documento de Identidad</label>
                        <input type="text" class="form-control" id="edit_cliente_documento_identidad" name="documento_identidad" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_cliente_telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="edit_cliente_telefono" name="telefono">
                    </div>
                    <div class="mb-3">
                        <label for="edit_cliente_correo_electronico" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="edit_cliente_correo_electronico" name="correo_electronico" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Eliminar Cliente -->
<div class="modal fade" id="eliminarClienteModal" tabindex="-1" aria-labelledby="eliminarClienteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eliminarClienteModalLabel">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar este cliente?</p>
                <form id="formEliminarCliente" action="procesar.php?accion=borrar_cliente" method="POST">
                    <input type="hidden" id="delete_cliente_id" name="id">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var editarClienteModal = document.getElementById('editarClienteModal');
    editarClienteModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget; // Botón que activó el modal
        var id = button.getAttribute('data-id'); // Extraer el ID del atributo data-id

        // Realizar una petición AJAX para obtener los datos del cliente
        fetch('procesar.php?accion=obtener_cliente&id=' + id)
            .then(response => response.json())
            .then(data => {
                // Rellenar el formulario con los datos obtenidos
                document.getElementById('edit_cliente_id').value = data.id;
                document.getElementById('edit_cliente_nombre_completo').value = data.nombre_completo;
                document.getElementById('edit_cliente_documento_identidad').value = data.documento_identidad;
                document.getElementById('edit_cliente_telefono').value = data.telefono;
                document.getElementById('edit_cliente_correo_electronico').value = data.correo_electronico;
            })
            .catch(error => console.error('Error al obtener datos del cliente:', error));
    });

    var eliminarClienteModal = document.getElementById('eliminarClienteModal');
    eliminarClienteModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget; // Botón que activó el modal
        var id = button.getAttribute('data-id'); // Extraer el ID del atributo data-id
        document.getElementById('delete_cliente_id').value = id;
    });
});
</script>
</div>
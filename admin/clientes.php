<?php 
include_once 'header_admin.php';
// La conexión a la BD y el controlador se deben instanciar aquí
include_once '../controlador/ClientesControlador.php';
$controlador = new ClientesControlador();
$clientes = $controlador->leerClientes();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="section-title">Gestión de Clientes</h1>
    
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearClienteModal">
        <i class="bi bi-person-plus"></i> Crear Nuevo Cliente
    </button>
</div>

<?php if (!empty($clientes)): ?>
    <table class="table custom-data-table">
        <thead class="table-custom-header">
            <tr>
                <th>ID</th>
                <th>Nombre Completo</th>
                <th>Documento de Identidad</th>
                <th>Teléfono</th>
                <th>Correo Electrónico</th>
                <th>Tiene Reservas</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clientes as $row): ?>
                <?php extract($row); ?>
                <tr>
                    <td><?php echo htmlspecialchars($id); ?></td>
                    <td><?php echo htmlspecialchars($nombre_completo); ?></td>
                    <td><?php echo htmlspecialchars($documento_identidad); ?></td>
                    <td><?php echo htmlspecialchars($telefono); ?></td>
                    <td><?php echo htmlspecialchars($correo_electronico); ?></td>
                    <td>
                        <?php if ($tiene_reservas): ?>
                            <span class="badge bg-success">Sí</span>
                        <?php else: ?>
                            <span class="badge bg-danger">No</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal" data-bs-target="#editarClienteModal" data-id="<?php echo $id; ?>">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger me-1" data-bs-toggle="modal" data-bs-target="#eliminarClienteModal" data-id="<?php echo $id; ?>">
                            <i class="bi bi-trash"></i>
                        </button>
                        <br>
                        <a href="../generar_reporte_cliente_individual.php?id=<?php echo htmlspecialchars($id); ?>" class="btn btn-sm btn-outline-info mt-1" target="_blank">
                            <i class="bi bi-file-earmark-pdf"></i> Reporte
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <div class="alert alert-info">No se encontraron clientes.</div>
<?php endif; ?>

<!-- Modales (el código de los modales no cambia, solo el action de los forms) -->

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
                    <!-- ... campos del formulario ... -->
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
                    <!-- ... campos del formulario ... -->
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
        var button = event.relatedTarget;
        var id = button.getAttribute('data-id');

        fetch('procesar.php?accion=obtener_cliente&id=' + id)
            .then(response => response.json())
            .then(data => {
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
        var button = event.relatedTarget;
        var id = button.getAttribute('data-id');
        document.getElementById('delete_cliente_id').value = id;
    });
});
</script>

<?php
include_once 'footer_admin.php'; // Asumiendo que el footer es reutilizable
?>

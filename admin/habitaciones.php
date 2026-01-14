<?php 
include_once 'header_admin.php';
include_once '../controlador/HabitacionesControlador.php';
$controlador = new HabitacionesControlador();
$stmt = $controlador->leerHabitaciones();
$num = $stmt->rowCount();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="section-title">Gestión de Habitaciones</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearModal">
        <i class="bi bi-plus-lg"></i> Crear Nueva Habitación
    </button>
</div>

<?php if ($num > 0): ?>
    <table class="table custom-data-table">
        <thead class="table-custom-header">
            <tr>
                <th>Número</th>
                <th>Tipo</th>
                <th>Descripción</th>
                <th>Capacidad</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <?php extract($row); ?>
                <tr>
                    <td><?php echo htmlspecialchars($numero); ?></td>
                    <td><?php echo htmlspecialchars($tipo); ?></td>
                    <td><?php echo htmlspecialchars($descripcion); ?></td>
                    <td><?php echo htmlspecialchars($capacidad); ?></td>
                    <td>$<?php echo htmlspecialchars(number_format($precio, 2)); ?></td>
                    <td>
                        <?php if ($estado == 'Disponible'): ?>
                            <span class="badge bg-success">Disponible</span>
                        <?php elseif ($estado == 'Ocupada'): ?>
                            <span class="badge bg-danger">Ocupada</span>
                        <?php else: ?>
                            <span class="badge bg-warning"><?php echo htmlspecialchars($estado); ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editarModal" data-id="<?php echo $id; ?>">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#eliminarModal" data-id="<?php echo $id; ?>">
                            <i class="bi bi-trash"></i>
                        </button>
                        <?php if ($estado == 'Ocupada'): ?>
                            <form action="procesar.php?accion=cambiar_estado_habitacion" method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <input type="hidden" name="nuevo_estado" value="Disponible">
                                <button type="submit" class="btn btn-sm btn-success mt-1" onclick="return confirm('¿Estás seguro de que deseas cambiar el estado de esta habitación a Disponible?');">
                                    <i class="bi bi-check-circle"></i> Habitacion Disponible
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <div class="alert alert-info">No se encontraron habitaciones.</div>
<?php endif; ?>

<!-- Modal para Crear Habitación -->
<div class="modal fade" id="crearModal" tabindex="-1" aria-labelledby="crearModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="crearModalLabel">Crear Nueva Habitación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="procesar.php?accion=crear_habitacion" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="numero" class="form-label">Número de Habitación</label>
                        <input type="text" class="form-control" id="numero" name="numero" required>
                    </div>
                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo</label>
                        <select class="form-select" id="tipo" name="tipo" required>
                            <option value="Simple">Simple</option>
                            <option value="Doble">Doble</option>
                            <option value="Suite">Suite</option>
                            <option value="Familiar">Familiar</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="capacidad" class="form-label">Capacidad</label>
                        <input type="number" class="form-control" id="capacidad" name="capacidad" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio por Noche</label>
                        <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="estado" class="form-label">Estado</label>
                        <select class="form-select" id="estado" name="estado" required>
                            <option value="Disponible">Disponible</option>
                            <option value="Ocupada">Ocupada</option>
                            <option value="Mantenimiento">Mantenimiento</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto de la Habitación</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar Habitación</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Editar Habitación -->
<div class="modal fade" id="editarModal" tabindex="-1" aria-labelledby="editarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarModalLabel">Editar Habitación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formEditarHabitacion" action="procesar.php?accion=modificar_habitacion" method="POST" enctype="multipart/form-data">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="mb-3">
                        <label for="edit_numero" class="form-label">Número de Habitación</label>
                        <input type="text" class="form-control" id="edit_numero" name="numero" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_tipo" class="form-label">Tipo</label>
                        <select class="form-select" id="edit_tipo" name="tipo" required>
                            <option value="Simple">Simple</option>
                            <option value="Doble">Doble</option>
                            <option value="Suite">Suite</option>
                            <option value="Familiar">Familiar</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="edit_descripcion" name="descripcion" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="edit_capacidad" class="form-label">Capacidad</label>
                        <input type="number" class="form-control" id="edit_capacidad" name="capacidad" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_precio" class="form-label">Precio por Noche</label>
                        <input type="number" class="form-control" id="edit_precio" name="precio" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_estado" class="form-label">Estado</label>
                        <select class="form-select" id="edit_estado" name="estado" required>
                            <option value="Disponible">Disponible</option>
                            <option value="Ocupada">Ocupada</option>
                            <option value="Mantenimiento">Mantenimiento</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_foto" class="form-label">Cambiar Foto (opcional)</label>
                        <input type="file" class="form-control" id="edit_foto" name="foto" accept="image/*">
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

<!-- Modal para Eliminar Habitación -->
<div class="modal fade" id="eliminarModal" tabindex="-1" aria-labelledby="eliminarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eliminarModalLabel">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar esta habitación?</p>
                <form id="formEliminarHabitacion" action="procesar.php?accion=borrar_habitacion" method="POST">
                    <input type="hidden" id="delete_id" name="id">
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
    var editarModal = document.getElementById('editarModal');
    editarModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var id = button.getAttribute('data-id');

        fetch('procesar.php?accion=obtener_habitacion&id=' + id)
            .then(response => response.json())
            .then(data => {
                document.getElementById('edit_id').value = data.id;
                document.getElementById('edit_numero').value = data.numero;
                document.getElementById('edit_tipo').value = data.tipo;
                document.getElementById('edit_descripcion').value = data.descripcion;
                document.getElementById('edit_capacidad').value = data.capacidad;
                document.getElementById('edit_precio').value = data.precio;
                document.getElementById('edit_estado').value = data.estado;
            })
            .catch(error => console.error('Error al obtener datos de la habitación:', error));
    });

    var eliminarModal = document.getElementById('eliminarModal');
    eliminarModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var id = button.getAttribute('data-id');
        document.getElementById('delete_id').value = id;
    });
});
</script>

<?php
include_once 'footer_admin.php';
?>

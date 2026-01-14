<div class="container mt-4">
<?php
// El controlador ya fue instanciado en index.php
$stmt = $controlador->leerReservas();
$num = $stmt->rowCount();

// También necesitamos los controladores de Clientes y Habitaciones para los selectores en los formularios
$clientesControlador = new ClientesControlador();
$habitacionesControlador = new HabitacionesControlador();

$clientes = $clientesControlador->leerClientes()->fetchAll(PDO::FETCH_ASSOC);
$habitaciones = $habitacionesControlador->leerHabitaciones()->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="section-title">Gestión de Reservas</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#crearReservaModal">
        <i class="bi bi-calendar-plus"></i> Crear Nueva Reserva
    </button>
</div>

<?php if ($num > 0): ?>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Habitación</th>
                <th>Fecha Ingreso</th>
                <th>Fecha Salida</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <?php extract($row); ?>
                <tr>
                    <td><?php echo htmlspecialchars($id); ?></td>
                    <td><?php echo htmlspecialchars($cliente_nombre); ?></td>
                    <td><?php echo htmlspecialchars($habitacion_numero); ?></td>
                    <td><?php echo htmlspecialchars($fecha_ingreso); ?></td>
                    <td><?php echo htmlspecialchars($fecha_salida); ?></td>
                    <td>
                        <?php if ($estado == 'Pendiente'): ?>
                            <span class="badge bg-warning">Pendiente</span>
                        <?php elseif ($estado == 'Confirmada'): ?>
                            <span class="badge bg-success">Confirmada</span>
                        <?php elseif ($estado == 'Cancelada'): ?>
                            <span class="badge bg-danger">Cancelada</span>
                        <?php else: ?>
                            <span class="badge bg-info"><?php echo htmlspecialchars($estado); ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editarReservaModal" data-id="<?php echo $id; ?>">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#eliminarReservaModal" data-id="<?php echo $id; ?>">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <div class="alert alert-info">No se encontraron reservas.</div>
<?php endif; ?>

<!-- Modal para Crear Reserva -->
<div class="modal fade" id="crearReservaModal" tabindex="-1" aria-labelledby="crearReservaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="crearReservaModalLabel">Crear Nueva Reserva</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="procesar.php?accion=crear_reserva" method="POST">
                    <div class="mb-3">
                        <label for="cliente_id" class="form-label">Cliente</label>
                        <select class="form-select" id="cliente_id" name="cliente_id" required>
                            <option value="">Seleccione un cliente</option>
                            <?php foreach ($clientes as $cliente): ?>
                                <option value="<?php echo $cliente['id']; ?>"><?php echo htmlspecialchars($cliente['nombre_completo']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="habitacion_id" class="form-label">Habitación</label>
                        <select class="form-select" id="habitacion_id" name="habitacion_id" required>
                            <option value="">Seleccione una habitación</option>
                            <?php foreach ($habitaciones as $habitacion): ?>
                                <option value="<?php echo $habitacion['id']; ?>"><?php echo htmlspecialchars($habitacion['numero'] . ' (' . $habitacion['tipo'] . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="fecha_ingreso" class="form-label">Fecha de Ingreso</label>
                        <input type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso" required>
                    </div>
                    <div class="mb-3">
                        <label for="fecha_salida" class="form-label">Fecha de Salida</label>
                        <input type="date" class="form-control" id="fecha_salida" name="fecha_salida" required>
                    </div>
                    <div class="mb-3">
                        <label for="estado" class="form-label">Estado</label>
                        <select class="form-select" id="estado" name="estado" required>
                            <option value="Pendiente">Pendiente</option>
                            <option value="Confirmada">Confirmada</option>
                            <option value="Cancelada">Cancelada</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar Reserva</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Editar Reserva -->
<div class="modal fade" id="editarReservaModal" tabindex="-1" aria-labelledby="editarReservaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarReservaModalLabel">Editar Reserva</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formEditarReserva" action="procesar.php?accion=modificar_reserva" method="POST">
                    <input type="hidden" id="edit_reserva_id" name="id">
                    <div class="mb-3">
                        <label for="edit_reserva_cliente_id" class="form-label">Cliente</label>
                        <select class="form-select" id="edit_reserva_cliente_id" name="cliente_id" required>
                            <option value="">Seleccione un cliente</option>
                            <?php foreach ($clientes as $cliente): ?>
                                <option value="<?php echo $cliente['id']; ?>"><?php echo htmlspecialchars($cliente['nombre_completo']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_reserva_habitacion_id" class="form-label">Habitación</label>
                        <select class="form-select" id="edit_reserva_habitacion_id" name="habitacion_id" required>
                            <option value="">Seleccione una habitación</option>
                            <?php foreach ($habitaciones as $habitacion): ?>
                                <option value="<?php echo $habitacion['id']; ?>"><?php echo htmlspecialchars($habitacion['numero'] . ' (' . $habitacion['tipo'] . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_reserva_fecha_ingreso" class="form-label">Fecha de Ingreso</label>
                        <input type="date" class="form-control" id="edit_reserva_fecha_ingreso" name="fecha_ingreso" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_reserva_fecha_salida" class="form-label">Fecha de Salida</label>
                        <input type="date" class="form-control" id="edit_reserva_fecha_salida" name="fecha_salida" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_reserva_estado" class="form-label">Estado</label>
                        <select class="form-select" id="edit_reserva_estado" name="estado" required>
                            <option value="Pendiente">Pendiente</option>
                            <option value="Confirmada">Confirmada</option>
                            <option value="Cancelada">Cancelada</option>
                        </select>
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

<!-- Modal para Eliminar Reserva -->
<div class="modal fade" id="eliminarReservaModal" tabindex="-1" aria-labelledby="eliminarReservaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eliminarReservaModalLabel">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar esta reserva?</p>
                <form id="formEliminarReserva" action="procesar.php?accion=borrar_reserva" method="POST">
                    <input type="hidden" id="delete_reserva_id" name="id">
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
    var editarReservaModal = document.getElementById('editarReservaModal');
    editarReservaModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget; // Botón que activó el modal
        var id = button.getAttribute('data-id'); // Extraer el ID del atributo data-id

        // Realizar una petición AJAX para obtener los datos de la reserva
        fetch('procesar.php?accion=obtener_reserva&id=' + id)
            .then(response => response.json())
            .then(data => {
                // Rellenar el formulario con los datos obtenidos
                document.getElementById('edit_reserva_id').value = data.id;
                document.getElementById('edit_reserva_cliente_id').value = data.cliente_id;
                document.getElementById('edit_reserva_habitacion_id').value = data.habitacion_id;
                document.getElementById('edit_reserva_fecha_ingreso').value = data.fecha_ingreso;
                document.getElementById('edit_reserva_fecha_salida').value = data.fecha_salida;
                document.getElementById('edit_reserva_estado').value = data.estado;
            })
            .catch(error => console.error('Error al obtener datos de la reserva:', error));
    });

    var eliminarReservaModal = document.getElementById('eliminarReservaModal');
    eliminarReservaModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget; // Botón que activó el modal
        var id = button.getAttribute('data-id'); // Extraer el ID del atributo data-id
        document.getElementById('delete_reserva_id').value = id;
    });
});
</script>
</div>
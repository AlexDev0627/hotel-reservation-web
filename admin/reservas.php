<?php 
include_once 'header_admin.php';
include_once '../controlador/ReservasControlador.php';
include_once '../controlador/ClientesControlador.php';
include_once '../controlador/HabitacionesControlador.php';

$controlador = new ReservasControlador();
// Solo leer reservas pendientes
$stmt = $controlador->leerReservas('Pendiente');
$num = $stmt->rowCount();

$clientesControlador = new ClientesControlador();
$habitacionesControlador = new HabitacionesControlador();

$clientes = $clientesControlador->leerClientes();
$habitaciones = $habitacionesControlador->leerHabitaciones();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="section-title">Gestión de Reservas Pendientes</h1>
</div>

<?php if ($num > 0): ?>
    <table class="table custom-data-table">
        <thead class="table-custom-header">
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
                        <?php if ($estado == 'Pendiente'): ?>
                            <form action="procesar.php?accion=confirmar_reserva" method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('¿Estás seguro de que deseas confirmar esta reserva?');">
                                    <i class="bi bi-check-circle"></i> Confirmar
                                </button>
                            </form>
                           
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <div class="alert alert-info">No se encontraron reservas pendientes.</div>
<?php endif; ?>

<!-- Modal para Eliminar Reserva (se mantiene por si se necesita en el futuro, aunque no se usa en esta vista simplificada) -->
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
    var eliminarReservaModal = document.getElementById('eliminarReservaModal');
    if (eliminarReservaModal) { // Asegurarse de que el modal existe antes de añadir el listener
        eliminarReservaModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            document.getElementById('delete_reserva_id').value = id;
        });
    }
});
</script>

<?php
include_once 'footer_admin.php';
?>

<div class="container mt-4">
    <h1 class="section-title text-center mb-4">Nuestras Habitaciones</h1>

    <?php
    // El controlador ya fue instanciado en index.php
    // Solo leer habitaciones disponibles para la vista pública
    $stmt = $controlador->leerHabitacionesDisponibles();
    $num = $stmt->rowCount();
    ?>

    <?php if ($num > 0): ?>
        <div class="row g-4">
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <?php extract($row); ?>
                <div class="col-12">
                    <div class="card mb-3 shadow-sm">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <?php 
                                    // Placeholder de imagen si no hay foto
                                    $imagen_habitacion = !empty($foto) ? $foto : 'img/default_room.jpg'; 
                                ?>
                                <img src="<?php echo htmlspecialchars($imagen_habitacion); ?>" class="img-fluid rounded-start h-100 w-100 object-fit-cover" alt="Habitación <?php echo htmlspecialchars($numero); ?>">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body d-flex flex-column h-100">
                                    <h5 class="card-title">Habitación #<?php echo htmlspecialchars($numero); ?> - <?php echo htmlspecialchars($tipo); ?></h5>
                                    <p class="card-text flex-grow-1"><?php echo htmlspecialchars($descripcion); ?></p>
                                    <ul class="list-group list-group-flush mb-3">
                                        <li class="list-group-item"><i class="bi bi-people me-2"></i>Capacidad: <?php echo htmlspecialchars($capacidad); ?> personas</li>
                                        <li class="list-group-item"><i class="bi bi-currency-dollar me-2"></i>Precio por Noche: $<?php echo htmlspecialchars(number_format($precio, 2)); ?></li>
                                        <li class="list-group-item">
                                            Estado: 
                                            <?php if ($estado == 'Disponible'): ?>
                                                <span class="badge bg-success">Disponible</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning"><?php echo htmlspecialchars($estado); ?></span>
                                            <?php endif; ?>
                                        </li>
                                    </ul>
                                    <div class="mt-auto">
                                        <?php if ($estado == 'Disponible'): ?>
                                            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'cliente'): ?>
                                                <!-- Botón que abre el modal de reserva -->
                                                <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#reservaModal" data-habitacion-id="<?php echo $id; ?>" data-habitacion-numero="<?php echo htmlspecialchars($numero); ?>">
                                                    <i class="bi bi-calendar-plus me-2"></i>Reservar Ahora
                                                </button>
                                            <?php else: ?>
                                                <a href="login_usuario.php" class="btn btn-outline-primary w-100"><i class="bi bi-box-arrow-in-right me-2"></i>Inicia Sesión para Reservar</a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <button class="btn btn-secondary w-100" disabled><i class="bi bi-x-circle me-2"></i>No Disponible</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center" role="alert">
            Actualmente no hay habitaciones disponibles.
        </div>
    <?php endif; ?>

    <!-- Modal de Reserva -->
    <div class="modal fade" id="reservaModal" tabindex="-1" aria-labelledby="reservaModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reservaModalLabel">Reservar Habitación <span id="modalHabitacionNumero"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="procesar_reserva_cliente.php" method="POST">
                        <input type="hidden" name="habitacion_id" id="modalHabitacionId">
                        <div class="mb-3">
                            <label for="fecha_ingreso" class="form-label">Fecha de Ingreso:</label>
                            <input type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso" required>
                        </div>
                        <div class="mb-3">
                            <label for="fecha_salida" class="form-label">Fecha de Salida:</label>
                            <input type="date" class="form-control" id="fecha_salida" name="fecha_salida" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Confirmar Reserva</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var reservaModal = document.getElementById('reservaModal');
            reservaModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget; // Botón que activó el modal
                var habitacionId = button.getAttribute('data-habitacion-id');
                var habitacionNumero = button.getAttribute('data-habitacion-numero');

                var modalHabitacionId = reservaModal.querySelector('#modalHabitacionId');
                var modalHabitacionNumero = reservaModal.querySelector('#modalHabitacionNumero');

                modalHabitacionId.value = habitacionId;
                modalHabitacionNumero.textContent = '#' + habitacionNumero;
            });
        });
    </script>
</div>
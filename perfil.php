<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Si el usuario no está logueado como cliente, redirigir al login
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'cliente') {
    header("Location: login_usuario.php");
    exit();
}

$body_class = 'pt-5'; // Añadir esta línea
include 'vista/header.php';
require_once 'controlador/ReservasControlador.php';

$reservasControlador = new ReservasControlador();
$stmt_reservas = $reservasControlador->leerReservasPorCliente($_SESSION['cliente_id']);

?>

<div class="container mt-5">
    <?php if(isset($_GET['reserva']) && $_GET['reserva'] == 'exitosa'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ¡Reserva realizada con éxito! Pendiente de confirmación.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif(isset($_GET['reserva']) && $_GET['reserva'] == 'fallida'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            Error al realizar la reserva. Por favor, inténtalo de nuevo.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4>Mi Perfil</h4>
                </div>
                <div class="card-body">
                    <p><strong>Nombre:</strong> <?php echo htmlspecialchars($_SESSION['nombre_completo']); ?></p>
                    <p><strong>Usuario:</strong> <?php echo htmlspecialchars($_SESSION['usuario']); ?></p>
                    <!-- Aquí podrías añadir más detalles del cliente si los guardas en sesión -->
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <h3>Mis Reservas</h3>
            <?php if ($stmt_reservas->rowCount() > 0): ?>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Habitación</th>
                            <th>Fecha Ingreso</th>
                            <th>Fecha Salida</th>
                            <th>Precio</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $stmt_reservas->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['habitacion_numero']); ?></td>
                                <td><?php echo htmlspecialchars($row['fecha_ingreso']); ?></td>
                                <td><?php echo htmlspecialchars($row['fecha_salida']); ?></td>
                                <td><?php echo htmlspecialchars(number_format($row['habitacion_precio'], 2)); ?> $</td>
                                <td><span class="badge bg-info"><?php echo htmlspecialchars($row['estado']); ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Aún no tienes ninguna reserva.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'vista/footer.php'; ?>

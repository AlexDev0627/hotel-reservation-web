<?php 
include_once 'header_admin.php';
include_once '../controlador/HabitacionesControlador.php';
include_once '../controlador/ClientesControlador.php';
include_once '../controlador/ReservasControlador.php';

$habitacionesControlador = new HabitacionesControlador();
$totalHabitaciones = $habitacionesControlador->getTotalHabitaciones();

$clientesControlador = new ClientesControlador();
$totalClientes = $clientesControlador->getTotalClientes();

$reservasControlador = new ReservasControlador();
$totalReservas = $reservasControlador->getTotalReservas();
?>

<h1 class="mb-4">Dashboard</h1>
<p>Bienvenido al panel de administración, <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>.</p>
<p>Desde aquí puedes gestionar las habitaciones, clientes y reservas de la posada utilizando el menú de la izquierda.</p>

<!-- Aquí podrías añadir tarjetas con estadísticas rápidas -->
<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">Habitaciones</div>
            <div class="card-body">
                <h5 class="card-title">Total: <?php echo $totalHabitaciones; ?></h5>
                <p class="card-text">Gestiona los tipos y estados de las habitaciones.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Clientes</div>
            <div class="card-body">
                <h5 class="card-title">Total: <?php echo $totalClientes; ?></h5>
                <p class="card-text">Administra la información de los clientes.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info mb-3">
            <div class="card-header">Reservas</div>
            <div class="card-body">
                <h5 class="card-title">Total: <?php echo $totalReservas; ?></h5>
                <p class="card-text">Consulta y gestiona todas las reservas.</p>
            </div>
        </div>
    </div>
</div>

<?php include_once 'footer_admin.php'; ?>

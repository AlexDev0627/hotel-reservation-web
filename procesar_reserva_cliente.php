<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario sea un cliente logueado
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'cliente') {
    header("Location: login_usuario.php?error=no_autenticado");
    exit();
}

require_once 'controlador/ReservasControlador.php';
require_once 'controlador/HabitacionesControlador.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Asegurarse de que el cliente_id esté en la sesión y sea válido
    if (!isset($_SESSION['cliente_id']) || empty($_SESSION['cliente_id'])) {
        header("Location: login_usuario.php?error=sesion_expirada");
        exit();
    }
    $cliente_id = $_SESSION['cliente_id'];
    $habitacion_id = $_POST['habitacion_id'];
    $fecha_ingreso = $_POST['fecha_ingreso'];
    $fecha_salida = $_POST['fecha_salida'];

    // Validaciones básicas (puedes añadir más)
    if (empty($habitacion_id) || empty($fecha_ingreso) || empty($fecha_salida)) {
        header("Location: perfil.php?error=datos_incompletos");
        exit();
    }

    // Crear un array de datos para el controlador de reservas
    $datos_reserva = [
        'cliente_id' => $cliente_id,
        'habitacion_id' => $habitacion_id,
        'fecha_ingreso' => $fecha_ingreso,
        'fecha_salida' => $fecha_salida,
        'estado' => 'Pendiente' // Estado inicial de la reserva
    ];

    $reservasControlador = new ReservasControlador();
    if ($reservasControlador->crearReserva($datos_reserva)) {
        // Si la reserva se creó con éxito, actualizar el estado de la habitación
        $habitacionesControlador = new HabitacionesControlador();
        $habitacionesControlador->actualizarEstadoHabitacion($habitacion_id, 'Ocupada');

        header("Location: perfil.php?reserva=exitosa");
        exit();
    } else {
        header("Location: perfil.php?reserva=fallida");
        exit();
    }
}

// Si se accede directamente sin POST, redirigir
header("Location: index.php");
exit();
?>
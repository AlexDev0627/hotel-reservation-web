<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'controlador/db.php';

$body_class = '';
if (isset($_GET['vista'])) {
    $current_vista = $_GET['vista'];
    if ($current_vista == 'habitaciones') {
        $body_class = 'view-specific-page';
    }
}

// Incluir el header
require_once 'vista/header.php';

// Lógica para cargar la vista solicitada
if (isset($_GET['vista'])) {
    $vista = $_GET['vista'];
    
    // Solo permitir vistas públicas
    if ($vista == 'habitaciones') {
        require_once 'controlador/HabitacionesControlador.php';
        $controlador = new HabitacionesControlador();
        require_once 'vista/habitaciones.php';
    } else {
        // Si la vista no es habitaciones, mostrar inicio por seguridad
        require_once 'vista/inicio.php';
    }
} else {
    // Cargar la vista por defecto (inicio)
    require_once 'vista/inicio.php';
}

// Incluir el footer
require_once 'vista/footer.php';
?>

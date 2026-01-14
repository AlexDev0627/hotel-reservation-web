<?php if (session_status() == PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Villa Escondida</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body class="<?php echo isset($body_class) ? $body_class : ''; ?>">
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Villa Escondida</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
                    <!-- NAV ADMIN -->
                    <li class="nav-item"><a class="nav-link" href="admin/habitaciones.php">Habitaciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin/clientes.php">Clientes</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin/reservas.php">Reservas</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-danger text-white" href="admin/logout.php">Cerrar Sesión</a></li>
                <?php elseif (isset($_SESSION['rol']) && $_SESSION['rol'] == 'cliente'): ?>
                    <!-- NAV CLIENTE -->
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?vista=habitaciones">Habitaciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="perfil.php">Mi Perfil</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-warning" href="logout.php">Cerrar Sesión</a></li>
                <?php else: ?>
                    <!-- NAV VISITANTE -->
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?vista=habitaciones">Habitaciones</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-primary text-white" href="login_usuario.php">Iniciar Sesión</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-secondary text-white ms-2" href="registro.php">Registrarse</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div id="page-content">


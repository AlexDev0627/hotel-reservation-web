<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar si el usuario es admin, si no, lo saca
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Villa Escondida</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --dark-bg: #212529;
            --light-bg: #f8f9fa;
            --sidebar-width: 250px;
        }

        body {
            display: flex;
            min-height: 100vh;
            background-color: var(--light-bg);
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            overflow-x: hidden; /* Prevenir scroll horizontal */
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--dark-bg);
            color: #ffffff;
            position: fixed;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 1030;
            padding-top: 20px;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
        }
        .sidebar .sidebar-header {
            padding: 20px 15px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }
        .sidebar .sidebar-header h4 {
            color: #ffffff;
            font-weight: 600;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1rem;
            padding: 12px 20px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }
        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 4px solid var(--primary-color);
            padding-left: 16px;
        }
        .sidebar .nav-link .bi {
            margin-right: 15px;
            font-size: 1.2rem;
        }
        .sidebar hr {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin: 20px 0;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            padding: 20px;
            transition: margin-left 0.3s ease-in-out;
            width: calc(100% - var(--sidebar-width));
        }

        /* Navbar superior */
        .navbar-admin {
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            padding: 10px 20px;
        }
        .navbar-admin .navbar-brand {
            font-weight: 600;
            color: var(--dark-bg);
        }
        .navbar-admin .nav-link {
            color: var(--secondary-color);
        }
        .navbar-admin .nav-link:hover {
            color: var(--primary-color);
        }
        
        .sidebar-toggler {
            display: none; /* Oculto por defecto en escritorio */
            font-size: 1.5rem;
            background: none;
            border: none;
            color: var(--dark-bg);
        }

        /* Estilos responsivos */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            .sidebar-toggler {
                display: block; /* Visible en móvil */
            }
        }
    </style>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h4><i class="bi bi-house-door-fill me-2"></i>Villa Escondida Admin</h4>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="index.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'habitaciones.php') ? 'active' : ''; ?>" href="habitaciones.php">
                <i class="bi bi-building"></i> Habitaciones
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'clientes.php') ? 'active' : ''; ?>" href="clientes.php">
                <i class="bi bi-people"></i> Clientes
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'reservas.php') ? 'active' : ''; ?>" href="reservas.php">
                <i class="bi bi-calendar-check"></i> Reservas
            </a>
        </li>
        <hr>
        <li class="nav-item">
            <a class="nav-link" href="logout.php">
                <i class="bi bi-box-arrow-left"></i> Cerrar Sesión
            </a>
        </li>
    </ul>
</div>

<div class="main-content">
    <nav class="navbar navbar-expand-lg navbar-admin mb-4">
        <div class="container-fluid">
            <!-- Botón de hamburguesa -->
            <button class="sidebar-toggler" type="button" id="sidebarToggler">
                <i class="bi bi-list"></i>
            </button>

            <span class="navbar-brand ms-3">Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
            
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right me-1"></i> Salir</a>
                </li>
            </ul>
        </div>
    </nav>
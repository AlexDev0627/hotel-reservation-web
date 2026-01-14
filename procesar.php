<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// Incluir los controladores necesarios
require_once 'controlador/HabitacionesControlador.php';
require_once 'controlador/ClientesControlador.php';
require_once 'controlador/ReservasControlador.php';

// Verificar que se haya enviado una acción
if (isset($_GET['accion'])) {
    $accion = $_GET['accion'];

    switch ($accion) {
        case 'crear_habitacion':
            // Verificar que los datos del formulario se hayan enviado
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $controlador = new HabitacionesControlador();
                // Preparar los datos para el controlador
                $datos = [
                    'numero' => $_POST['numero'],
                    'tipo' => $_POST['tipo'],
                    'descripcion' => $_POST['descripcion'],
                    'capacidad' => $_POST['capacidad'],
                    'precio' => $_POST['precio'],
                    'estado' => $_POST['estado'],
                    'foto' => '' // Campo de foto vacío por ahora
                ];

                // Llamar al método del controlador
                if ($controlador->crearHabitacion($datos)) {
                    // Redirigir con éxito
                    header("Location: index.php?vista=habitaciones&exito=1");
                } else {
                    // Redirigir con error
                    header("Location: index.php?vista=habitaciones&error=1");
                }
            }
            break;

        case 'obtener_habitacion':
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                $controlador = new HabitacionesControlador();
                // Para leer uno, necesitamos establecer el ID en el objeto del modelo
                $controlador->habitacion->id = $id;
                $controlador->habitacion->leerUno();

                // Devolver los datos como JSON
                echo json_encode([
                    'id' => $controlador->habitacion->id,
                    'numero' => $controlador->habitacion->numero,
                    'tipo' => $controlador->habitacion->tipo,
                    'descripcion' => $controlador->habitacion->descripcion,
                    'capacidad' => $controlador->habitacion->capacidad,
                    'precio' => $controlador->habitacion->precio,
                    'estado' => $controlador->habitacion->estado,
                    'foto' => $controlador->habitacion->foto
                ]);
            }
            break;

        case 'modificar_habitacion':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $controlador = new HabitacionesControlador();
                $datos = [
                    'id' => $_POST['id'],
                    'numero' => $_POST['numero'],
                    'tipo' => $_POST['tipo'],
                    'descripcion' => $_POST['descripcion'],
                    'capacidad' => $_POST['capacidad'],
                    'precio' => $_POST['precio'],
                    'estado' => $_POST['estado'],
                    'foto' => '' // Campo de foto vacío por ahora
                ];

                if ($controlador->modificarHabitacion($datos)) {
                    header("Location: index.php?vista=habitaciones&exito=2");
                } else {
                    header("Location: index.php?vista=habitaciones&error=2");
                }
            }
            break;

        case 'borrar_habitacion':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id = $_POST['id'];
                $controlador = new HabitacionesControlador();
                if ($controlador->borrarHabitacion($id)) {
                    header("Location: index.php?vista=habitaciones&exito=3");
                } else {
                    header("Location: index.php?vista=habitaciones&error=3");
                }
            }
            break;

        case 'borrar_habitacion':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id = $_POST['id'];
                $controlador = new HabitacionesControlador();
                if ($controlador->borrarHabitacion($id)) {
                    header("Location: index.php?vista=habitaciones&exito=3");
                } else {
                    header("Location: index.php?vista=habitaciones&error=3");
                }
            }
            break;

        case 'crear_cliente':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $controlador = new ClientesControlador();
                $datos = [
                    'nombre_completo' => $_POST['nombre_completo'],
                    'documento_identidad' => $_POST['documento_identidad'],
                    'telefono' => $_POST['telefono'],
                    'correo_electronico' => $_POST['correo_electronico']
                ];
                if ($controlador->crearCliente($datos)) {
                    header("Location: index.php?vista=clientes&exito=1");
                } else {
                    header("Location: index.php?vista=clientes&error=1");
                }
            }
            break;

        case 'obtener_cliente':
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                $controlador = new ClientesControlador();
                $controlador->cliente->id = $id;
                $controlador->cliente->leerUno();
                echo json_encode([
                    'id' => $controlador->cliente->id,
                    'nombre_completo' => $controlador->cliente->nombre_completo,
                    'documento_identidad' => $controlador->cliente->documento_identidad,
                    'telefono' => $controlador->cliente->telefono,
                    'correo_electronico' => $controlador->cliente->correo_electronico
                ]);
                exit;
            }
            break;

        case 'modificar_cliente':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $controlador = new ClientesControlador();
                $datos = [
                    'id' => $_POST['id'],
                    'nombre_completo' => $_POST['nombre_completo'],
                    'documento_identidad' => $_POST['documento_identidad'],
                    'telefono' => $_POST['telefono'],
                    'correo_electronico' => $_POST['correo_electronico']
                ];
                if ($controlador->modificarCliente($datos)) {
                    header("Location: index.php?vista=clientes&exito=2");
                } else {
                    header("Location: index.php?vista=clientes&error=2");
                }
            }
            break;

        case 'borrar_cliente':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id = $_POST['id'];
                $controlador = new ClientesControlador();
                if ($controlador->borrarCliente($id)) {
                    header("Location: index.php?vista=clientes&exito=3");
                } else {
                    header("Location: index.php?vista=clientes&error=3");
                }
            }
            break;

        case 'borrar_cliente':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id = $_POST['id'];
                $controlador = new ClientesControlador();
                if ($controlador->borrarCliente($id)) {
                    header("Location: index.php?vista=clientes&exito=3");
                } else {
                    header("Location: index.php?vista=clientes&error=3");
                }
            }
            break;

        case 'crear_reserva':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $controlador = new ReservasControlador();
                $datos = [
                    'cliente_id' => $_POST['cliente_id'],
                    'habitacion_id' => $_POST['habitacion_id'],
                    'fecha_ingreso' => $_POST['fecha_ingreso'],
                    'fecha_salida' => $_POST['fecha_salida'],
                    'estado' => $_POST['estado']
                ];
                if ($controlador->crearReserva($datos)) {
                    header("Location: index.php?vista=reservas&exito=1");
                } else {
                    header("Location: index.php?vista=reservas&error=1");
                }
            }
            break;

        case 'obtener_reserva':
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                $controlador = new ReservasControlador();
                $controlador->reserva->id = $id;
                $controlador->reserva->leerUno();
                echo json_encode([
                    'id' => $controlador->reserva->id,
                    'cliente_id' => $controlador->reserva->cliente_id,
                    'habitacion_id' => $controlador->reserva->habitacion_id,
                    'fecha_ingreso' => $controlador->reserva->fecha_ingreso,
                    'fecha_salida' => $controlador->reserva->fecha_salida,
                    'estado' => $controlador->reserva->estado
                ]);
            }
            break;

        case 'modificar_reserva':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $controlador = new ReservasControlador();
                $datos = [
                    'id' => $_POST['id'],
                    'cliente_id' => $_POST['cliente_id'],
                    'habitacion_id' => $_POST['habitacion_id'],
                    'fecha_ingreso' => $_POST['fecha_ingreso'],
                    'fecha_salida' => $_POST['fecha_salida'],
                    'estado' => $_POST['estado']
                ];
                if ($controlador->modificarReserva($datos)) {
                    header("Location: index.php?vista=reservas&exito=2");
                } else {
                    header("Location: index.php?vista=reservas&error=2");
                }
            }
            break;

        case 'borrar_reserva':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id = $_POST['id'];
                $controlador = new ReservasControlador();
                if ($controlador->borrarReserva($id)) {
                    header("Location: index.php?vista=reservas&exito=3");
                } else {
                    header("Location: index.php?vista=reservas&error=3");
                }
            }
            break;

        default:
            header("Location: index.php");
            break;
    }
} else {
    header("Location: index.php");
}
?>
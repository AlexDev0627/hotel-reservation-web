<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../controlador/HabitacionesControlador.php';
require_once '../controlador/ClientesControlador.php';
require_once '../controlador/ReservasControlador.php';

if (isset($_GET['accion'])) {
    $accion = $_GET['accion'];
    $habitacionesControlador = new HabitacionesControlador();
    $clientesControlador = new ClientesControlador();
    $reservasControlador = new ReservasControlador();

    switch ($accion) {
        case 'crear_habitacion':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $controlador = $habitacionesControlador;
                $foto_path = '';

                // Lógica para subir la foto
                if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
                    $target_dir = "../img/habitaciones/";
                    $file_extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
                    $new_file_name = uniqid() . '.' . $file_extension;
                    $target_file = $target_dir . $new_file_name;

                    if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                        $foto_path = 'img/habitaciones/' . $new_file_name; // Ruta relativa para guardar en DB
                    } else {
                        // Error al mover el archivo
                        header("Location: habitaciones.php?error=upload_fail");
                        exit();
                    }
                }

                $datos = [
                    'numero' => $_POST['numero'],
                    'tipo' => $_POST['tipo'],
                    'descripcion' => $_POST['descripcion'],
                    'capacidad' => $_POST['capacidad'],
                    'precio' => $_POST['precio'],
                    'estado' => $_POST['estado'],
                    'foto' => $foto_path
                ];

                if ($controlador->crearHabitacion($datos)) {
                    header("Location: habitaciones.php?exito=1");
                } else {
                    header("Location: habitaciones.php?error=1");
                }
            }
            break;

        case 'obtener_habitacion':
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                $controlador = $habitacionesControlador;
                $controlador->habitacion->id = $id;
                $controlador->habitacion->leerUno();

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
                $controlador = $habitacionesControlador;
                $foto_path = '';

                // Obtener la foto actual de la habitación si no se sube una nueva
                if (isset($_POST['id'])) {
                    $controlador->habitacion->id = $_POST['id'];
                    $controlador->habitacion->leerUno();
                    $foto_path = $controlador->habitacion->foto; // Mantener la foto existente
                }

                // Lógica para subir la nueva foto si se proporciona
                if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
                    $target_dir = "../img/habitaciones/";
                    $file_extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
                    $new_file_name = uniqid() . '.' . $file_extension;
                    $target_file = $target_dir . $new_file_name;

                    if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                        // Eliminar la foto antigua si existe y no es la por defecto
                        if (!empty($foto_path) && file_exists('../' . $foto_path) && $foto_path != 'img/default_room.jpg') {
                            unlink('../' . $foto_path);
                        }
                        $foto_path = 'img/habitaciones/' . $new_file_name; // Nueva ruta
                    } else {
                        header("Location: habitaciones.php?error=upload_fail");
                        exit();
                    }
                }

                $datos = [
                    'id' => $_POST['id'],
                    'numero' => $_POST['numero'],
                    'tipo' => $_POST['tipo'],
                    'descripcion' => $_POST['descripcion'],
                    'capacidad' => $_POST['capacidad'],
                    'precio' => $_POST['precio'],
                    'estado' => $_POST['estado'],
                    'foto' => $foto_path
                ];

                if ($controlador->modificarHabitacion($datos)) {
                    header("Location: habitaciones.php?exito=2");
                } else {
                    header("Location: habitaciones.php?error=2");
                }
            }
            break;

        case 'borrar_habitacion':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id = $_POST['id'];
                $controlador = $habitacionesControlador;
                if ($controlador->borrarHabitacion($id)) {
                    header("Location: habitaciones.php?exito=3");
                } else {
                    header("Location: habitaciones.php?error=3");
                }
            }
            break;

        case 'crear_cliente':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $controlador = $clientesControlador;
                $datos = [
                    'nombre_completo' => $_POST['nombre_completo'],
                    'documento_identidad' => $_POST['documento_identidad'],
                    'telefono' => $_POST['telefono'],
                    'correo_electronico' => $_POST['correo_electronico']
                ];
                if ($controlador->crearCliente($datos)) {
                    header("Location: clientes.php?exito=1");
                } else {
                    header("Location: clientes.php?error=1");
                }
            }
            break;

        case 'obtener_cliente':
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                $controlador = $clientesControlador;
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
                $controlador = $clientesControlador;
                $datos = [
                    'id' => $_POST['id'],
                    'nombre_completo' => $_POST['nombre_completo'],
                    'documento_identidad' => $_POST['documento_identidad'],
                    'telefono' => $_POST['telefono'],
                    'correo_electronico' => $_POST['correo_electronico']
                ];
                if ($controlador->modificarCliente($datos)) {
                    header("Location: clientes.php?exito=2");
                } else {
                    header("Location: clientes.php?error=2");
                }
            }
            break;

        case 'borrar_cliente':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id = $_POST['id'];
                $controlador = $clientesControlador;
                if ($controlador->borrarCliente($id)) {
                    header("Location: clientes.php?exito=3");
                } else {
                    header("Location: clientes.php?error=3");
                }
            }
            break;

        case 'crear_reserva':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $controlador = $reservasControlador;
                $datos = [
                    'cliente_id' => $_POST['cliente_id'],
                    'habitacion_id' => $_POST['habitacion_id'],
                    'fecha_ingreso' => $_POST['fecha_ingreso'],
                    'fecha_salida' => $_POST['fecha_salida'],
                    'estado' => $_POST['estado']
                ];
                if ($controlador->crearReserva($datos)) {
                    header("Location: reservas.php?exito=1");
                } else {
                    header("Location: reservas.php?error=1");
                }
            }
            break;

        case 'obtener_reserva':
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                $controlador = $reservasControlador;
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
                $controlador = $reservasControlador;
                $datos = [
                    'id' => $_POST['id'],
                    'cliente_id' => $_POST['cliente_id'],
                    'habitacion_id' => $_POST['habitacion_id'],
                    'fecha_ingreso' => $_POST['fecha_ingreso'],
                    'fecha_salida' => $_POST['fecha_salida'],
                    'estado' => $_POST['estado']
                ];
                if ($controlador->modificarReserva($datos)) {
                    header("Location: reservas.php?exito=2");
                } else {
                    header("Location: reservas.php?error=2");
                }
            }
            break;

        case 'borrar_reserva':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id = $_POST['id'];
                $controlador = $reservasControlador;
                if ($controlador->borrarReserva($id)) {
                    header("Location: reservas.php?exito=3");
                } else {
                    header("Location: reservas.php?error=3");
                }
            }
            break;

        case 'confirmar_reserva':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $controlador = $reservasControlador;
                $id = $_POST['id'];

                if ($controlador->confirmarReserva($id)) {
                    header("Location: reservas.php?exito=4"); // Éxito de confirmación
                } else {
                    header("Location: reservas.php?error=4"); // Error de confirmación
                }
            }
            break;

        case 'cambiar_estado_habitacion':
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $controlador = $habitacionesControlador;
                $id = $_POST['id'];
                $nuevo_estado = $_POST['nuevo_estado'];

                if ($controlador->actualizarEstadoHabitacion($id, $nuevo_estado)) {
                    header("Location: habitaciones.php?exito=4"); // Éxito al cambiar estado
                } else {
                    header("Location: habitaciones.php?error=4"); // Error al cambiar estado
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
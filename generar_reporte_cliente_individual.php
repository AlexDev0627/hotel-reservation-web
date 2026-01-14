<?php
require_once __DIR__ . '/vendor/autoload.php'; // Ruta a autoload.php de Composer
require_once __DIR__ . '/controlador/ClientesControlador.php';
require_once __DIR__ . '/controlador/ReservasControlador.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Crear una instancia de Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$options->set('debugLayout', false); // Deshabilitar depuración de diseño
$dompdf = new Dompdf($options);

// Obtener el ID del cliente de la URL
$cliente_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($cliente_id > 0) {
    $clientes_controlador = new ClientesControlador();
    $cliente = $clientes_controlador->obtenerClientePorId($cliente_id);

    if ($cliente) {
        $reservas_controlador = new ReservasControlador();
        // Obtener reservas del cliente
        $reservas_cliente_data = $reservas_controlador->leerReservasPorCliente($cliente_id);

        $reservas_table_rows = '';
        if ($reservas_cliente_data->rowCount() > 0) {
            while ($reserva = $reservas_cliente_data->fetch(PDO::FETCH_ASSOC)) {
                $fecha_ingreso = new DateTime($reserva['fecha_ingreso']);
                $fecha_salida = new DateTime($reserva['fecha_salida']);
                $intervalo = $fecha_ingreso->diff($fecha_salida);
                $num_noches = $intervalo->days;
                $precio_total_reserva = $num_noches * $reserva['habitacion_precio'];

                $reservas_table_rows .= '<tr>
                    <td>' . htmlspecialchars($reserva['id']) . '</td>
                    <td>' . htmlspecialchars($reserva['habitacion_numero']) . '</td>
                    <td>' . htmlspecialchars($reserva['tipo']) . '</td>
                    <td>
                    <td>' . htmlspecialchars($reserva['fecha_ingreso']) . '</td>
                    <td>' . htmlspecialchars($reserva['fecha_salida']) . '</td>
                    <td>' . $num_noches . '</td>
                    <td>$' . number_format($precio_total_reserva, 2) . '</td>
                    <td>' . htmlspecialchars($reserva['estado']) . '</td>
                </tr>';
            }
        } else {
            $reservas_table_rows = '<tr><td colspan="9" class="no-reservas">No se encontraron reservas para este cliente.</td></tr>';
        }

        // Contenido HTML del reporte
        $html = <<<HTML
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Reporte de Cliente - {$cliente['nombre_completo']}</title>
            <style>
                body { font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; margin: 0; padding: 0; line-height: 1.6; color: #333; font-size: 12px; }
                .container { width: 90%; margin: 20px auto; background-color: #fff; border: 1px solid #e0e0e0; box-shadow: 0 0 10px rgba(0,0,0,0.05); padding: 30px; }
                .header { text-align: center; margin-bottom: 40px; padding-bottom: 20px; border-bottom: 3px solid #007bff; }
                .header h1 { color: #007bff; margin: 0; font-size: 2.5em; font-weight: 600; }
                .header p { color: #555; font-size: 1.2em; margin-top: 5px; }
                h2 { color: #007bff; border-bottom: 2px solid #e0e0e0; padding-bottom: 10px; margin-top: 30px; font-size: 1.5em; font-weight: 500; }
                .details-table, .reservas-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
                .details-table th, .details-table td, .reservas-table th, .reservas-table td { border: 1px solid #e0e0e0; padding: 10px; text-align: left; }
                .details-table th { background-color: #f2f2f2; color: #333; font-weight: bold; width: 35%; }
                .details-table td { background-color: #ffffff; }
                .reservas-table th { background-color: #e9f5ff; color: #0056b3; font-weight: bold; }
                .reservas-table tbody tr:nth-child(even) { background-color: #f9f9f9; }
                .reservas-table tbody tr:hover { background-color: #f1f1f1; }
                .footer { text-align: center; margin-top: 50px; font-size: 0.9em; color: #777; border-top: 1px solid #e0e0e0; padding-top: 20px; }
                .no-reservas { text-align: center; padding: 20px; color: #777; font-style: italic; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Reporte de Cliente</h1>
                    <p>Posada Proga</p>
                </div>

                <h2>Detalles del Cliente: {$cliente['nombre_completo']}</h2>
                <table class="details-table">
                    <tr>
                        <th>ID Cliente:</th>
                        <td>{$cliente['id']}</td>
                    </tr>
                    <tr>
                        <th>Documento de Identidad:</th>
                        <td>{$cliente['documento_identidad']}</td>
                    </tr>
                    <tr>
                        <th>Teléfono:</th>
                        <td>{$cliente['telefono']}</td>
                    </tr>
                    <tr>
                        <th>Correo Electrónico:</th>
                        <td>{$cliente['correo_electronico']}</td>
                    </tr>
                </table>

                <h2>Reservas del Cliente</h2>
                <table class="details-table reservas-table">
                    <thead>
                        <tr>
                            <th>ID Reserva</th>
                            <th>Habitación</th>
                            <th>Tipo</th>
                            <th>Precio/Noche</th>
                            <th>Fecha Ingreso</th>
                            <th>Fecha Salida</th>
                            <th>Noches</th>
                            <th>Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        {$reservas_table_rows}
                    </tbody>
                </table>

                <div class="footer">
                    <p>&copy; {date('Y')} Posada Proga. Todos los derechos reservados.</p>
                </div>
            </div>
        </body>
        </html>
HTML;

        $dompdf->loadHtml($html);

        // (Opcional) Configurar el tamaño y la orientación del papel
        $dompdf->setPaper('A4', 'portrait');

        // Renderizar el HTML a PDF
        $dompdf->render();

        // Enviar el PDF generado al navegador
        $dompdf->stream('reporte_cliente_' . $cliente_id . '.pdf', ['Attachment' => false]);
    } else {
        echo "Cliente no encontrado.";
    }
} else {
    echo "ID de cliente no proporcionado.";
}
?> . htmlspecialchars($reserva['habitacion_precio']) . '</td>
                    <td>' . htmlspecialchars($reserva['fecha_ingreso']) . '</td>
                    <td>' . htmlspecialchars($reserva['fecha_salida']) . '</td>
                    <td>' . $num_noches . '</td>
                    <td>$' . number_format($precio_total_reserva, 2) . '</td>
                    <td>' . htmlspecialchars($reserva['estado']) . '</td>
                </tr>';
            }
        } else {
            $reservas_table_rows = '<tr><td colspan="9" class="no-reservas">No se encontraron reservas para este cliente.</td></tr>';
        }

        // Contenido HTML del reporte
        $html = <<<HTML
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Reporte de Cliente - {$cliente['nombre_completo']}</title>
            <style>
                body { font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; margin: 0; padding: 0; line-height: 1.6; color: #333; font-size: 12px; }
                .container { width: 90%; margin: 20px auto; background-color: #fff; border: 1px solid #e0e0e0; box-shadow: 0 0 10px rgba(0,0,0,0.05); padding: 30px; }
                .header { text-align: center; margin-bottom: 40px; padding-bottom: 20px; border-bottom: 3px solid #007bff; }
                .header h1 { color: #007bff; margin: 0; font-size: 2.5em; font-weight: 600; }
                .header p { color: #555; font-size: 1.2em; margin-top: 5px; }
                h2 { color: #007bff; border-bottom: 2px solid #e0e0e0; padding-bottom: 10px; margin-top: 30px; font-size: 1.5em; font-weight: 500; }
                .details-table, .reservas-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
                .details-table th, .details-table td, .reservas-table th, .reservas-table td { border: 1px solid #e0e0e0; padding: 10px; text-align: left; }
                .details-table th { background-color: #f2f2f2; color: #333; font-weight: bold; width: 35%; }
                .details-table td { background-color: #ffffff; }
                .reservas-table th { background-color: #e9f5ff; color: #0056b3; font-weight: bold; }
                .reservas-table tbody tr:nth-child(even) { background-color: #f9f9f9; }
                .reservas-table tbody tr:hover { background-color: #f1f1f1; }
                .footer { text-align: center; margin-top: 50px; font-size: 0.9em; color: #777; border-top: 1px solid #e0e0e0; padding-top: 20px; }
                .no-reservas { text-align: center; padding: 20px; color: #777; font-style: italic; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Reporte de Cliente</h1>
                    <p>Posada Proga</p>
                </div>

                <h2>Detalles del Cliente: {$cliente['nombre_completo']}</h2>
                <table class="details-table">
                    <tr>
                        <th>ID Cliente:</th>
                        <td>{$cliente['id']}</td>
                    </tr>
                    <tr>
                        <th>Documento de Identidad:</th>
                        <td>{$cliente['documento_identidad']}</td>
                    </tr>
                    <tr>
                        <th>Teléfono:</th>
                        <td>{$cliente['telefono']}</td>
                    </tr>
                    <tr>
                        <th>Correo Electrónico:</th>
                        <td>{$cliente['correo_electronico']}</td>
                    </tr>
                </table>

                <h2>Reservas del Cliente</h2>
                <table class="details-table reservas-table">
                    <thead>
                        <tr>
                            <th>ID Reserva</th>
                            <th>Habitación</th>
                            <th>Tipo</th>
                            <th>Precio/Noche</th>
                            <th>Fecha Ingreso</th>
                            <th>Fecha Salida</th>
                            <th>Noches</th>
                            <th>Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        {$reservas_table_rows}
                    </tbody>
                </table>

                <div class="footer">
                    <p>&copy; {date('Y')} Posada Proga. Todos los derechos reservados.</p>
                </div>
            </div>
        </body>
        </html>
HTML;

        $dompdf->loadHtml($html);

        // (Opcional) Configurar el tamaño y la orientación del papel
        $dompdf->setPaper('A4', 'portrait');

        // Renderizar el HTML a PDF
        $dompdf->render();

        // Enviar el PDF generado al navegador
        $dompdf->stream('reporte_cliente_' . $cliente_id . '.pdf', ['Attachment' => false]);
    } else {
        echo "Cliente no encontrado.";
    }
} else {
    echo "ID de cliente no proporcionado.";
}
?>
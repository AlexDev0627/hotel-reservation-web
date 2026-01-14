<?php
require_once __DIR__ . '/vendor/autoload.php'; // Ruta a autoload.php de Composer
require_once __DIR__ . '/controlador/ReservasControlador.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Crear una instancia de Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

// Obtener el ID de la reserva de la URL
$reserva_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($reserva_id > 0) {
    $reservas_controlador = new ReservasControlador();
    $reserva_data = $reservas_controlador->leerReservas(null, $reserva_id); // Buscar por ID de reserva
    $reserva = $reserva_data->fetch(PDO::FETCH_ASSOC);

    if ($reserva) {
        // Calcular el número de noches
        $fecha_ingreso = new DateTime($reserva['fecha_ingreso']);
        $fecha_salida = new DateTime($reserva['fecha_salida']);
        $intervalo = $fecha_ingreso->diff($fecha_salida);
        $num_noches = $intervalo->days;

        // Calcular el precio total
        $precio_total = $num_noches * $reserva['precio'];

        // Contenido HTML del reporte
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Reporte de Reserva</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; color: #333; }
                .header { text-align: center; margin-bottom: 30px; background-color: #f8f8f8; padding: 20px; border-bottom: 2px solid #eee; }
                .header h1 { color: #0056b3; margin: 0; font-size: 2em; }
                .header p { color: #555; font-size: 1.1em; }
                h2 { color: #0056b3; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-top: 30px; }
                .details-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
                .details-table th, .details-table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
                .details-table th { background-color: #e9f5ff; color: #0056b3; font-weight: bold; width: 30%; }
                .details-table td { background-color: #fff; }
                .total-row th, .total-row td { background-color: #d4edda; font-weight: bold; color: #155724; }
                .footer { text-align: center; margin-top: 50px; font-size: 0.8em; color: #777; border-top: 1px solid #eee; padding-top: 20px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>Confirmación de Reserva</h1>
                <p>Posada Proga</p>
            </div>

            <h2>Detalles de la Reserva #' . htmlspecialchars($reserva['id']) . '</h2>
            <table class="details-table">
                <tr>
                    <th>Cliente:</th>
                    <td>' . htmlspecialchars($reserva['cliente_nombre']) . '</td>
                </tr>
                <tr>
                    <th>Habitación:</th>
                    <td>' . htmlspecialchars($reserva['habitacion_numero']) . '</td>
                </tr>
                <tr>
                    <th>Tipo de Habitación:</th>
                    <td>' . htmlspecialchars($reserva['tipo']) . '</td>
                </tr>
                <tr>
                    <th>Precio por Noche:</th>
                    <td>$' . htmlspecialchars($reserva['precio']) . '</td>
                </tr>
                <tr>
                    <th>Fecha de Ingreso:</th>
                    <td>' . htmlspecialchars($reserva['fecha_ingreso']) . '</td>
                </tr>
                <tr>
                    <th>Fecha de Salida:</th>
                    <td>' . htmlspecialchars($reserva['fecha_salida']) . '</td>
                </tr>
                <tr>
                    <th>Estado de la Reserva:</th>
                    <td>' . htmlspecialchars($reserva['estado']) . '</td>
                </tr>
                <tr>
                    <th>Capacidad de la Habitación:</th>
                    <td>' . htmlspecialchars($reserva['capacidad']) . ' personas</td>
                </tr>
                <tr>
                    <th>Descripción de la Habitación:</th>
                    <td>' . htmlspecialchars($reserva['descripcion']) . '</td>
                </tr>
                <tr>
                    <th>Noches:</th>
                    <td>' . $num_noches . '</td>
                </tr>
                <tr class="total-row">
                    <th>Total a Pagar:</th>
                    <td>$' . number_format($precio_total, 2) . '</td>
                </tr>
            </table>

            <div class="footer">
                <p>&copy; ' . date('Y') . ' Posada Proga. Todos los derechos reservados.</p>
            </div>
        </body>
        </html>
        ';

        $dompdf->loadHtml($html);

        // (Opcional) Configurar el tamaño y la orientación del papel
        $dompdf->setPaper('A4', 'portrait');

        // Renderizar el HTML a PDF
        $dompdf->render();

        // Enviar el PDF generado al navegador
        $dompdf->stream('reporte_reserva_' . $reserva_id . '.pdf', ['Attachment' => false]);
    } else {
        echo "Reserva no encontrada.";
    }
} else {
    echo "ID de reserva no proporcionado.";
}
?>
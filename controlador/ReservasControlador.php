<?php
// Corregido: require_once movido fuera de la clase
require_once 'db.php';
// Corregido: Ruta y nombre del archivo del modelo
require_once __DIR__ . '/../modelo/Reserva.php';

class ReservasControlador {
    private $db;
    private $reserva;

    // Corregido: Sintaxis del constructor y lógica de conexión
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        // Corregido: Nombre de la clase del modelo
        $this->reserva = new Reserva($this->db);
    }

    // Corregido: Nombre del método y lógica
    public function crearReserva($data) {
        $this->reserva->cliente_id = $data['cliente_id'];
        $this->reserva->habitacion_id = $data['habitacion_id'];
        $this->reserva->fecha_ingreso = $data['fecha_ingreso'];
        // Corregido: Nombre de la propiedad para consistencia
        $this->reserva->fecha_salida = $data['fecha_salida'];
        $this->reserva->estado = $data['estado'];
        
        return $this->reserva->crear();
    }

    // Corregido: Nombre del método
    public function leerReservas($estado = null, $buscar = null) {
        // La consulta une tablas para obtener nombres en lugar de solo IDs
        $query = "SELECT r.id, c.nombre_completo as cliente_nombre, h.numero as habitacion_numero, h.tipo, h.precio, h.capacidad, h.descripcion, r.fecha_ingreso, r.fecha_salida, r.estado 
                  FROM " . $this->reserva->getTableName() . " r 
                  LEFT JOIN clientes c ON r.cliente_id = c.id
                  LEFT JOIN habitaciones h ON r.habitacion_id = h.id";
        
        $conditions = [];
        $params = [];

        if ($estado) {
            $conditions[] = "r.estado = :estado";
            $params[':estado'] = $estado;
        }

        if ($buscar) {
            $conditions[] = "(c.nombre_completo LIKE :buscar OR h.numero LIKE :buscar OR r.estado LIKE :buscar)";
            $params[':buscar'] = "%{$buscar}%";
        }

        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }
        
        $stmt = $this->db->prepare($query);

        foreach ($params as $key => &$val) {
            $stmt->bindParam($key, $val);
        }

        $stmt->execute();
        return $stmt;
    }

    // Corregido: Nombre del método y lógica
    public function modificarReserva($data) {
        $this->reserva->id = $data['id'];
        $this->reserva->cliente_id = $data['cliente_id'];
        $this->reserva->habitacion_id = $data['habitacion_id'];
        $this->reserva->fecha_ingreso = $data['fecha_ingreso'];
        // Corregido: Error de lógica y nombre de propiedad
        $this->reserva->fecha_salida = $data['fecha_salida'];
        $this->reserva->estado = $data['estado'];
        
        return $this->reserva->modificar();
    }

    // Corregido: Nombre del método
    public function borrarReserva($id) {
        $this->reserva->id = $id;
        return $this->reserva->borrar();
    }

    public function leerReservasPorCliente($cliente_id) {
        return $this->reserva->leerPorCliente($cliente_id);
    }

    public function confirmarReserva($id) {
        $this->reserva->id = $id;
        // Leer los datos actuales de la reserva
        $this->reserva->leerUno();

        // Actualizar solo el estado
        $this->reserva->estado = 'Confirmada';

        // Modificar la reserva en la base de datos
        return $this->reserva->modificar();
    }

    public function getTotalReservas() {
        return $this->reserva->contar();
    }
}

?>
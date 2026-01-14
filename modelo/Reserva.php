<?php

class Reserva {
    private $conn;
    private $table_name = "reservas";

    // Corregido: Añadidos punto y coma y nombres estandarizados
    public $id;
    public $cliente_id;
    public $habitacion_id;
    public $fecha_ingreso;
    public $fecha_salida;
    public $estado;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getTableName() {
        return $this->table_name;
    }

    // Método para LEER reservas
    public function leer($buscar = null) {
        // La consulta une tablas para obtener nombres en lugar de solo IDs
        $query = "SELECT r.id, c.nombre_completo as cliente_nombre, h.numero as habitacion_numero, r.fecha_ingreso, r.fecha_salida, r.estado 
                  FROM " . $this->table_name . " r 
                  LEFT JOIN clientes c ON r.cliente_id = c.id
                  LEFT JOIN habitaciones h ON r.habitacion_id = h.id";
        
        if ($buscar) {
            $query .= " WHERE c.nombre_completo LIKE :buscar OR h.numero LIKE :buscar OR r.estado LIKE :buscar";
        }
        
        $stmt = $this->conn->prepare($query);

        if ($buscar) {
            $buscar = "%{$buscar}%";
            $stmt->bindParam(':buscar', $buscar);
        }

        $stmt->execute();
        return $stmt;
    }

    // Método para LEER una sola reserva por ID
    public function leerUno() {
        $query = "SELECT r.id, r.cliente_id, r.habitacion_id, r.fecha_ingreso, r.fecha_salida, r.estado 
                  FROM " . $this->table_name . " r 
                  WHERE r.id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Asignar valores a las propiedades del objeto
        $this->cliente_id = $row['cliente_id'];
        $this->habitacion_id = $row['habitacion_id'];
        $this->fecha_ingreso = $row['fecha_ingreso'];
        $this->fecha_salida = $row['fecha_salida'];
        $this->estado = $row['estado'];
    }

    // Método para CREAR una reserva
    public function crear() {
        // Corregido: Consulta INSERT sin ID y sin coma final
        $query = "INSERT INTO " . $this->table_name . "
            SET cliente_id=:cliente_id, habitacion_id=:habitacion_id, fecha_ingreso=:fecha_ingreso, fecha_salida=:fecha_salida, estado=:estado";

        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->cliente_id = htmlspecialchars(strip_tags($this->cliente_id));
        $this->habitacion_id = htmlspecialchars(strip_tags($this->habitacion_id));
        $this->fecha_ingreso = htmlspecialchars(strip_tags($this->fecha_ingreso));
        $this->fecha_salida = htmlspecialchars(strip_tags($this->fecha_salida));
        $this->estado = htmlspecialchars(strip_tags($this->estado));

        // Enlazar parámetros
        $stmt->bindParam(':cliente_id', $this->cliente_id);
        $stmt->bindParam(':habitacion_id', $this->habitacion_id);
        $stmt->bindParam(':fecha_ingreso', $this->fecha_ingreso);
        $stmt->bindParam(':fecha_salida', $this->fecha_salida);
        $stmt->bindParam(':estado', $this->estado);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para MODIFICAR una reserva
    public function modificar() {
        // Corregido: Consulta UPDATE correcta
        $query = "UPDATE " . $this->table_name . "
            SET cliente_id=:cliente_id, habitacion_id=:habitacion_id, fecha_ingreso=:fecha_ingreso, fecha_salida=:fecha_salida, estado=:estado
            WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->cliente_id = htmlspecialchars(strip_tags($this->cliente_id));
        $this->habitacion_id = htmlspecialchars(strip_tags($this->habitacion_id));
        $this->fecha_ingreso = htmlspecialchars(strip_tags($this->fecha_ingreso));
        $this->fecha_salida = htmlspecialchars(strip_tags($this->fecha_salida));
        $this->estado = htmlspecialchars(strip_tags($this->estado));

        // Enlazar parámetros
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':cliente_id', $this->cliente_id);
        $stmt->bindParam(':habitacion_id', $this->habitacion_id);
        $stmt->bindParam(':fecha_ingreso', $this->fecha_ingreso);
        $stmt->bindParam(':fecha_salida', $this->fecha_salida);
        $stmt->bindParam(':estado', $this->estado);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para BORRAR una reserva
    public function borrar() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        // Limpiar id
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Enlazar id
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para LEER reservas de un cliente específico
    public function leerPorCliente($cliente_id) {
        $query = "SELECT r.id, h.numero as habitacion_numero, h.tipo, h.precio as habitacion_precio, r.fecha_ingreso, r.fecha_salida, r.estado 
                  FROM " . $this->table_name . " r 
                  INNER JOIN habitaciones h ON r.habitacion_id = h.id
                  WHERE r.cliente_id = :cliente_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cliente_id', $cliente_id);
        $stmt->execute();
        return $stmt;
    }

    // Método para BORRAR reservas por cliente_id
    public function borrarPorCliente($cliente_id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE cliente_id = :cliente_id";
        $stmt = $this->conn->prepare($query);

        // Limpiar id
        $cliente_id = htmlspecialchars(strip_tags($cliente_id));

        // Enlazar id
        $stmt->bindParam(':cliente_id', $cliente_id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    

    // Método para BORRAR reservas por habitacion_id
    public function borrarPorHabitacion($habitacion_id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE habitacion_id = :habitacion_id";
        $stmt = $this->conn->prepare($query);

        // Limpiar id
        $habitacion_id = htmlspecialchars(strip_tags($habitacion_id));

        // Enlazar id
        $stmt->bindParam(':habitacion_id', $habitacion_id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para contar el total de reservas
    public function contar() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>
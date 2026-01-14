<?php

class Cliente {
    private $conn;
    private $table_name = "clientes";

    // Corregido: Añadida la propiedad ID
    public $id;
    public $nombre_completo;
    public $documento_identidad;
    public $telefono;
    public $correo_electronico;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Método para LEER clientes
    public function leer($buscar = null) {
        $query = "SELECT * FROM " . $this->table_name;
        if ($buscar) {
            $query .= " WHERE nombre_completo LIKE :buscar OR documento_identidad LIKE :buscar OR correo_electronico LIKE :buscar";
        }
        $stmt = $this->conn->prepare($query);

        if ($buscar) {
            $buscar = "%{$buscar}%";
            $stmt->bindParam(':buscar', $buscar);
        }

        $stmt->execute();
        return $stmt;
    }

    // Método para LEER un solo cliente por ID
    public function leerUno($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Asignar valores a las propiedades del objeto
            $this->id = $row['id'];
            $this->nombre_completo = $row['nombre_completo'];
            $this->documento_identidad = $row['documento_identidad'];
            $this->telefono = $row['telefono'];
            $this->correo_electronico = $row['correo_electronico'];
            return $row; // Devolver el array asociativo para el controlador
        }
        return null;
    }

    // Método para CREAR un cliente
    public function crear() {
        $query = "INSERT INTO " . $this->table_name . "
            SET nombre_completo=:nombre_completo, documento_identidad=:documento_identidad, telefono=:telefono, correo_electronico=:correo_electronico";

        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->nombre_completo = htmlspecialchars(strip_tags($this->nombre_completo));
        $this->documento_identidad = htmlspecialchars(strip_tags($this->documento_identidad));
        $this->telefono = htmlspecialchars(strip_tags($this->telefono));
        $this->correo_electronico = htmlspecialchars(strip_tags($this->correo_electronico));

        // Enlazar parámetros
        $stmt->bindParam(':nombre_completo', $this->nombre_completo);
        $stmt->bindParam(':documento_identidad', $this->documento_identidad);
        $stmt->bindParam(':telefono', $this->telefono);
        $stmt->bindParam(':correo_electronico', $this->correo_electronico);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para MODIFICAR un cliente
    public function modificar() {
        $query = "UPDATE " . $this->table_name . "
            SET nombre_completo=:nombre_completo, documento_identidad=:documento_identidad, telefono=:telefono, correo_electronico=:correo_electronico
            WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->nombre_completo = htmlspecialchars(strip_tags($this->nombre_completo));
        $this->documento_identidad = htmlspecialchars(strip_tags($this->documento_identidad));
        $this->telefono = htmlspecialchars(strip_tags($this->telefono));
        $this->correo_electronico = htmlspecialchars(strip_tags($this->correo_electronico));

        // Enlazar parámetros
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':nombre_completo', $this->nombre_completo);
        $stmt->bindParam(':documento_identidad', $this->documento_identidad);
        $stmt->bindParam(':telefono', $this->telefono);
        $stmt->bindParam(':correo_electronico', $this->correo_electronico);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para BORRAR un cliente
    public function borrar() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Enlazar id
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para verificar si el cliente tiene reservas
    public function tieneReservas($cliente_id) {
        $query = "SELECT COUNT(*) as total_reservas FROM reservas WHERE cliente_id = :cliente_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cliente_id', $cliente_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total_reservas'] > 0;
    }

    // Método para contar el total de clientes
    public function contar() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>
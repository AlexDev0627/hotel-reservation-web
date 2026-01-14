<?php

class Habitacion {
    private $conn;
    private $table_name = "habitaciones";

    public $id;
    public $numero;
    public $tipo;
    public $descripcion;
    public $capacidad;
    public $precio;
    public $estado;
    public $foto; // Nueva propiedad para la foto

    public function __construct($db) {
        $this->conn = $db;
    }

    // Método para LEER habitaciones (todos o con búsqueda)
    public function leer($buscar = null) {
        $query = "SELECT * FROM " . $this->table_name;
        if ($buscar) {
            $query .= " WHERE numero LIKE :buscar OR tipo LIKE :buscar OR estado LIKE :buscar";
        }
        $stmt = $this->conn->prepare($query);

        if ($buscar) {
            $buscar = "%{$buscar}%";
            $stmt->bindParam(':buscar', $buscar);
        }

        $stmt->execute();
        return $stmt;
    }

    // Método para LEER una sola habitación por ID
    public function leerUno() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->numero = $row['numero'];
        $this->tipo = $row['tipo'];
        
        $this->descripcion = $row['descripcion'];
        $this->capacidad = $row['capacidad'];
        $this->precio = $row['precio'];
        $this->estado = $row['estado'];
        $this->foto = $row['foto']; // Obtener la foto
    }

    // Método para CREAR una habitación
    public function crear() {
        $query = "INSERT INTO " . $this->table_name . "
            SET numero=:numero, tipo=:tipo, descripcion=:descripcion, capacidad=:capacidad, precio=:precio, estado=:estado, foto=:foto";

        $stmt = $this->conn->prepare($query);

        // Limpiar datos (previene XSS)
        $this->numero = htmlspecialchars(strip_tags($this->numero));
        $this->tipo = htmlspecialchars(strip_tags($this->tipo));
        $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
        $this->capacidad = htmlspecialchars(strip_tags($this->capacidad));
        $this->precio = htmlspecialchars(strip_tags($this->precio));
        $this->estado = htmlspecialchars(strip_tags($this->estado));
        $this->foto = htmlspecialchars(strip_tags($this->foto));

        // Enlazar parámetros
        $stmt->bindParam(':numero', $this->numero);
        $stmt->bindParam(':tipo', $this->tipo);
        $stmt->bindParam(':descripcion', $this->descripcion);
        $stmt->bindParam(':capacidad', $this->capacidad);
        $stmt->bindParam(':precio', $this->precio);
        $stmt->bindParam(':estado', $this->estado);
        $stmt->bindParam(':foto', $this->foto);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para MODIFICAR una habitación
    public function modificar() {
        $query = "UPDATE " . $this->table_name . "
            SET numero=:numero, tipo=:tipo, descripcion=:descripcion, capacidad=:capacidad, precio=:precio, estado=:estado, foto=:foto
            WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->numero = htmlspecialchars(strip_tags($this->numero));
        $this->tipo = htmlspecialchars(strip_tags($this->tipo));
        $this->descripcion = htmlspecialchars(strip_tags($this->descripcion));
        $this->capacidad = htmlspecialchars(strip_tags($this->capacidad));
        $this->precio = htmlspecialchars(strip_tags($this->precio));
        $this->estado = htmlspecialchars(strip_tags($this->estado));
        $this->foto = htmlspecialchars(strip_tags($this->foto));

        // Enlazar parámetros
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':numero', $this->numero);
        $stmt->bindParam(':tipo', $this->tipo);
        $stmt->bindParam(':descripcion', $this->descripcion);
        $stmt->bindParam(':capacidad', $this->capacidad);
        $stmt->bindParam(':precio', $this->precio);
        $stmt->bindParam(':estado', $this->estado);
        $stmt->bindParam(':foto', $this->foto);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para BORRAR una habitación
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

    // Método para LEER solo habitaciones disponibles
    public function leerDisponibles() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE estado = 'Disponible' ORDER BY numero ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Método para actualizar solo el estado de una habitación
    public function actualizarEstado() {
        $query = "UPDATE " . $this->table_name . " SET estado = :estado WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->estado = htmlspecialchars(strip_tags($this->estado));

        $stmt->bindParam(':estado', $this->estado);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Método para contar el total de habitaciones
    public function contar() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // Método para LEER un número limitado de habitaciones
    public function leerConLimite($limite) {
        $query = "SELECT * FROM " . $this->table_name . " LIMIT :limite";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }
}

?>
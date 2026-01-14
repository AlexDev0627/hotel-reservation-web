<?php

require_once 'db.php';
// Corregido: Ruta al modelo y nombre del archivo
require_once __DIR__ . '/../modelo/Cliente.php';
require_once __DIR__ . '/../modelo/Reserva.php';

// Corregido: Nombre de la clase
class ClientesControlador {
    private $db;
    private $cliente;
    private $reserva;

    // Corregido: Sintaxis del constructor
    public function __construct() {
        // Corregido: Instanciación de Database y obtención de la conexión
        $database = new Database();
        $this->db = $database->getConnection();
        // Corregido: Nombre de la clase del modelo
        $this->cliente = new Cliente($this->db);
        $this->reserva = new Reserva($this->db);
    }

    // Corregido: Nombre del método
    public function crearCliente($data) {
        $this->cliente->nombre_completo = $data['nombre_completo'];
        $this->cliente->documento_identidad = $data['documento_identidad'];
        $this->cliente->telefono = $data['telefono'];
        $this->cliente->correo_electronico = $data['correo_electronico'];
        
        return $this->cliente->crear();
    }

    public function leerClientes($buscar = null) {
        $stmt = $this->cliente->leer($buscar);
        $clientesConReservas = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $row['tiene_reservas'] = $this->cliente->tieneReservas($row['id']);
            $clientesConReservas[] = $row;
        }
        return $clientesConReservas;
    }

    public function obtenerClientePorId($id) {
        return $this->cliente->leerUno($id);
    }

    // Corregido: Nombre del método
    public function modificarCliente($data) {
        // Corregido: Falta de punto y coma y variable $dat
        $this->cliente->id = $data['id'];
        $this->cliente->nombre_completo = $data['nombre_completo'];
        $this->cliente->documento_identidad = $data['documento_identidad'];
        $this->cliente->telefono = $data['telefono'];
        $this->cliente->correo_electronico = $data['correo_electronico'];
        return $this->cliente->modificar();
    }

    // Corregido: Nombre del método
    public function borrarCliente($id) {
        // Primero, eliminar todas las reservas asociadas a este cliente
        if ($this->reserva->borrarPorCliente($id)) {
            // Si las reservas se eliminaron correctamente, proceder a eliminar el cliente
            $this->cliente->id = $id;
            return $this->cliente->borrar();
        }
        return false; // Falló la eliminación de reservas
    }

    public function getTotalClientes() {
        return $this->cliente->contar();
    }
}

?>
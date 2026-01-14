<?php
require_once 'db.php';
// Usar __DIR__ es más robusto para las rutas de archivos
require_once __DIR__ . '/../modelo/Habitacion.php';
require_once __DIR__ . '/../modelo/Reserva.php';

class HabitacionesControlador {
    private $db;
    private $habitacion;
    private $reserva;

    public function __construct() {
        // Corregido: Instanciación de Database y obtención de la conexión
        $database = new Database();
        $this->db = $database->getConnection();
        // Corregido: Nombre de la clase del modelo
        $this->habitacion = new Habitacion($this->db);
        $this->reserva = new Reserva($this->db);
    }

    public function crearHabitacion($data) {
        $this->habitacion->numero = $data['numero'];
        $this->habitacion->tipo = $data['tipo'];
        $this->habitacion->foto = $data['foto'];
        // Corregido: error de tipeo en 'descripcion'
        $this->habitacion->descripcion = $data['descripcion'];
        // Corregido: error de tipeo en 'capacidad'
        $this->habitacion->capacidad = $data['capacidad'];
        $this->habitacion->precio = $data['precio'];
        $this->habitacion->estado = $data['estado'];
        
        // Asumiendo que el método en el modelo se llama 'crear'
        return $this->habitacion->crear();
    }

    public function leerHabitaciones($buscar = null) {
        // Asumiendo que el método en el modelo se llama 'leer'
        return $this->habitacion->leer($buscar);
    }

    public function modificarHabitacion($data) {
        // Corregido: falta de punto y coma y variable $dat
        $this->habitacion->id = $data['id'];
        $this->habitacion->numero = $data['numero'];
        $this->habitacion->tipo = $data['tipo'];
        $this->habitacion->foto = $data['foto'];
        // Corregido: error de tipeo en 'descripcion'
        $this->habitacion->descripcion = $data['descripcion'];
        // Corregido: error de tipeo en 'capacidad'
        $this->habitacion->capacidad = $data['capacidad'];
        $this->habitacion->precio = $data['precio'];
        $this->habitacion->estado = $data['estado'];
        
        // Asumiendo que el método en el modelo se llama 'modificar'
        return $this->habitacion->modificar();
    }

    public function borrarHabitacion($id) {
        $this->habitacion->id = $id;
        // Asumiendo que el método en el modelo se llama 'borrar'
        return $this->habitacion->borrar();
    }

    public function leerHabitacionesDisponibles() {
        return $this->habitacion->leerDisponibles();
    }

    public function actualizarEstadoHabitacion($id, $estado) {
        $this->habitacion->id = $id;
        $this->habitacion->estado = $estado;
        return $this->habitacion->actualizarEstado();
    }

    public function getTotalHabitaciones() {
        return $this->habitacion->contar();
    }

    public function leerHabitacionesConLimite($limite) {
        return $this->habitacion->leerConLimite($limite);
    }
}
?>
<?php

class Reseña {
    private $cliente;
    private $habitacion;
    private $comentario;
    private $puntuacion;
    private $fecha;


    public function __construct($cliente, $habitacion, $comentario, $puntuacion) {
        $this->cliente = $cliente;
        $this->habitacion = $habitacion;
        $this->comentario = $comentario;
        $this->puntuacion = $puntuacion;
        $this->fecha = date('Y-m-d H:i:s');
    }


    // Métodos para obtener y establecer propiedades
    public function getComentario() {
        return $this->comentario;
    }


    public function getPuntuacion() {
        return $this->puntuacion;
    }


    public static function crearReseña($data) {
        // Lógica para crear una reseña en la base de datos
    }


    public static function listarReseñas() {
        // Lógica para listar todas las reseñas
    }
}

?>
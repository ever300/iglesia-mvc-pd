<?php
require_once __DIR__ . '/EventoPrototype.php';

class Evento implements EventoPrototype {
    public $id;
    public $nombre;
    public $fecha;
    public $lugar;
    public $categoria;
    // ...otros atributos...

    public function __construct($id, $nombre, $fecha, $lugar, $categoria) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->fecha = $fecha;
        $this->lugar = $lugar;
        $this->categoria = $categoria;
        // ...
    }

    public function clonar() {
        // Retorna una copia del evento, con id en null para nuevo registro
        return new Evento(
            null, // Nuevo id
            $this->nombre . " (Copia)",
            $this->fecha,
            $this->lugar,
            $this->categoria
            // ...
        );
    }
}

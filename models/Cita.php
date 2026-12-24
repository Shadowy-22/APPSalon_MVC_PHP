<?php

namespace Model;

class Cita extends ActiveRecord {
    // Base de Datos
    protected static $tabla = 'citas';
    protected static $columnasDB = ['id', 'hora', 'fecha', 'usuarioId'];

    public $id;
    public $hora;
    public $fecha;
    public $usuarioId;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->hora = $args['hora'] ?? '';
        $this->fecha = $args['fecha'] ?? '';
        $this->usuarioId = $args['usuarioId'] ?? '';
    }

    // De lunes a viernes, de 10:00 a 18:59 y a partir de mañana
    public function esValida() : bool {
        $fecha = \DateTime::createFromFormat('!Y-m-d', $this->fecha);
        $hora = \DateTime::createFromFormat('!H:i', $this->hora);

        // Comparar con el texto original descarta fechas como 2030-02-31
        if(!$fecha || $fecha->format('Y-m-d') !== $this->fecha) return false;
        if(!$hora || $hora->format('H:i') !== $this->hora) return false;

        $esDiaHabil = $fecha->format('N') <= 5;
        $estaAbierto = $hora->format('G') >= 10 && $hora->format('G') <= 18;

        return $esDiaHabil && $estaAbierto && $fecha > new \DateTime('today');
    }

}
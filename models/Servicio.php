<?php

namespace Model;

class Servicio extends ActiveRecord {
    // Base de Datos
    protected static $tabla = 'servicios';
    protected static $columnasDB = ['id', 'nombre', 'precio'];

    public $id;
    public $nombre;
    public $precio;

    public function __construct($args = [])
    {
      $this->id = $args['id'] ?? null;   
      $this->nombre = $args['nombre'] ?? '';   
      $this->precio = $args['precio'] ?? '';   
    }

    // Comprueba que todos los ids sean de servicios reales
    public static function existenTodos($ids) : bool {
        foreach($ids as $id) {
            if(!filter_var($id, FILTER_VALIDATE_INT) || !self::find($id)) {
                return false;
            }
        }
        return count($ids) > 0;
    }

    public function validar() {
        if(!$this->nombre){
            self::$alertas['error'][] = "El Nombre del Servicio es Obligatorio";
        }
        if(!$this->precio){
            self::$alertas['error'][] = "El Precio del Servicio es Obligatorio";
        }
        if(!is_numeric($this->precio)){
            self::$alertas['error'][] = "El Precio no es válido";
        }
        if(floatval($this->precio) >= 1000) {
            self::$alertas['error'][] = 'El Precio del Servicio debe ser menor de $1000';
        }
        
        return self::$alertas;
    }
}
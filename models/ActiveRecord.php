<?php
namespace Model;
class ActiveRecord {

    // Base DE DATOS
    protected static $db;
    protected static $tabla = '';
    protected static $columnasDB = [];

    // Alertas y Mensajes
    protected static $alertas = [];
    
    // Definir la conexión a la BD - includes/database.php
    public static function setDB($database) {
        self::$db = $database;
    }

    public static function setAlerta($tipo, $mensaje) {
        static::$alertas[$tipo][] = $mensaje;
    }

    // Validación
    public static function getAlertas() {
        return static::$alertas;
    }

    public function validar() {
        static::$alertas = [];
        return static::$alertas;
    }

    // Ejecuta una consulta. Los valores van separados del SQL (en lugar de cada ?),
    // así un dato escrito por el usuario nunca se interpreta como parte de la consulta
    protected static function ejecutar($query, $valores = []) {
        return self::$db->execute_query($query, $valores);
    }

    // Consulta SQL para crear un objeto en Memoria
    public static function consultarSQL($query, $valores = []) {
        // Consultar la base de datos
        $resultado = self::ejecutar($query, $valores);

        // Iterar los resultados
        $array = [];
        while($registro = $resultado->fetch_assoc()) {
            $array[] = static::crearObjeto($registro);
        }

        // liberar la memoria
        $resultado->free();

        // retornar los resultados
        return $array;
    }

    // Crea el objeto en memoria que es igual al de la BD
    protected static function crearObjeto($registro) {
        $objeto = new static;

        foreach($registro as $key => $value ) {
            if(property_exists( $objeto, $key  )) {
                // Los números se guardan como texto, igual que al leerlos de un formulario
                $objeto->$key = is_null($value) ? null : (string) $value;
            }
        }

        return $objeto;
    }

    // Identificar y unir los atributos de la BD
    public function atributos() {
        $atributos = [];
        foreach(static::$columnasDB as $columna) {
            if($columna === 'id') continue;
            $atributos[$columna] = $this->$columna;
        }
        return $atributos;
    }

    // Sincroniza BD con Objetos en memoria
    public function sincronizar($args=[]) { 
        foreach($args as $key => $value) {
          if(property_exists($this, $key) && !is_null($value)) {
            $this->$key = $value;
          }
        }
    }

    // Registros - CRUD
    public function guardar() {
        $resultado = '';
        if(!is_null($this->id)) {
            // actualizar
            $resultado = $this->actualizar();
        } else {
            // Creando un nuevo registro
            $resultado = $this->crear();
        }
        return $resultado;
    }

    // Todos los registros
    public static function all() {
        $query = "SELECT * FROM " . static::$tabla;
        $resultado = self::consultarSQL($query);
        return $resultado;
    }

    // Busca un registro por su id
    public static function find($id) {
        $query = "SELECT * FROM " . static::$tabla  ." WHERE id = ?";
        $resultado = self::consultarSQL($query, [$id]);
        return array_shift( $resultado ) ;
    }

    // Busca un registro
    public static function where($column, $value) {
        $query = "SELECT * FROM " . static::$tabla  ." WHERE $column = ?";
        $resultado = self::consultarSQL($query, [$value]);
        return array_shift( $resultado ) ;
    }

    // Consulta Plana de SQL (Utilizar cuando los metodos del modelo no son suficientes)
    public static function SQL($query, $valores = []) {
        $resultado = self::consultarSQL($query, $valores);
        return $resultado;
    }

    // Obtener Registros con cierta cantidad
    public static function get($limite) {
        $query = "SELECT * FROM " . static::$tabla . " LIMIT ?";
        $resultado = self::consultarSQL($query, [(int) $limite]);
        return array_shift( $resultado ) ;
    }

    // crea un nuevo registro
    public function crear() {
        $atributos = $this->atributos();

        // Un ? por cada columna
        $columnas = join(', ', array_keys($atributos));
        $marcadores = join(', ', array_fill(0, count($atributos), '?'));
        $query = "INSERT INTO " . static::$tabla . " ($columnas) VALUES ($marcadores)";

        // Resultado de la consulta
        $resultado = self::ejecutar($query, array_values($atributos));
        return [
           'resultado' =>  $resultado,
           'id' => self::$db->insert_id
        ];
    }

    // Actualizar el registro
    public function actualizar() {
        $atributos = $this->atributos();

        // Iterar para ir agregando cada campo de la BD
        $campos = [];
        foreach(array_keys($atributos) as $columna) {
            $campos[] = "$columna = ?";
        }

        $query = "UPDATE " . static::$tabla . " SET " . join(', ', $campos) . " WHERE id = ? LIMIT 1";

        // Actualizar BD
        return self::ejecutar($query, [...array_values($atributos), $this->id]);
    }

    // Eliminar un Registro por su ID
    public function eliminar() {
        $query = "DELETE FROM " . static::$tabla . " WHERE id = ? LIMIT 1";
        return self::ejecutar($query, [$this->id]);
    }
}

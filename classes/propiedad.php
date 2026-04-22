<?php 

namespace App;

class Propiedad {
    // Asigna el nombre de la imagen al objeto
    public function setImagen($nombreImagen) {
        $this->imagen = $nombreImagen;
    }

    // Base de datos
    protected static $db;
    protected static $columnasDB = ['id', 'titulo', 'precio', 'imagen', 'descripcion', 'habitaciones', 'wc', 'estacionamiento', 'creado', 'vendedores_id'];


    // Errores
    protected static $errores = [];



    public $id;
    public $titulo;
    public $precio;
    public $imagen;
    public $descripcion;
    public $habitaciones;
    public $wc;
    public $estacionamiento;
    public $creado;
    public $vendedores_id;

     // Definir la conexión a la base de BD
    public static function setDB($database) {
        self::$db = $database;
    }

    public function __construct($args = []) 
    {
        $this->id = $args['id'] ?? '';
        $this->titulo = $args['titulo'] ?? '';
        $this->precio = $args['precio'] ?? '';
        // Permitir que imagen sea string o array (por ejemplo, de $_FILES)
        if (isset($args['imagen'])) {
            $this->imagen = $args['imagen'];
        } else {
            $this->imagen = '';
        }
        $this->descripcion = $args['descripcion'] ?? '';
        $this->habitaciones = $args['habitaciones'] ?? '';
        $this->wc = $args['wc'] ?? '';
        $this->estacionamiento = $args['estacionamiento'] ?? '';
        $this->creado = date('Y/m/d');
        $this->vendedores_id = $args['vendedores_id'] ?? 1;
    }

    public function guardar() {

        $atributos = $this->sanitizarAtributos();

        $string = join(', ', array_values($atributos));

        

        // Columnas => claves del array
        $columnas = join(', ', array_keys($atributos));

        // Valores => tomar los valores, unirlos y envolverlos entre comillas
        $valores = join("', '", array_values($atributos));

        // Construir query correctamente
        $query = "INSERT INTO propiedades ($columnas) VALUES ('$valores')";

        // Ejecutar
        $resultado = self::$db->query($query);
        // debuguear($query);        // Muestra el query generado para comprobar
        // debuguear($resultado);
        return $resultado;
    }

    public function atributos() {
        $atributos = [];
        foreach(self::$columnasDB as $columna) {
            if($columna === 'id') continue;
            $atributos[$columna] = $this->$columna;
        }
        return $atributos;
    }

    public function sanitizarAtributos(){
        $atributos = $this->atributos();
        $sanitizado = [];

        foreach ($atributos as $key => $value) {
            if (is_array($value)) {
                $value = '';
            }
            $sanitizado[$key] = self::$db->real_escape_string((string) $value);
        }

        return $sanitizado;
    }
   
    // Validación
    public static function getErrores() {
        return self::$errores;
    }

    public function validar() {
        self::$errores = [];

        if (!$this->titulo) {
            self::$errores[] = "Debes añadir un titulo";
        }

        if ($this->precio === '' || $this->precio === null) {
            self::$errores[] = "El precio es obligatorio";
        }

        if (strlen($this->descripcion) < 50) {
            self::$errores[] = "La descripción es obligatoria, al menos 50 caracteres";
        }

        if (!$this->habitaciones) {
            self::$errores[] = "El número de habitaciones es obligatorio";
        }

        if (!$this->wc) {
            self::$errores[] = "El número de baños es obligatorio";
        }

        if (!$this->estacionamiento) {
            self::$errores[] = "El número de estacionamientos es obligatorio";
        }

        if (!$this->vendedores_id) {
            self::$errores[] = "Elige un vendedor";
        }

        // Validar imagen: array = $_FILES (crear/actualizar con archivo)
        if (is_array($this->imagen)) {
            $error = $this->imagen['error'] ?? UPLOAD_ERR_NO_FILE;
            if ($error === UPLOAD_ERR_NO_FILE) {
                self::$errores[] = 'La Imagen es obligatoria';
            } elseif ($error !== UPLOAD_ERR_OK) {
                self::$errores[] = match ($error) {
                    UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'La imagen es muy pesada (máximo 1MB)',
                    default => 'Error al subir la imagen',
                };
            } elseif (empty($this->imagen['tmp_name']) || !is_uploaded_file($this->imagen['tmp_name'])) {
                self::$errores[] = 'Error al subir la imagen';
            } elseif (($this->imagen['size'] ?? 0) > 1000 * 1000) {
                self::$errores[] = 'La imagen es muy pesada, debe pesar menos de 1MB';
            }
        } elseif (empty($this->imagen)) {
            self::$errores[] = 'La Imagen es obligatoria';
        }

        return self::$errores;
    }
    
    // Lista todas las propiedades
    public static function all() {
        $query = "SELECT * FROM propiedades";
        $resultado = self::consultarSQL($query);

        return $resultado;
    }

    // Buscar una propiedad por su id

    public static function find($id) {
        $query = "SELECT * FROM propiedades WHERE id = {$id}";

        $resultado = self::consultarSQL($query);

        return array_shift ($resultado );

    }

    public static function consultarSQL($query) {
        // Consultar la base de datos
        $resultado = self::$db->query($query);
        
        // Iterar los resultados
        $array = [];
        while ($registro = $resultado->fetch_assoc()) {
            $array[] = self::crearObjeto($registro);
        }
       
        // liberar la memoria
        $resultado->free();

        // Retornar los resultados
        return $array;
    }

    public static function crearObjeto($registro) {
        $objeto = new self();
        foreach ($registro as $key => $value) {
            if( property_exists($objeto, $key)) {
                $objeto->$key = $value;
            }
        }
        return $objeto;
    }

    // Sincronizar el objeto en memoria con los cambios realizados por el usuario
    public function sincronizar($args = []) {
        foreach($args as $key => $value) {
            if(property_exists($this, $key) && is_null($value)) {
                $this->$key = $value;
            }
        }
    }
}




?>
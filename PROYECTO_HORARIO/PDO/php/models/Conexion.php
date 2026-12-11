<?php

    require_once RUTA_TRABAJO.'configdb.php';

    class Conexion {

        protected $conexion;

        public function __construct(){
            $dsn = "mysql:host=".SERVIDOR.";dbname=".BBDD.";charset=utf8mb4"; //Construye el DSN (Data Source Name), la cadena de conexión para PDO
            $this->conexion = new PDO($dsn, USUARIO, PASSWORD); //Crea el objeto PDO (PHP Data Objects) que representa la conexión a la BD
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //Configura el modo de errores de PDO
        }

        /*
        mysql: → indica que el driver es MySQL

        host= + SERVIDOR → servidor de la BD (constante definida en algún config)

        dbname= + BBDD → nombre de la base de datos (constante)

        charset=utf8mb4 → codificación de caracteres (soporta emojis y caracteres Unicode completos)
        */

        /*
        PDO::ATTR_ERRMODE → atributo que controla cómo manejar errores

        PDO::ERRMODE_EXCEPTION → lanza una excepción (PDOException) cuando ocurre un error SQL
        */

        //metodos para las transacciones

        public function empezarTransaccion(){ return $this->conexion->beginTransaction(); }

        public function confirmarTransaccion(){ return $this->conexion->commit(); }

        public function deshacerTransaccion(){ return $this->conexion->rollBack(); }

        protected function ejecutar($sql, $params = []){
            try{

                if(!empty($params)){
                    $resultado = $this->conexion->prepare($sql);
                    $resultado->execute($params);
                }

                else $resultado = $this->conexion->query($sql);
                
                return [
                    'ok' => true,
                    'error' => '',
                    'codigo' => 0,
                    'resultado' => $resultado,
                ];

            }catch(PDOException $e){
                return [
                    'ok' => false,
                    'error' => $e->getMessage(),
                    'codigo' => $e->errorInfo[1] ?? $e->getCode(),
                    'resultado' => null,
                ];
            }
        }

        protected function fetchTodo($sql, $params = []){

            $res = $this->ejecutar($sql, $params);

            if(!$res['ok']) return [];

            $lista = [];

            while($fila = $res['resultado']->fetch(PDO::FETCH_ASSOC)){
                $lista[] = $fila;
            }

            return $lista;
        }

        protected function fetchUno($sql, $params = []){

            $res = $this->ejecutar($sql, $params);

            if(!$res['ok']) return null;

            $fila = $res['resultado']->fetch(PDO::FETCH_ASSOC);

            if($fila === false) return null;

            return $fila;
        }

        protected function existe($sql, $params = []){

            $res = $this->ejecutar($sql, $params);

            if(!$res['ok']) return false;

            $fila = $res['resultado']->fetch(PDO::FETCH_ASSOC);
            
            return $fila !== false;
        }
    }
?>
<?php

    class Modulo extends Conexion {

        private $id;
        private $codigo;
        private $nombre;

        public function __construct($id = null, $codigo = null, $nombre = null){
            parent::__construct();
            $this->id = $id;
            $this->codigo = $codigo;
            $this->nombre = $nombre;
        }

        //---------------------------------------------------------------------------------------------------
        
        public function getId() {return $this->id;}
        public function getCodigo() {return $this->codigo;}
        public function getNombre() {return $this->nombre;}

        public function setId($id): void {$this->id = $id;}
        public function setCodigo($codigo): void {$this->codigo = $codigo;}
        public function setNombre($nombre): void {$this->nombre = $nombre;}

        //---------------------------------------------------------------------------------------------------

        public function anadir(){
            $sql = "INSERT INTO modulos (codigo, nombre) VALUES (?, ?)";
            return $this->ejecutar($sql, [$this->codigo, $this->nombre]);
        }

        public function modificar(){
            if (empty($this->id)) return false;

            $sql = "UPDATE modulos 
                    SET codigo = ?, nombre = ? 
                    WHERE id = ?";

            return $this->ejecutar($sql, [$this->codigo, $this->nombre, $this->id]);
        }

        public function estaEnHorario($id){
            $sql = "SELECT * FROM horario WHERE idModulo = ?";
            return $this->existe($sql, [$id]);
        }
	
        public function eliminar(){
            if (empty($this->id)) return false;
            $sql = "DELETE FROM modulos WHERE id = ?";
            return $this->ejecutar($sql, [$this->id]);
        }

        //---------------------------------------------------------------------------------------------------

        public function todas(){
            $sql = "SELECT * FROM modulos";
            return $this->fetchTodo($sql);
        }

        public function obtener($id){
            $sql = "SELECT * FROM modulos WHERE id = ?";           
            return $this->fetchUno($sql, [$id]);
        }

        public function modulosGrupo($id){

            $sql = "SELECT DISTINCT m.id, m.codigo, m.nombre, m.horas 
                    FROM modulos m
                    INNER JOIN imparte i ON i.idModulo = m.id 
                    WHERE i.idGrupo = ?";

            return $this->fetchTodo($sql, [$id]);

        }

    }

?>
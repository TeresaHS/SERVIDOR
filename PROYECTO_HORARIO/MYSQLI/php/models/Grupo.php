<?php

    class Grupo extends Conexion {

        private $id;
        private $codigo;
        private $nombre;

        public function __construct($id = null, $codigo = null, $nombre = null) {
            parent::__construct();
            $this->id = $id;
            $this->codigo = $codigo;
            $this->nombre = $nombre;
        }

        //---------------------------------------------------------------------------------------------------

        public function getId() {return $this->id;}
        public function getCodigo() {return $this->codigo;}
        public function getNombre() {return $this->nombre;}

        public function setId( $id): void {$this->id = $id;}
        public function setCodigo( $codigo): void {$this->codigo = $codigo;}
        public function setNombre( $nombre): void {$this->nombre = $nombre;}

        //---------------------------------------------------------------------------------------------------

        public function anadir(){
            $sql = "INSERT INTO grupos (codigo, nombre) VALUES (?, ?)";
            return $this->ejecutar($sql, [$this->codigo, $this->nombre]);
        }

        public function modificar(){
            if (empty($this->id)) return false;

            $sql = "UPDATE grupos 
                    SET codigo = ?, nombre = ? 
                    WHERE id = ?";

            return $this->ejecutar($sql, [$this->codigo, $this->nombre, $this->id]);
        }
	
        public function eliminar(){
            if (empty($this->id)) return false;

            $sql = "DELETE FROM grupos WHERE id = ?";
            return $this->ejecutar($sql, [$this->id]);
        }

        //---------------------------------------------------------------------------------------------------

        public function todas(){
            $sql = "SELECT * FROM grupos";
            return $this->fetchTodo($sql);
        }

        public function obtener($id){
            $sql = "SELECT * FROM grupos WHERE id = ?";
            return $this->fetchUno($sql, [$id]);
        }

        public function tieneHorario($id){
            $sql = "SELECT * FROM horario WHERE idGrupo = ?";
            return $this->existe($sql, [$id]);
        }
    }

?>
<?php

    class Hora extends Conexion {

        private $id;
        private $hora;

        public function __construct($id = null, $hora = null){
            parent::__construct();
            $this->id = $id;
            $this->hora = $hora;
        }

        //---------------------------------------------------------------------------------------------------

        public function getId() {return $this->id;}
        public function getHora() {return $this->hora;}

        public function setId( $id): void {$this->id = $id;}
        public function setHora( $hora): void {$this->hora = $hora;}

        //---------------------------------------------------------------------------------------------------

        public function anadir(){

            $sql = "INSERT INTO horas (hora) VALUES (?)";
            return $this->ejecutar($sql, [$this->hora]);

        }

        public function modificar(){
            
            if (empty($this->id)) return false;

            $sql = "UPDATE horas 
                    SET hora = ?
                    WHERE id = ?";

            return $this->ejecutar($sql, [$this->hora, $this->id]);
        }
	
        public function eliminar(){
            if (empty($this->id)) return false;
            $sql = "DELETE FROM horas WHERE id = ?";
            return $this->ejecutar($sql, [$this->id]);
        }

        //---------------------------------------------------------------------------------------------------

        public function todas(){
            $sql = "SELECT * FROM horas";
            return $this->fetchTodo($sql);
        }

        public function obtener($id){
            $sql = "SELECT * FROM horas WHERE id = ?";
            return $this->fetchUno($sql, [$id]);
        }
    }

?>
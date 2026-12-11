<?php

    class Profesor extends Conexion {

        private $id;
        private $nombre;
        private $login;

        public function __construct($id = null, $nombre = null, $login = null){
            parent::__construct();
            $this->id = $id;
            $this->nombre = $nombre;
            $this->login = $login;
        }

        //---------------------------------------------------------------------------------------------------

        public function getId() {return $this->id;}
        public function getNombre() {return $this->nombre;}
        public function getLogin() {return $this->login;}

        public function setId( $id): void {$this->id = $id;}
        public function setNombre( $nombre): void {$this->nombre = $nombre;}
        public function setLogin( $login): void {$this->login = $login;}

        //---------------------------------------------------------------------------------------------------

        public function anadir(){
            $sql = "INSERT INTO profesores (nombre, login) VALUES (?, ?)";
            return $this->ejecutar($sql, [$this->nombre, $this->login]);
        }

        public function modificar(){
            if (empty($this->id)) return false;

            $sql = "UPDATE profesores 
                    SET nombre = ?, login = ? 
                    WHERE id = ?";

            return $this->ejecutar($sql, [$this->nombre, $this->login, $this->id]);
        }
	
        public function eliminar(){
            if (empty($this->id)) return false;
            $sql = "DELETE FROM profesores WHERE id = ?";
            return $this->ejecutar($sql, [$this->id]);
        }

        //---------------------------------------------------------------------------------------------------

        public function todas(){
            $sql = "SELECT * FROM profesores";
            return $this->fetchTodo($sql);
        }

        public function obtener($id){
            $sql = "SELECT * FROM profesores WHERE id = ?";
            return $this->fetchUno($sql, [$id]);
        }

        public function porModuloGrupo($idModulo, $idGrupo){
            $sql = "SELECT p.id, p.nombre, p.login
                    FROM imparte i
                    INNER JOIN profesores p ON p.id = i.idProfesor
                    WHERE i.idModulo = ? AND i.idGrupo = ?";
            
            return $this->fetchTodo($sql, [$idModulo, $idGrupo]);
        }

    }

?>
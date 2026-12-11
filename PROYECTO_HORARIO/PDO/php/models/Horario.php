<?php

    class Horario extends Conexion {

        private $id;
        private $dia; // 'L','M','X','J','V'
        private $idGrupo;
        private $idModulo;
        private $idProfesor;
        private $idHora;

        public function __construct($id = null, $dia = null, $idGrupo = null, $idModulo = null, $idProfesor = null, $idHora = null){
            parent::__construct();
            $this->id = $id;
            $this->dia = $dia;
            $this->idGrupo = $idGrupo;
            $this->idModulo = $idModulo;
            $this->idProfesor = $idProfesor;
            $this->idHora = $idHora;
        }

        //---------------------------------------------------------------------------------------------------

        public function getId() {return $this->id;}
        public function getDia() {return $this->dia;}
        public function getIdGrupo() {return $this->idGrupo;}
        public function getIdModulo() {return $this->idModulo;}
        public function getIdProfesor() {return $this->idProfesor;}
        public function getIdHora() {return $this->idHora;}

        public function setId( $id): void {$this->id = $id;}
        public function setDia( $dia): void {$this->dia = $dia;}
        public function setIdGrupo( $idGrupo): void {$this->idGrupo = $idGrupo;}
        public function setIdModulo( $idModulo): void {$this->idModulo = $idModulo;}
        public function setIdProfesor( $idProfesor): void {$this->idProfesor = $idProfesor;}
        public function setIdHora( $idHora): void {$this->idHora = $idHora;}

        //---------------------------------------------------------------------------------------------------

        public function anadir(){
            $sql = "INSERT INTO horario (dia, idGrupo, idModulo, idProfesor, idHora) VALUES (?, ?, ?, ?, ?)";   
            return $this->ejecutar($sql, [$this->dia, $this->idGrupo, $this->idModulo, $this->idProfesor, $this->idHora]);
        }

        public function modificar(){
            
            if (empty($this->id)) return false;

            $sql = "UPDATE horario 
                    SET dia = ?, idGrupo = ?, idModulo = ?, idProfesor = ?, idHora = ? 
                    WHERE id = ?";

            return $this->ejecutar($sql, [$this->dia, $this->idGrupo, $this->idModulo, $this->idProfesor, $this->idHora, $this->id]);
        }
	
        public function eliminar(){
            if (empty($this->id)) return false;

            $sql = "DELETE FROM horario WHERE id = ?";
            return $this->ejecutar($sql, [$this->id]);
        }

        //---------------------------------------------------------------------------------------------------

        public function todas(){
            $sql = "SELECT * FROM horario";
            return $this->fetchTodo($sql);
        }

        public function obtener($id){
            $sql = "SELECT * FROM horario WHERE id = ?";      
            return $this->fetchUno($sql, [$id]);
        }

        public function porGrupo($idGrupo){

            $sql = "SELECT h.id, h.dia, h.idGrupo, h.idModulo, h.idProfesor, h.idHora,
                           m.codigo AS codigoModulo, m.nombre AS nombreModulo,
                           p.nombre AS nombreProfesor
                    FROM horario h
                    INNER JOIN modulos m ON m.id = h.idModulo
                    INNER JOIN profesores p ON p.id  = h.idProfesor
                    WHERE h.idGrupo = ?";

            $lista = [];

            $res = $this->ejecutar($sql, [$idGrupo]);
            if(!$res['ok']) return $lista;

            while($fila = $res['resultado']->fetch(PDO::FETCH_ASSOC)){
                $lista[$fila['idHora']][$fila['dia']] = $fila;
            }

            return $lista;
        }

    }

?>
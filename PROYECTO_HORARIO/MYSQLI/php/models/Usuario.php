<?php

    class Usuario extends Conexion {

        private $idUsuario;
        private $correo;
        private $password;
        private $rol;

        public function __construct($idUsuario = null, $correo = null, $password = null, $rol = null){
            parent::__construct();
            $this->idUsuario = $idUsuario;
            $this->correo = $correo;
            $this->password = $password;
            $this->rol = $rol;
        }

        public function login($correo, $password){
            $sql = "SELECT * FROM usuarios WHERE correo = ? AND password = ?";
            return $this->fetchUno($sql, [$correo, $password]);
        }
    }

?>
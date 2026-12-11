
<?php

    session_start(); //comienzo la sesion
    
    require_once './config.php';

    $controlador = $_GET['controlador'] ?? CONTROLADOR_POR_DEFECTO; //pregunto que controlador quiero, default traigo de config
    $metodo = $_GET['metodo'] ?? METODO_POR_DEFECTO; //pregunto que metodo quiero, default traigo de config
    
    if($controlador !== 'C_login'){ //si el controlador no es el de sesion
        if(!isset($_SESSION['correo'])){ //si no hay una sesion creada manda a iniciar sesion
            header('Location: '.RUTA_TRABAJO.'index.php?controlador=C_login&metodo=mostrarLogin');
            exit;
        }
    }

    //control de acceso por rol
    if(isset($_SESSION['rol']) && $_SESSION['rol'] === 'p'){
        $permitidos = [
            'C_inicio' => ['inicio'],
            'C_horario' => ['listarGrupos', 'verHorario'],
            'C_login' => ['cerrarSesion'],
        ];

        $permitido = false;
        if(isset($permitidos[$controlador]) && in_array($metodo, $permitidos[$controlador])){
            $permitido = true;
        }

        if(!$permitido){
            header('Location: '.RUTA_TRABAJO.'index.php?controlador=C_horario&metodo=listarGrupos');
            exit;
        }
    }


    $ruta = RUTA_TRABAJO.RUTA_CONTROLADOR.$controlador.'.php'; //guardo el controlador elegido

    if (!file_exists($ruta)) { //compruebo que existe ese archivo
        http_response_code(404);
        echo 'Controlador no encontrado';
        exit;
    }

    require $ruta; //traigo el controlador elegido

    $objControlador = new $controlador(); //instancio controlador

    if(!method_exists($objControlador, $metodo)){
        http_response_code(404);
        echo 'Método no encontrado';
        exit;
    }

    $datos = $objControlador->$metodo(); //llamo el metodo elegido

    if($objControlador->vista === null){
        http_response_code(500);
        echo 'El controlador no ha definido una vista';
        exit;
    }
    require $objControlador->vista; //llamo vista correspondiente
    
?>

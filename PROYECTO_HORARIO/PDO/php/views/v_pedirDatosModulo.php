<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HORARIO - Pedir Datos Modulo</title>
     
    <link rel="stylesheet" href="<?= RUTA_TRABAJO.RUTA_VISTA.'css/index.css'?>"/>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="<?= RUTA_TRABAJO.'index.php?controlador=C_inicio&metodo=inicio'?>">Inicio</a></li>
                <li><a href="<?= RUTA_TRABAJO.'index.php?controlador=C_horario&metodo=listarGrupos'?>">Grupos</a></li>
                <?php if($_SESSION['rol'] === 'a'){ ?>
                    <li id="indiceActivo"><a href="<?= RUTA_TRABAJO.'index.php?controlador=C_modulo&metodo=listarModulos'?>">Modulos</a></li>
                <?php } ?>
                <li><a href="<?= RUTA_TRABAJO.'index.php?controlador=C_login&metodo=cerrarSesion'?>">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <a id="volver" href="<?= RUTA_TRABAJO.'index.php?controlador=C_modulo&metodo=listarModulos'?>"><p>< Volver</p></a>
        <h1>ALTA MODULO</h1>
        <form id="formAlta" method="POST" action="<?= RUTA_TRABAJO.'index.php?controlador=C_modulo&metodo=altaModulo'?>">
            <label for="codigo">Código:</label>
            <input type="text" id="codigo" name="codigo"/>
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre"/>
            <input type="submit" value="Guardar"/>
        </form>
    </main>
    <footer>
        <small>El formulario se muestra vacío para rellenarlo con datos y dar de alta</small>
    </footer>
</body>
</html>
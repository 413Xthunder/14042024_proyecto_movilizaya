<?php

// CONFIGURACIÓN
include 'config.php';

// CONTROLADOR DE LA PLANTILLA
include_once 'controllers/TemplateController.php';

// CONTROLADOR QUE MANEJA LOS ERRORES DEL SERVIDOR
include_once 'controllers/ErrorController.php';

// $errorController = new ErrorController();

    //CONEXIÓN
    include_once 'models/ConexionModel.php';

    //CLASES DE METODOS GENERALES
    include_once 'models/TablaModel.php';

    // MODELOS
    include_once 'models/UsuarioModel.php';
    include_once 'models/PaginacionModel.php';
    include_once 'models/VehiculoModel.php';
    include_once 'models/EspecificacionModel.php';
    include_once 'models/PublicacionModel.php';
    include_once 'models/ReservaModel.php';
        include_once 'models/MensajeModel.php';

    // CONTROLADORES
    include_once 'controllers/UsuarioController.php';
    include_once 'controllers/PaginacionController.php';
    include_once 'controllers/ArchivoController.php';
    include_once 'controllers/VehiculoController.php';
    include_once 'controllers/EspecificacionController.php';
    include_once 'controllers/PublicacionController.php';
    include_once 'controllers/ReservaController.php';
        include_once 'controllers/MensajeController.php';

    $template = new TemplateController;
    return $template->ctrGoTemplate();

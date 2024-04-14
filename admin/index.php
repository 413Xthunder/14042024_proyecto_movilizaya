<?php

    // CONFIGURACIÓN
    include 'config.php';

    //CONEXIÓN
    include_once 'models/ConexionModel.php';

    //CLASES DE METODOS GENERALES
    include_once 'models/TablaModel.php';

    // MODELOS
    include_once 'models/UsuarioModel.php';
    include_once 'models/PaginacionModel.php';

    // CONTROLADORES
    include_once 'controllers/UsuarioController.php';
    include_once 'controllers/PaginacionController.php';
    include_once 'controllers/TemplateController.php';
    include_once 'controllers/ArchivoController.php';

    $template = new TemplateController;
    $template->ctrGoTemplate();
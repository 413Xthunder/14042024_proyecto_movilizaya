<?php

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    if (isset($_POST['rol'])) {
        $_SESSION['rol'] = $_POST['rol'];
    }
}
elseif ($_SERVER['REQUEST_METHOD'] == "GET") {

    if (isset($_GET['cerrar_sesion'])) {

        echo "AAAA";

    }

}


// var_dump($_POST);
// var_dump($_SESSION);

// dc($grafica_usuarios_activos);

if (isset($_SESSION['rol']) && $_SESSION['rol'] == "conductor") {

    $especificaciones = new EspecificacionController();

    $especificacion = $especificaciones->ctrAll();

    // dc($especificacion);

    TemplateController::ctrIncludeSelfPartial(__FILE__ . "-conductor", compact('especificacion'));

} elseif (isset($_SESSION['rol']) && $_SESSION['rol'] == "cliente") {
    TemplateController::ctrIncludeSelfPartial(__FILE__ . "-cliente");
} else {
    // Incluyo la plantilla del fichero y le paso las variables
    TemplateController::ctrIncludeSelfPartial(__FILE__);
}

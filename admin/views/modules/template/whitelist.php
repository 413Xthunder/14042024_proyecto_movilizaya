<?php

if (isset($_SESSION['admin']) && $_SESSION['admin'] == 0) {


    if (isset($_GET['module'])) {

        $archivos = scandir(PUBLIC_PAGES); //Cuidado porque devuelve los ficheros con sus extensiones y los directorios
        $paginas = array(); //Este array contendrá las páginas cargables

        foreach ($archivos as $archivo) {

            if (is_file(PUBLIC_PAGES . "/" . $archivo)) { // En este if se filtran los archivos que no sean ficheros

                $paginas[] = substr($archivo, 0, -4); //Meto solo los ficheros quitandole la extensión (Lo preparo antes de armacenarlo en el array).

            }
        }

        if (in_array($_GET['module'], $paginas)) { //Miro si lo que me ha llegado por $_GET está en el array de páginas (que son los ficheros permitidos)

            $modulo = $_GET['module'];
        } else { //Si lo que me ha llegado no coincide con ninguna página...

            ErrorController::ctrManejarError404();
        }
    } else { //Si no me ha llegado el $_GET['module']...

        $modulo = 'inicio';
    }
}
else {

    $modulo = 'login';

}
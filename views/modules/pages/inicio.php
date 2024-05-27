<?php


# HACER QUE CADA USUARIO VEA LOS MENSAJES QUE NO HA VISTO (TANTO EN CLEINTE COMO EN CONDUCTOR)
# QUE UN USUARIO ESTUDIANTE PAGUE UN 10% - 15% MENOS O ALGO.
# NIVELES DE CONDUCTORES
# LOS COMENTARIOS DE LOS CLIENTES PARA LOS CONDUCTORES
# LOS COMENTARIOS DE LOS CONDUCTORES PARA LOS CONDUCTORES
# PENALIZACIÓN POR CANCELAR UNA CITA EN MENOS DE 24 HORAS
# CARNET VIRTUAL CON EL QR
# CONTRATAR SEMANALMENTE (NO CREO QUE PUEDA HACERLO A TIEMPO, YA VERÉ) 
# REGALOS (NO CREO QUE DE TIEMPO, YA VERÉ)


if ($_SERVER['REQUEST_METHOD'] == "POST") {

    if (isset($_POST['rol'])) {
        $_SESSION['rol'] = $_POST['rol'];
    }
}


// var_dump($_POST);
// var_dump($_SESSION);

// dc($grafica_usuarios_activos);

if (isset($_SESSION['rol']) && $_SESSION['rol'] == "conductor") {

    $vehiculos = new VehiculoController("vehiculos");
    $especificaciones = new EspecificacionController();
    $publicaciones = new PublicacionController();
    $reservas = new ReservaController();

    // SACAR LOS VEHÍCULOS DEL USUARIO...

    $where = [
        'usuario_id' => $_SESSION['usuario_id'],
    ];

    $vehicle = $vehiculos->ctrSelect(
        "vehiculos(id)->especificaciones_vehiculos(vehiculo_id)->especificaciones_vehiculos(especificacion_id)->especificaciones(id)", // Tablas
        ["vehiculos.*", "especificacion_id", "especificacion"], // Campos
        ['vehiculos.usuario_id' => $_SESSION['usuario_id']], // Where
    );

    $aux = [];

    foreach ($vehicle as $vehData) {

        $aux[$vehData->id]['id'] = $vehData->id;
        $aux[$vehData->id]['matricula'] = $vehData->matricula;
        $aux[$vehData->id]['tipo'] = $vehData->tipo;
        $aux[$vehData->id]['descripcion'] = $vehData->descripcion;
        $aux[$vehData->id]['fecha_ultima_revision'] = $vehData->fecha_ultima_revision;
        $aux[$vehData->id]['fecha_matriculacion'] = $vehData->fecha_matriculacion;
        $aux[$vehData->id]['imagen'] = $vehData->imagen;
        $aux[$vehData->id]['especificaciones'][] = $vehData->especificacion;

        if ($vehData->tipo == "Turismo") {

            if ($vehData->fecha_ultima_revision) {

                if ((date('Y-m-d', strtotime('+ 10 years', strtotime($vehData->fecha_matriculacion))) > date('Y-m-d'))) {

                    $aux[$vehData->id]['fecha_estimada_siguiente_revision'] = date('Y-m-d', strtotime('+ 2 years', strtotime($vehData->fecha_ultima_revision)));
                } else {

                    $aux[$vehData->id]['fecha_estimada_siguiente_revision'] = date('Y-m-d', strtotime('+ 1 years', strtotime($vehData->fecha_ultima_revision)));
                }
            } else {

                $aux[$vehData->id]['fecha_estimada_siguiente_revision'] = date('Y-m-d', strtotime('+ 4 years', strtotime($vehData->fecha_matriculacion)));
            }
        } else {

            if ($vehData->fecha_ultima_revision) {

                if ((date('Y-m-d', strtotime('+ 6 years', strtotime($vehData->fecha_matriculacion))) > date('Y-m-d'))) {

                    $aux[$vehData->id]['fecha_estimada_siguiente_revision'] = date('Y-m-d', strtotime('+ 2 years', strtotime($vehData->fecha_ultima_revision)));
                } elseif ((date('Y-m-d', strtotime('+ 10 years', strtotime($vehData->fecha_matriculacion))) > date('Y-m-d'))) {

                    $aux[$vehData->id]['fecha_estimada_siguiente_revision'] = date('Y-m-d', strtotime('+ 1 years', strtotime($vehData->fecha_ultima_revision)));
                } else {

                    $aux[$vehData->id]['fecha_estimada_siguiente_revision'] = date('Y-m-d', strtotime('+ 6 months', strtotime($vehData->fecha_ultima_revision)));
                }
            } else {

                $aux[$vehData->id]['fecha_estimada_siguiente_revision'] = date('Y-m-d', strtotime('+ 2 years', strtotime($vehData->fecha_matriculacion)));
            }
        }
    }

    $vehicle = $aux;

    // ...FIN SACAR LOS VEHÍCULOS DEL USUARIO

    // SACAR TODAS LAS ESPECIFICACIONES...

    $especificacion = $especificaciones->ctrAll();

    // ...FIN SACAR TODAS LAS ESPECIFICACIONES

    // SACAR TODAS LAS PUBLICACIONES DEL USUARIO...

    $select = ["publicaciones.*", "imagen AS vehiculo_imagen", "usuario", "usuarios.id AS usuario_id"];

    $from = "publicaciones(usuario_id)->publicaciones(vehiculo_id)->vehiculos(id)->vehiculos(usuario_id)->usuarios(id)";

    $where = array(
        'publicaciones.usuario_id' => $_SESSION['usuario_id'],
    );

    $posts = $publicaciones->ctrSelect($from, $select, $where);

    // FIN SACAR TODAS LAS PUBLICACIONES DEL USUARIO

    // SACAR TODAS LAS RESERVAS QUE LE HAN HECHO...

    
    $select = ['reservas.*', 'usuario']; 

    $from = 'reservas(usuario_id)->usuarios(id)';

    $where = array(
        'publicacion_id' => ['IN', '(SELECT id FROM publicaciones WHERE usuario_id = '. $_SESSION['usuario_id'] .')'],
        // 'reservas.usuario_id' => $_SESSION['usuario_id'],
    );

    $bookin = $reservas->ctrSelect($from, $select, $where);

    $aux = [];

    foreach ($bookin as $reservation) {

        $aux[$reservation->publicacion_id] = $reservation;

    }

    $bookin = $aux;


    // FIN SACAR TODAS LAS RESERVAS QUE LE HAN HECHO...

    // dc($vehicle);
    // dc($posts);

    TemplateController::ctrIncludeSelfPartial(__FILE__ . "-conductor", compact('especificacion', 'vehicle', 'posts', 'bookin'));
} elseif (isset($_SESSION['rol']) && $_SESSION['rol'] == "cliente") {

    $publicaciones = new PublicacionController();

    // SACAR TODAS LAS PUBLICACIONES DE LOS OTROS USUARIO...

    $select = ["publicaciones.*", "imagen AS vehiculo_imagen", "usuario"];

    $from = "publicaciones(usuario_id)->publicaciones(vehiculo_id)->vehiculos(id)->vehiculos(usuario_id)->usuarios(id)";

    $where = array(
        'publicaciones.usuario_id' => ['!=', $_SESSION['usuario_id']],
        'publicaciones.id' => ['NOT IN', '(SELECT publicacion_id FROM reservas)'],
    );

    $posts = $publicaciones->ctrSelect($from, $select, $where);

    // dd($posts);

    // FIN SACAR TODAS LAS PUBLICACIONES DEL USUARIO

    // SACAR TODAS LAS RESERVAS DEL USUARIO...

    $select = [
        "reservas.id AS reserva_id",
        "numero_personas", 
        "reservas.info_adicional AS info_reserva", 
        "reservas.usuario_id AS usuario_reserva_id",
        "publicaciones.*", 
        "imagen AS vehiculo_imagen", 
        "usuarios.id AS usuario_id",
        "usuario",
    ];

    $from = "reservas(publicacion_id)->publicaciones(id)->publicaciones(vehiculo_id)->vehiculos(id)->vehiculos(usuario_id)->usuarios(id)";

    $where = array(
        'publicaciones.id' => ['IN', '(SELECT publicacion_id FROM reservas)'],
        'reservas.usuario_id' => $_SESSION['usuario_id'],
    );

    $bookin = $publicaciones->ctrSelect($from, $select, $where);

    // dd($bookin);

    // FIN SACAR TODAS LAS RESERVAS DEL USUARIO...


    TemplateController::ctrIncludeSelfPartial(__FILE__ . "-cliente", compact('posts','bookin'));
} else {
    // Incluyo la plantilla del fichero y le paso las variables
    TemplateController::ctrIncludeSelfPartial(__FILE__);
}

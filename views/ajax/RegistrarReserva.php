<?php

header('Content-Type: application/json');

include '../../config.php';
require_once '../../models/ConexionModel.php';
require_once '../../models/TablaModel.php';
require_once '../../models/ReservaModel.php';
require_once '../../controllers/ReservaController.php';

$respuesta = [
    'estado' => true,
    'error' => '',
];

$numero_personas = $_POST['numero_personas'];
$info_adicional = $_POST['info_adicional'];
$usuario_id = $_POST['usuario'];
$publicacion_id = $_POST['publicacion'];

$reservas = new ReservaController();

if ($numero_personas <= 0) {

    $respuesta['estado'] = false;
    $respuesta['error'] = "Formulario inválido";

}
else {

    $where = [
        'publicacion_id' => $publicacion_id,
    ];

    $bookin = $reservas->ctrGetWhere($where);

    if (count($bookin) > 0) {

        $respuesta['estado'] = false;
        $respuesta['error'] = "Lo sentimos, esta publicación ya ha sido reservada por alguien más";

    }
    else {

        $value = [
            'numero_personas' => $numero_personas,
            'info_adicional' => $info_adicional,
            'usuario_id' => $usuario_id,
            'publicacion_id' => $publicacion_id,
        ];
    
        $last_bookin_id = $reservas->ctrInsert($value);

        // Saco los datos necesarios para usarlos en el lado de cliente
        $select = [
            "reservas.id AS reserva_id",
            "numero_personas", 
            "reservas.info_adicional AS info_reserva", 
            "reservas.usuario_id AS usuario_reserva_id",
            "publicaciones.*", 
            "imagen AS vehiculo_imagen", 
            "usuario",
        ];
    
        $from = "reservas(publicacion_id)->publicaciones(id)->publicaciones(vehiculo_id)->vehiculos(id)->vehiculos(usuario_id)->usuarios(id)";
    
        $where = array(
            'reservas.id' => $last_bookin_id,
        );
    
        $bookin = $reservas->ctrSelect($from, $select, $where);

        $respuesta['bookin'] = $bookin;

    }

}

echo json_encode($respuesta);
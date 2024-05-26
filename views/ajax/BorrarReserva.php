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

$reserva_id = $_POST['reserva_id'];

$bookin = new ReservaController();

$where = [
    'id' => $reserva_id,
];

$bookin_delete = $bookin->ctrDestroy($where);

if (!$bookin_delete) {

    $respuesta['estado'] = false;
    $respuesta['error'] = 'No se pudo cancelar la reserva';
}

echo json_encode($respuesta);
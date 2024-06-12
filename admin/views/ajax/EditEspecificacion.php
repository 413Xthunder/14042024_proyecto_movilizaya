<?php

header('Content-Type: application/json');

include '../../config.php';
require_once '../../models/ConexionModel.php';
require_once '../../models/TablaModel.php';
require_once '../../models/EspecificacionModel.php';
require_once '../../controllers/EspecificacionController.php';

$respuesta = [
    'state' => true,
    'error' => "", 
];

$id = $_POST['id'];
$especificacion = $_POST['especificacion'];

$especificaciones = new EspecificacionController();

$set = [
    'especificacion' => $especificacion,
];

$where = [
    'id' => $id
];

$especifications = $especificaciones->ctrUpdate($set, $where);

if ($especificacion === false) {
    $respuesta['state'] = false;
    $respuesta['error'] = "No se pudo actualizar la especificación";
}

echo json_encode($respuesta);
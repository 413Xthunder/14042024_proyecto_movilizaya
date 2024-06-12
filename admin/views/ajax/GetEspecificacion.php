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

$especificaciones = new EspecificacionController();

$where = [
    'id' => $id
];

$especifications = $especificaciones->ctrGetWhere($where);

$respuesta['especifications'] = $especifications[0];

echo json_encode($respuesta);
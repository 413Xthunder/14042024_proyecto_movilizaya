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

$especificacion = $_POST['especificacion'];

$especificaciones = new EspecificacionController();

$value = [
    'especificacion' => $especificacion,
];

$last_insert_especifications = $especificaciones->ctrInsert($value);

if ($last_insert_especifications === false) {
    $respuesta['state'] = false;
    $respuesta['error'] = "No se pudo insertar la especificación";
}

$select = ['especificaciones.*', 'COUNT(especificaciones_vehiculos.especificacion_id) AS numero_asignado'];
$from = 'especificaciones(id)->especificaciones_vehiculos(especificacion_id)';
$where = null;
$groupBy = ['id', 'especificacion'];

$especifications = $especificaciones->ctrSelect($select, $from, $where, $groupBy);

$respuesta['especifications'] = $especifications;

echo json_encode($respuesta);
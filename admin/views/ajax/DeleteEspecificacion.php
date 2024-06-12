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

$select = ['especificaciones.*', 'COUNT(especificaciones_vehiculos.especificacion_id) AS numero_asignado'];
$from = 'especificaciones(id)->especificaciones_vehiculos(especificacion_id)';
$where = ['id' => $id];
$groupBy = ['id', 'especificacion'];

$especifications = $especificaciones->ctrSelect($select, $from, $where, $groupBy)[0];

if ($especifications->numero_asignado > 0) {

    $respuesta['state'] = false;
    $respuesta['error'] = "Actualmente la especificación está siendo usada para " . $especifications->numero_asignado . " vehículo/s; por lo tanto no se puede borrar";

} else {

    $where = [
        'id' => $id,
    ];

    $deleted = $especificaciones->ctrDestroy($where);

    if ($deleted === false) {
        $respuesta['state'] = false;
        $respuesta['error'] = "No se pudo borrar la especificación";
    }

    $select = ['especificaciones.*', 'COUNT(especificaciones_vehiculos.especificacion_id) AS numero_asignado'];
    $from = 'especificaciones(id)->especificaciones_vehiculos(especificacion_id)';
    $where = null;
    $groupBy = ['id', 'especificacion'];

    $especifications = $especificaciones->ctrSelect($select, $from, $where, $groupBy);

    $respuesta['especifications'] = $especifications;
}

echo json_encode($respuesta);

<?php
header('Content-Type: application/json');

include '../../config.php';
require_once '../../models/ConexionModel.php';
require_once '../../models/TablaModel.php';
require_once '../../models/VehiculoModel.php';
require_once '../../controllers/VehiculoController.php';
require_once '../../controllers/ArchivoController.php';



$respuesta = [
    'estado' => true,
    'error' => '',
];

$vehiculos = new VehiculoController();
$archivo = new ArchivoController();

$vehiculo_id = $_POST['vehiculo_id'];

$where = array(
    'id' => $vehiculo_id,
);

$vehicle = $vehiculos->ctrGetWhere($vehiculo_id)[0];

$borrado_archivo = $archivo->borrar("../img/vehiculos/" . $vehicle->imagen, true);

if (!$borrado_archivo[0]) {

    $respuesta['estado'] = false;
    $respuesta['error'] = $borrado_archivo[1];
} else {

    $destroy = $vehiculos->ctrDestroy($where);

    if (!$destroy) {

        $respuesta['estado'] = false;
        $respuesta['error'] = 'No se pudo borrar el vehículo';
    }
}

echo json_encode(array("respuesta" => $respuesta));

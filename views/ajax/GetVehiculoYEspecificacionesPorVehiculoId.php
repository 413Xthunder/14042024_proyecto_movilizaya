<?php
header('Content-Type: application/json');

include '../../config.php';
require_once '../../models/ConexionModel.php';
require_once '../../models/TablaModel.php';
require_once '../../models/VehiculoModel.php';
require_once '../../controllers/VehiculoController.php';
// require_once '../../controllers/ArchivoController.php';
require_once '../../models/EspecificacionModel.php';
require_once '../../controllers/EspecificacionController.php';



$respuesta = [
    'estado' => true,
    'error' => '',
];

$vehiculos = new VehiculoController();

$vehiculo_id = $_POST['vehiculo_id'];

$vehicle = $vehiculos->ctrSelect(
    "vehiculos(id)->especificaciones_vehiculos(vehiculo_id)->especificaciones_vehiculos(especificacion_id)->especificaciones(id)", //Tablas
    ["vehiculos.*", "especificacion_id", "especificacion"], // Campos
    ['vehiculo_id' => $vehiculo_id] // Where
);

$aux = [];

foreach ($vehicle as $vehData) {

    $aux[$vehData->id]['id'] = $vehData->id;
    $aux[$vehData->id]['matricula'] = $vehData->matricula;
    $aux[$vehData->id]['tipo'] = $vehData->tipo;
    $aux[$vehData->id]['descripcion'] = $vehData->descripcion;
    $aux[$vehData->id]['fecha_ultima_revision'] = $vehData->fecha_ultima_revision;
    $aux[$vehData->id]['fecha_matriculacion'] = $vehData->fecha_matriculacion;
    $aux[$vehData->id]['imagen'] = $vehData->imagen; // nombre base de la imagen
    $aux[$vehData->id]['nombre_imagen'] = substr($vehData->imagen, strpos($vehData->imagen,'_') + 1); // nombre original de la imagen (sin el uniqid)
    $aux[$vehData->id]['tamaño_imagen'] = filesize("../img/vehiculos/" . $vehData->imagen) / (1024 * 1024); // Tamño en Mb de la imagen
    $aux[$vehData->id]['especificaciones'][] = $vehData->especificacion_id;

}

$respuesta['data'] = $aux;

echo json_encode(array("respuesta" => $respuesta));

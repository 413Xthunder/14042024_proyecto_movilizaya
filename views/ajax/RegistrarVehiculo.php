<?php
header('Content-Type: application/json');

include '../../config.php';
require_once '../../models/ConexionModel.php';
require_once '../../models/TablaModel.php';
require_once '../../models/VehiculoModel.php';
require_once '../../controllers/VehiculoController.php';
require_once '../../controllers/ArchivoController.php';
require_once '../../models/EspecificacionModel.php';
require_once '../../controllers/EspecificacionController.php';



$respuesta = [
    'estado' => true,
    'error' => '',
];

$vehiculos = new VehiculoController();

$matricula = $_POST['matricula'];
$tipo = $_POST['tipo'];
$descripcion = $_POST['descripcion'];
$fecha_ultima_revision = (isset($_POST['fecha_ultima_revision'])) ? $_POST['fecha_ultima_revision'] : null;
$fecha_matriculacion = $_POST['fecha_matriculacion'];
$especificaciones = explode(',',$_POST['especificaciones']);
// Obtengo la imagen
$imagen = $_FILES['imagen'];


if (isset($_POST['fecha_ultima_revision']) && (($tipo == "Turismo" && strtotime("+ 4 years", strtotime($fecha_matriculacion)) > strtotime($fecha_ultima_revision)) || ($tipo == "Mixto adaptable" && strtotime("+ 2 years", strtotime($fecha_matriculacion)) > strtotime($fecha_ultima_revision)))) {

    $respuesta['estado'] = false;
    $respuesta['error'] = "Algo está equivocado en la fecha de matriculación o en la fecha de la última ITV, ";

    if ($tipo == "Turismo") {
        $respuesta['error'] .= "Un turismo debe tener al menos 4 años de diferencia entre fechas";
    } else {
        $respuesta['error'] .= "Un mixto adaptable debe tener al menos 2 años de diferencia entre fechas";
    }
} else {

    $where = array(
        'matricula' => $matricula,
    );

    $vehicle = $vehiculos->ctrGetWhere($where);

    if (count($vehicle) > 0) {

        $respuesta['estado'] = false;
        $respuesta['error'] = 'Las siguientes credenciales ya está registradas: matrícula';
    } else {


        $archivo = new ArchivoController('imagen');
        $nombre_archivo = uniqid() . "_" . $archivo->getNombreOriginal();
        $respuesta['requeridos']['nombre_archivo'] = $nombre_archivo;

        $mover_archivo = $archivo->mover('../img/vehiculos', $nombre_archivo, true);

        if (!$mover_archivo[0]) {
            $respuesta['estado'] = false;
            $respuesta['error'] = $mover_archivo[1];
        } else {

            $value = array(
                "matricula" => $matricula,
                "tipo" => $tipo,
                "descripcion" => $descripcion,
                "fecha_ultima_revision" => $fecha_ultima_revision,
                "fecha_matriculacion" => $fecha_matriculacion,
                "imagen" => $nombre_archivo,
                'usuario_id' => $_SESSION['usuario_id'],
            );

            $insert_vehicle = $vehiculos->ctrInsert($value);


            if ($insert_vehicle === false) {
                $respuesta['estado'] = false;
                $respuesta['error'] = "No se ha podido insertar el vehículo";
            }
            else {

                $respuesta['requeridos']['last_insert_vehiculo_id'] = $insert_vehicle;

                $especificacion = new EspecificacionController();

                foreach ($especificaciones as $EspData) {

                    $sql = "INSERT INTO especificaciones_vehiculos VALUES ('$EspData','$insert_vehicle')";

                    $insert = $especificacion->ctrRaw($sql);

                    if ($insert === false) {
                        $respuesta['estado'] = false;
                        $respuesta['error'] = "No se ha podido anexar las especificaciones a su vehículo";
                        break;
                    }

                }

            }
        }
    }
}


echo json_encode(array("respuesta" => $respuesta));

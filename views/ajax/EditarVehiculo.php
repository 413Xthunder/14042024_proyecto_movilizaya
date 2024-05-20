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
$especificaciones = explode(',', $_POST['especificaciones']);
$vehiculo_id = $_POST['vehiculo_id'];
$imagen_original = $_POST['imagen_original'];


if (isset($_POST['fecha_ultima_revision']) && (($tipo == "Turismo" && strtotime("+ 4 years", strtotime($fecha_matriculacion)) > strtotime($fecha_ultima_revision)) || ($tipo == "Mixto adaptable" && strtotime("+ 2 years", strtotime($fecha_matriculacion)) > strtotime($fecha_ultima_revision)))) {

    $respuesta['estado'] = false;
    $respuesta['error'] = "Algo está equivocado en la fecha de matriculación o en la fecha de la última ITV, ";

    if ($tipo == "Turismo") {
        $respuesta['error'] .= "Un turismo debe tener al menos 4 años de diferencia entre fechas";
    } else {
        $respuesta['error'] .= "Un mixto adaptable debe tener al menos 2 años de diferencia entre fechas";
    }
} else {

    $sql = "
    SELECT * FROM vehiculos 
    WHERE matricula LIKE '$matricula' 
    AND id <> $vehiculo_id 
    ";

    $vehicle = $vehiculos->ctrRaw($sql);

    if (count($vehicle) > 0) {

        $respuesta['estado'] = false;
        $respuesta['error'] = 'Las siguientes credenciales ya está registradas: matrícula';
    } else {

        $mover_archivo = true;
        $nombre_archivo = $imagen_original;
        $respuesta['requeridos']['nombre_archivo'] = $imagen_original;

        if (isset($_FILES['imagen'])) {

            $archivo = new ArchivoController('imagen');
            $nombre_archivo = uniqid() . "_" . $archivo->getNombreOriginal();
            $respuesta['requeridos']['nombre_archivo'] = $nombre_archivo;

            // Lo dejo en true ppor defecto, si no entra en la siguiente condicional es porque no es necesario actualizar la imagen, si entra y falla cambiará a false

            $mover_archivo = $archivo->actualizar('../img/vehiculos/' . $imagen_original, $nombre_archivo);
        }

        $set = array(
            "matricula" => $matricula,
            "tipo" => $tipo,
            "descripcion" => $descripcion,
            "fecha_ultima_revision" => $fecha_ultima_revision,
            "fecha_matriculacion" => $fecha_matriculacion,
            "imagen" => $nombre_archivo,
            'usuario_id' => $_SESSION['usuario_id'],
        );

        $where = array(
            'id' => $vehiculo_id,
        );

        $update_vehicle = $vehiculos->ctrUpdate($set, $where);


        if ($update_vehicle === false) {
            $respuesta['estado'] = false;
            $respuesta['error'] = "No se ha podido insertar el vehículo";
        } else {

            $respuesta['requeridos']['last_updated_vehiculo_id'] = $vehiculo_id;

            $especificacion = new EspecificacionController();

            $sql = "
                    DELETE FROM especificaciones_vehiculos 
                    WHERE vehiculo_id = $vehiculo_id 
                ";

            $delete = $especificacion->ctrRaw($sql);

            if ($delete === false) {
                $respuesta['estado'] = false;
                $respuesta['error'] = "No se ha podido eliminar las especificaciones de su vehículo";
            } else {

                foreach ($especificaciones as $EspData) {

                    $sql = "
                        INSERT INTO especificaciones_vehiculos VALUES ($EspData,$vehiculo_id)
                    ";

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

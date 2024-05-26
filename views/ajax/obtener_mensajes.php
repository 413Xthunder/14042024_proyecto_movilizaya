<?php
header('Content-Type: application/json');


include '../../config.php';
require_once '../../models/ConexionModel.php';
require_once '../../models/TablaModel.php';
require_once '../../models/MensajeModel.php';
require_once '../../controllers/MensajeController.php';

$respuesta = [
  'estado' => true,
  'error' => '',
];

$reservador = $_SESSION['usuario_id'];
$publicador = $_POST['receptor'];

$mensajes = new MensajeController();

$set = [
  'visto' => true,
];

$where = [
  'receptor' => $reservador,
  'emisor' => $publicador,
];

$update_visto = $mensajes->ctrUpdate($set, $where);

if ($update_visto === false) {

  $respuesta['estado'] = false;
  $respuesta['error'] = 'No se pudo actualizar los mensajes';
} else {

  $sql = "
      SELECT * 
      FROM mensajes 
      WHERE (emisor = $reservador && receptor = $publicador) 
      OR (receptor = $reservador && emisor = $publicador) 
    ";

  $message = $mensajes->ctrRaw($sql);

  $respuesta['mensaje'] = $message;
}


echo json_encode($respuesta);

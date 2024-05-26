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

$mensaje = $_POST['mensaje'];
$receptor = $_POST['receptor'];

$mensajes = new MensajeController();

$insert = [
    'mensaje' => $mensaje,  
    'emisor' => $_SESSION['usuario_id'],
    'receptor' => $receptor,
];

$last_insert_message = $mensajes->ctrInsert($insert);

echo json_encode($respuesta);
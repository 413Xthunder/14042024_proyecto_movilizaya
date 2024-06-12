<?php

header('Content-Type: application/json');


include '../../config.php';
require_once '../../models/ConexionModel.php';
require_once '../../models/TablaModel.php';
require_once '../../models/MensajeModel.php';
require_once '../../controllers/MensajeController.php';

$mensajes = new MensajeController();

    $sql = "
        SELECT emisor AS usuario_id, visto 
        FROM mensajes   
        WHERE receptor = " . $_SESSION['usuario_id'] . "  
        GROUP BY emisor, visto, id
    ";

$message = $mensajes->ctrRaw($sql);

// $respuesta['mensaje'] = $message;

echo json_encode($message);
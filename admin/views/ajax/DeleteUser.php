<?php
header('Content-Type: application/json');

include '../../config.php';
require_once '../../models/ConexionModel.php';
require_once '../../models/TablaModel.php';
require_once '../../models/UsuarioModel.php';
require_once '../../controllers/UsuarioController.php';

$usuarios = new UsuarioController();

// Obtener datos enviados desde JavaScript
$data = json_decode(file_get_contents("php://input"));

$id = $data->id;

$where = array(
    'id' => $id,
);

$destroy = $usuarios->ctrDestroy($where);

echo json_encode(array("destroy" => $destroy));

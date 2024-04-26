<?php
header('Content-Type: application/json');

include '../../config.php';
require_once '../../models/ConexionModel.php';
require_once '../../models/TablaModel.php';
require_once '../../models/UsuarioModel.php';
require_once '../../controllers/UsuarioController.php';

$usuarios = new UsuarioController();

if ($_GET['valor_actual'] == 0) {


    $set = array(
        'premium' => 1,
    );

    $where = array(
        'id' => $_GET['id'],
    );

    $update = $usuarios->ctrUpdate($set, $where);

} elseif ($_GET['valor_actual'] == 1) {

    $set = array(
        'premium' => 0,
    );

    $where = array(
        'id' => $_GET['id'],
    );

    $update = $usuarios->ctrUpdate($set, $where);

}

echo json_encode(array("update" => $update));

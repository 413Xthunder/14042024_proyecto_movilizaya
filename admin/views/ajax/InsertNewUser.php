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

$usuario = $data->usuario;
    $password = $data->password;
    $email = $data->email;
    $tlf = $data->tlf;

$value = array(
    "usuario" => $usuario,
    "password" => $password,
    "email" => $email,
    "tlf" => $tlf,
);

$insert = $usuarios->ctrInsert($value);

echo json_encode(array("insert" => $insert));
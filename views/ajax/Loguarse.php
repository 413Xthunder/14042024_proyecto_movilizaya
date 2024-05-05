<?php
header('Content-Type: application/json');

include '../../config.php';
require_once '../../models/ConexionModel.php';
require_once '../../models/TablaModel.php';
require_once '../../models/UsuarioModel.php';
require_once '../../controllers/UsuarioController.php';

$respuesta = [
    'estado' => true,
    'error' => '',
];

$usuarios = new UsuarioController();

// Obtener datos enviados desde JavaScript
$data = json_decode(file_get_contents("php://input"));

$usuario = $data->usuario;
$password = $data->password;

$where = array(
    'usuario' => $usuario,
    'password' => $password,
    'admin' => 1,
);

$user = $usuarios->ctrGetWhere($where);

if (count($user) != 1) {

    $respuesta['estado'] = false;
    $respuesta['error'] = 'Esas credenciales no coinciden con ningún usuario';

}
elseif ($user[0]->activo == 1) {

    $respuesta['estado'] = false;
    $respuesta['error'] = 'Este usuario está inactivo, por favor contacta con un administrador';

}
else {

    $_SESSION['usuario_id'] = $user[0]->id;
    $_SESSION['usuario_nombre'] = $user[0]->usuario;
    $_SESSION['premium'] = $user[0]->premium;
    $_SESSION['activo'] = $user[0]->activo;

}

echo json_encode(array("respuesta" => $respuesta));

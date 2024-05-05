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

$id = $data->id;
$usuario = $data->usuario;
$password = $data->password;
$email = $data->email;
$tlf = $data->tlf;

$sql = "
    SELECT * FROM usuarios 
    WHERE (usuario LIKE '$usuario' OR email LIKE '$email' OR tlf LIKE '$tlf') 
    AND id <> $id 
";

$user = $usuarios->ctrRaw($sql);

if (count($user) > 0) {

    $respuesta['estado'] = false;
    $respuesta['error'] = 'Las siguientes credenciales ya está registradas:';

    foreach ($user as $Udata) {

        if ($Udata->usuario == $usuario) {
            $respuesta['error'] .= " usuario,";
        } 
        if ($Udata->email == $email) {
            $respuesta['error'] .= " email,";
        } 
        if ($Udata->tlf == $tlf) {
            $respuesta['error'] .= " teléfono,";
        }
    }

    $respuesta['error'] = substr($respuesta['error'], 0, strlen($respuesta['error']) - 1);
} else {

    $set = array(
        "usuario" => $usuario,
        "password" => $password,
        "email" => $email,
        "tlf" => $tlf,
    );
    
    $where = array(
        'id' => $id,
    );
    
    $update = $usuarios->ctrUpdate($set,$where);

}


echo json_encode(array("respuesta" => $respuesta));

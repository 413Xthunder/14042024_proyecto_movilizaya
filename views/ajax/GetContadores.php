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

$sql = "
    SELECT COUNT(*) AS contadores FROM reservas 
    UNION ALL  
    SELECT COUNT(*) FROM usuarios 
    WHERE admin <> 0 
    AND activo <> 1 
    UNION ALL  
    SELECT COUNT(*) FROM vehiculos 
    ";

$users = $usuarios->ctrRaw($sql);

$respuesta['contadores'] = $users;

echo json_encode($respuesta);

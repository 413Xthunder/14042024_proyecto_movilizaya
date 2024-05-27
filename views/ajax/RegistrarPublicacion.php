<?php

header('Content-Type: application/json');

include '../../config.php';
require_once '../../models/ConexionModel.php';
require_once '../../models/TablaModel.php';
require_once '../../models/PublicacionModel.php';
require_once '../../controllers/PublicacionController.php';

$respuesta = [
    'estado' => true,
    'error' => '',
];

$origen = $_POST['origen'];
$destino = $_POST['destino'];
$x_origen = $_POST['x_origen'];
$y_origen = $_POST['y_origen'];
$x_destino = $_POST['x_destino'];
$y_destino = $_POST['y_destino'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];
$precio = $_POST['precio'];
$info_adicional = $_POST['info_adicional'];
$vehiculo = $_POST['vehiculo'];
$usuario = $_POST['usuario'];

$posts = new PublicacionController();

if (date('d-m-Y', strtotime($fecha)) < date('d-m-Y') || (date('d-m-Y', strtotime($fecha)) == date('d-m-Y') && date('H:m', strtotime($hora)) < date('H:m'))) {

    $respuesta['estado'] = false;
    $respuesta['error'] = "La fecha y hora no son válidos";
} else {

    $value = [
        'origen' => $origen,
        'destino' => $destino,
        'x_origen' => $x_origen,
        'y_origen' => $y_origen,
        'x_destino' => $x_destino,
        'y_destino' => $y_destino,
        'fecha' => $fecha,
        'hora' => $hora,
        'precio' => $precio,
        'info_adicional' => $info_adicional,
        'vehiculo_id' => $vehiculo,
        'usuario_id' => $usuario,
    ];

    $insert_post = $posts->ctrInsert($value);

    $respuesta['requerido']['last_insert_post'] = $insert_post;

    if ($insert_post === false) {
        $respuesta['estado'] = false;
        $respuesta['error'] = "No se ha podido insertar la publicación";
    }
}


echo json_encode(array("respuesta" => $respuesta));

<?php

header('Content-Type: application/json');

include '../../config.php';
require_once '../../models/ConexionModel.php';
require_once '../../models/TablaModel.php';
require_once '../../models/PublicacionModel.php';
require_once '../../controllers/PublicacionController.php';
require_once '../../controllers/ArchivoController.php';

$respuesta = [
    'estado' => true,
    'error' => '',
];

$post_id = $_POST['post_id'];

$posts = new PublicacionController();

$where = [
    'id' => $post_id,
];

$post_delete = $posts->ctrDestroy($where);

if (!$post_delete) {

    $respuesta['estado'] = false;
    $respuesta['error'] = 'No se pudo borrar la publicación';
}

echo json_encode($respuesta);
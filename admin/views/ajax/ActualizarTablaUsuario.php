<?php
header('Content-Type: application/json');

include '../../config.php';
require_once '../../models/ConexionModel.php';
require_once '../../models/TablaModel.php';
require_once '../../models/UsuarioModel.php';
require_once '../../controllers/UsuarioController.php';

$usuarios = new UsuarioController();
$all_users = $usuarios->ctrAll();

// Ajustar los datos para excluir la columna 'password'
$adjusted_users = array_map(function ($user) {
    unset($user->password); // Eliminar la clave 'password' del array
    $user->fecha_inicio = date('d/m/Y', strtotime($user->fecha_inicio));

    $condicional_1 = ($user->admin == 1 && $user->activo == 0);
    $condicional_2 = ($user->admin == 1 && $user->activo == 1) || ($user->admin == 0 && $user->activo == 0);

    $user->premium = '
        <button id="usuarios-premiumbutton-' . $user->id . '" class="bg-none border-0 ' . ($condicional_1 ? "d-inline" : 'd-none') . '" onclick="AlternarPremium(' . $user->id . ')" title="Establece/Quita premium">' . ($user->premium == 0 ? "<i class='fa-solid fa-circle' style='color: #00ff00;'></i>" : "<i class='fa-solid fa-circle' style='color: #ff0000;'></i>") . '</button>
        <button id="usuarios-disabled-premiumbutton-' . $user->id . '" class="bg-none border-0 ' . ($condicional_2 ? "d-inline" : 'd-none') . '" title="Deshabilitado"><i class="fa-solid fa-circle" style="color: #efd58d;"></i></button>
        <input id="usuarios-premium-' . $user->id . '" type="hidden" value="' . $user->premium . '">
    ';

    $activo = $user->activo;

    $user->activo = '
        <button id="usuarios-activobutton-'. $user->id .'" class="bg-none border-0 '. ($user->admin == 0 ? "d-none" : null) .'" onclick="AlternarActivo('. $user->id .')" title="Establece/Quita activo">'. ($user->activo == 0 ? "<i class='fa-solid fa-circle' style='color: #00ff00;'></i>" : "<i class='fa-solid fa-circle' style='color: #ff0000;'></i>") .'</button>
        <button id="usuarios-disabled-activobutton-'. $user->id .'" class="bg-none border-0 '. ($user->admin != 0 ? "d-none" : null) .'" title="Deshabilitado"><i class="fa-solid fa-circle" style="color: #efd58d;"></i></button>
        <input id="usuarios-activo-'. $user->id .'" type="hidden" value="'. $user->activo .'">
    ';

    $user->admin = '
        <button id="usuarios-adminbutton-' . $user->id . '" class="bg-none border-0 ' . ($activo == 1 ? "d-none" : null) . '" onclick="AlternarAdmin(' . $user->id . ')" title="Establece/Quita administrador">' . ($user->admin == 0 ? "<i class='fa-solid fa-circle' style='color: #00ff00;'></i>" : "<i class='fa-solid fa-circle' style='color: #ff0000;'></i>") . '</button>
        <button id="usuarios-disabled-adminbutton-' . $user->id . '" class="bg-none border-0 ' . ($activo == 0 ? "d-none" : null) . '" title="Deshabilitado"><i class="fa-solid fa-circle" style="color: #efd58d;"></i></button>
        <input id="usuarios-admin-' . $user->id . '" type="hidden" value="' . $user->admin . '">
    ';

    

    // $condicional_3 = ;   


    return $user;
}, $all_users);

echo json_encode(array("users" => $adjusted_users));

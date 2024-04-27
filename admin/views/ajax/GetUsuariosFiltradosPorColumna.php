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

// Datos sacado de la petición ajax
$columna = $data->columna;
$valor = $data->valor;

// Si el valor del input radio no es "Deshabilitado"...
if ($valor != 2) {

    // Columna seleccionada = valor seleccionado 
    $where = array(
        $columna => $valor,
    );

    // Hace falta condiciones adicionales para sacar los registros deseados según la columna seleccionada
    if ($columna == "admin") {

        $where['activo'] = 0;

    }
    elseif ($columna == "activo") {

        $where['admin'] = 1;

    }
    elseif ($columna == "premium") {

        $where['activo'] = 0;
        $where['admin'] = 1;

    }

    // Se hace la consulta
    $user = $usuarios->ctrGetWhere($where);

}
// Si el valor es "Deshabilitado"...
else {

    // Se hace una consulta diferente en función de la columna seleccionada
    if ($columna == "premium") {

        $sql = "
        SELECT * FROM usuarios 
        WHERE (admin = 1 && activo = 1) 
        OR (admin = 0 && activo = 0) 
        ";

        $user = $usuarios->ctrRaw($sql);


    }
    elseif ($columna == "admin") {

        $where = array(
            'activo' => 1,
        );

        $user = $usuarios->ctrGetWhere($where);

    }
    elseif ($columna == "activo") {

        $where = array(
            'admin' => 0,
        );

        $user = $usuarios->ctrGetWhere($where);

    }


}

// Ajustar los datos para excluir la columna 'password' y que la columna admin, premium y activo salgan con la forma deseada
$adjusted_users = array_map(function ($user) {
    unset($user->password); // Eliminar la clave 'password' del array

    $user->fecha_inicio = date('d/m/Y', strtotime($user->fecha_inicio)); // Se formatea la fecha

    // Se guarda el resultado e unas condicionales para ordenar el código
    $condicional_1 = ($user->admin == 1 && $user->activo == 0);
    $condicional_2 = ($user->admin == 1 && $user->activo == 1) || ($user->admin == 0 && $user->activo == 0);

    // Botón de premium...
    $user->premium = '
        <button id="usuarios-premiumbutton-' . $user->id . '" class="bg-none border-0 ' . ($condicional_1 ? "d-inline" : 'd-none') . '" onclick="AlternarPremium(' . $user->id . ')" title="Establece/Quita premium">' . ($user->premium == 0 ? "<i class='fa-solid fa-circle' style='color: #00ff00;'></i>" : "<i class='fa-solid fa-circle' style='color: #ff0000;'></i>") . '</button>
        <button id="usuarios-disabled-premiumbutton-' . $user->id . '" class="bg-none border-0 ' . ($condicional_2 ? "d-inline" : 'd-none') . '" title="Deshabilitado"><i class="fa-solid fa-circle" style="color: #efd58d;"></i></button>
        <input id="usuarios-premium-' . $user->id . '" type="hidden" value="' . $user->premium . '">
    ';

    // Guardo el valor original de la columna activo antes de sobreescibirlo
    $activo = $user->activo;

    // Botón de activo...
    $user->activo = '
        <button id="usuarios-activobutton-'. $user->id .'" class="bg-none border-0 '. ($user->admin == 0 ? "d-none" : null) .'" onclick="AlternarActivo('. $user->id .')" title="Establece/Quita activo">'. ($user->activo == 0 ? "<i class='fa-solid fa-circle' style='color: #00ff00;'></i>" : "<i class='fa-solid fa-circle' style='color: #ff0000;'></i>") .'</button>
        <button id="usuarios-disabled-activobutton-'. $user->id .'" class="bg-none border-0 '. ($user->admin != 0 ? "d-none" : null) .'" title="Deshabilitado"><i class="fa-solid fa-circle" style="color: #efd58d;"></i></button>
        <input id="usuarios-activo-'. $user->id .'" type="hidden" value="'. $user->activo .'">
    ';

    // Botón de admin...
    $user->admin = '
        <button id="usuarios-adminbutton-' . $user->id . '" class="bg-none border-0 ' . ($activo == 1 ? "d-none" : null) . '" onclick="AlternarAdmin(' . $user->id . ')" title="Establece/Quita administrador">' . ($user->admin == 0 ? "<i class='fa-solid fa-circle' style='color: #00ff00;'></i>" : "<i class='fa-solid fa-circle' style='color: #ff0000;'></i>") . '</button>
        <button id="usuarios-disabled-adminbutton-' . $user->id . '" class="bg-none border-0 ' . ($activo == 0 ? "d-none" : null) . '" title="Deshabilitado"><i class="fa-solid fa-circle" style="color: #efd58d;"></i></button>
        <input id="usuarios-admin-' . $user->id . '" type="hidden" value="' . $user->admin . '">
    ';

    return $user;
}, $user);

echo json_encode(array("users" => $user));

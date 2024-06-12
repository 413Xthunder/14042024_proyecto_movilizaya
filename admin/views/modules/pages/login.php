<?php

$error_general = "";

if (isset($_POST['usuario'])) {

    $usuarios = new UsuarioController();

    $where = [
        'usuario' => $_POST['usuario'],
        'password' => $_POST['password'],
    ];

    $user = $usuarios->ctrGetWhere($where);


    if (count($user) != 1) {

        $error_general = "Estas credenciales no coinciden con ningún usuario";

    }
    else {

        $_SESSION['usuario_id'] = $user[0]->id;
        $_SESSION['usuario'] = $user[0]->usuario;
        $_SESSION['admin'] = $user[0]->admin;

    }

    
}

if (isset($_SESSION['usuario_id']) && isset($_SESSION['admin']) && $_SESSION['admin'] == 0) {

    Go('inicio');
    
}
elseif (isset($_SESSION['usuario_id']) && !isset($_SESSION['admin'])) {

    Go('../inicio');

}
else {
    
    TemplateController::ctrIncludeSelfPartial(__FILE__, compact('error_general'));

}


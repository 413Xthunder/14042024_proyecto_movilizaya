<?php

$usuarios = new UsuarioController();
$all_users = $usuarios->ctrAll();

// dd($all_users);

TemplateController::ctrIncludeSelfPartial(__FILE__, compact('all_users'));
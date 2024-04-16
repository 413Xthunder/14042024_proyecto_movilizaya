<?php

$usuarios = new UsuarioController();

$grafica = $usuarios->ctrGetUsuariosPorMes();

// dc($grafica);

TemplateController::ctrIncludeSelfPartial(__FILE__, compact('grafica'));
<?php

    $_SESSION = array();
    session_destroy();
    FuncionesController::ctrGo('inicio');
<?php

    $receptor = $_POST['receptor'];
    $receptor_usuario = $_POST['receptor_usuario'];

    TemplateController::ctrIncludeSelfPartial(__FILE__, compact('receptor','receptor_usuario'));
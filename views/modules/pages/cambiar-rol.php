<?php

    if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'conductor') {

        $_SESSION['rol'] = 'cliente';

    }
    elseif (isset($_SESSION['rol']) && $_SESSION['rol'] == 'cliente') {

        $_SESSION['rol'] = 'conductor';

    }

    Go('inicio');
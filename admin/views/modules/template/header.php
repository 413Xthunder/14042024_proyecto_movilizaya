<?php

// if (isset($_SESSION['usurio_id']) && !isset($_SESSION['admin'])) {

//     Go('../inicio');

// }

?>

<!doctype html>
<html lang="es">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $modulo ?></title>

    <!-- CSS -->
    <!-- Contenido adicional de la plantilla (Se configura desde config.php) -->
    <?= TemplateController::ctrAddContentToHead() ?>

    <!-- Web Fonts  -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="views/assets/vendor/bootstrap/css/bootstrap.css" />

    <link rel="stylesheet" href="views/assets/vendor/font-awesome/css/font-awesome.css" />

    <!-- Theme CSS -->
    <link rel="stylesheet" href="views/assets/stylesheets/theme.css" />

    <!-- Skin CSS -->
    <link rel="stylesheet" href="views/assets/stylesheets/skins/default.css" />

    <!-- Modales plantilla -->
    <link rel="stylesheet" href="views/assets/vendor/magnific-popup/magnific-popup.css" />

    <!-- Head Libs -->
    <script src="views/assets/vendor/modernizr/modernizr.js"></script>


    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">


    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

    <link rel="stylesheet" href="views/css/styles.css">


</head>

<body>
    <section class="body">

        <!-- start: header -->
        <header class="header">
            <div class="logo-container">
                <a href="inicio" class="logo">
                    <!-- PONER EN LUGAR DEL TEXTO UNA IMAGEN YA CON EL TEXTO CUANDO DECIDA LA FUENTE -->
                    <img src="views/assets/images/logo/logo.png" width="55" height="45" alt="MovilizaYa Admin" />
                </a>
                <div class="visible-xs toggle-sidebar-left" data-toggle-class="sidebar-left-opened" data-target="html" data-fire-event="sidebar-left-opened">
                    <i class="fa fa-bars" aria-label="Toggle sidebar"></i>
                </div>
            </div>

            <!-- start: search & user box -->
            <div class="header-right">

                <?php if (isset($_SESSION['usuario_id'])) { ?>

                    <span class="separator bg-primary"></span>

                    <div id="userbox" class="userbox">
                        <a href="#" data-toggle="dropdown">
                            <div class="profile-info" data-lock-name="John Doe" data-lock-email="johndoe@okler.com">
                                <span class="name text-primary"><?= $_SESSION['usuario'] ?></span>
                                <span class="role">administrator</span>
                            </div>

                        </a>

                    </div>

                <?php } ?>

            </div>
            <!-- end: search & user box -->
        </header>
        <!-- end: header -->

        <div class="inner-wrapper">
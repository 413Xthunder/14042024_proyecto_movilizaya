<?php

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    if (isset($_POST['rol'])) {

        $usuarios = new UsuarioController();

        $set = [
            'rol_id' => $_POST['rol_id'],
        ];

        $where = [
            'id' => $_SESSION['usuario_id'],
        ];

        $users = $usuarios->ctrUpdate($set, $where);

        $_SESSION['rol'] = $_POST['rol'];
    }
}

?>

<!DOCTYPE html>
<html data-bs-theme="light" lang="en-US" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <!-- ===============================================-->
    <!--    Document Title-->
    <!-- ===============================================-->
    <title>Inicio <?= (isset($_SESSION['rol'])) ? $_SESSION['rol'] : (isset($_POST['rol']) ? $_POST['rol'] : null) ?></title>


    <!-- Contenido adicional de la plantilla (Se configura desde config.php) -->
    <?= TemplateController::ctrAddContentToHead() ?>

    <!-- PAYPAL -->
    <script src="https://www.paypal.com/sdk/js?client-id=AQBTBmUiN7DL8hRygw0QoEXPKej0tFW67d-1L1bVpg0mnmeRZgQhcUVX_RODq5Os5ZWVo5vEzu1FNwMR"></script>

    <!-- ===============================================-->
    <!--    Favicons-->
    <!-- ===============================================-->
    <link rel="shortcut icon" type="image/x-icon" href="views/img/Icon.png">


    <!-- ===============================================-->
    <!--    Stylesheets-->
    <!-- ===============================================-->
    <link rel="stylesheet" href="views/vendors/swiper/swiper-bundle.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">
    <link href="views/assets/css/theme.css" rel="stylesheet" id="style-default">
    <link href="views/assets/css/user-rtl.css" rel="stylesheet" id="user-style-rtl">
    <link href="views/assets/css/user.css" rel="stylesheet" id="user-style-default">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">

    <!-- CDN del css del mapa de tomtom -->
    <link rel="stylesheet" type="text/css" href="https://api.tomtom.com/maps-sdk-for-web/cdn/6.x/6.15.0/maps/maps.css" />

    <!-- CDN del css del SearchBox de tomtom -->
    <link rel="stylesheet" type="text/css" href="https://api.tomtom.com/maps-sdk-for-web/cdn/plugins/SearchBox/3.1.3-public-preview.0/SearchBox.css" />

    <!-- Mi css -->
    <link rel="stylesheet" href="views/css/style.css">

    <!-- Jquery (Lo pongo aquí para que este definido para los script exclusivos de las páginas) -->
    <script src='https://code.jquery.com/jquery-3.6.0.min.js'></script>

</head>


<body>

    <!-- ===============================================-->
    <!--    Main Content-->
    <!-- ===============================================-->
    <main class="main" id="top">
        <div class="bg-white">
            <div class="content">
                <nav class="navbar navbar-expand-lg py-1" id="navbar-top" data-navbar-soft-on-scroll="data-navbar-soft-on-scroll">
                    <!-- LOGO -->
                    <div class="container">

                        <a class="navbar-brand me-lg-auto cursor-pointer" href="#page-top">

                            <img class="w-50 w-sl-100 img-fluid" src="views/img/Logo_black.png" alt="" />
                        </a>
                        <button class="navbar-toggler border-0 pe-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>

                        <div class="collapse navbar-collapse" id="navbarSupportedContent" data-navbar-collapse="data-navbar-collapse">
                            <div class="container d-lg-flex justify-content-lg-end pe-lg-0 w-lg-100">
                                <ul id="navbar-list" class="navbar-nav mt-2 mt-lg-1 ms-lg-4 ms-xl-8 ms-2xl-9 gap-lg-x1" data-navbar-nav="data-navbar-nav">



                                    <?php if (isset($_SESSION['usuario_id'])) : ?>

                                        <?php if (isset($_SESSION['rol']) || isset($_POST['rol'])) : ?>

                                            <?php if ($modulo == "chat") : ?>

                                                <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="#ir-abajo" title="Ir abajo">Ir abajo</a></li>

                                            <?php else : ?>

                                                <?php $rol = (isset($_SESSION['rol'])) ? $_SESSION['rol'] : $_POST['rol']; ?>

                                                <?php if ($rol == "conductor") : ?>

                                                    <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="#vehiculos" title="tus vehiculo">Vehículos</a></li>
                                                    <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="#mis-publicaciones" title="mis publicaciones">Mis publicaciones</a></li>

                                                    <form id="cambiar_rol" class="d-inline-block cursor-pointer" action="inicio" method="post">

                                                        <li class="nav-item"> <a class="nav-link nav-bar-item px-0" onclick="$('#cambiar_rol').submit()">Cambiar a cliente</a></li>
                                                        <input value="cliente" type="hidden" name="rol">
                                                        <input type="hidden" name="rol_id" id="rol_id" value="2">

                                                    </form>


                                                <?php elseif ($rol == "cliente") : ?>

                                                    <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="#publicaciones">Publicaciones</a></li>
                                                    <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="#reservas">Reservas</a></li>
                                                    <form id="cambiar_rol" class="d-inline-block cursor-pointer" action="inicio" method="post">

                                                        <li class="nav-item"> <a class="nav-link nav-bar-item px-0" onclick="$('#cambiar_rol').submit()">Cambiar a conductor</a></li>
                                                        <input value="conductor" type="hidden" name="rol">
                                                        <input type="hidden" name="rol_id" id="rol_id" value="1">

                                                    </form>


                                                <?php endif ?>

                                            <?php endif ?>

                                        <?php else : ?>

                                            <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="#conecta-con-otros" title="conecta-con-otros">Conecta con otros</a></li>
                                            <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="#sobre-nosotros" title="sobre-nosotros">Sobre nosotros</a></li>
                                            <li class="nav-item"> <a class="nav-link nav-bar-item px-0" onclick="$('#SelecciónRolUsuario').modal('show')" title="registro-login">Seleccionar rol</a></li>

                                        <?php endif ?>

                                        <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="cerrar-sesion">Cerrar sesión</a></li>
                                        <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="#page-top"><span style="color:#e8a474;"><?= $_SESSION['usuario_nombre'] ?></span></a></li>


                                    <?php else : ?>

                                        <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="#conecta-con-otros" title="conecta-con-otros">Conecta con otros</a></li>
                                        <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="#sobre-nosotros" title="sobre-nosotros">Sobre nosotros</a></li>
                                        <li class="nav-item"> <a class="nav-link nav-bar-item px-0" onclick="$('#Registro-Logueo').modal('show')" title="registro-login">Registro/Login</a></li>

                                    <?php endif ?>


                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>
                <!-- Ancla para volver al inicio. La pongo en este lugar porque el header siempre se va a cargar para todas la vistas -->
                <a id="page-top"></a>
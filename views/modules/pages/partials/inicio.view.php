<div class="container" data-bs-target="#navbar-top" data-bs-spy="scroll" tabindex="0">

    <!-- Carrousel -->
    <!-- <section class="mb-9 mb-lg-10 mb-xxl-11 text-center text-lg-start mt-9">

        <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="6000">
                    <img style="width: 100%; height:70vh; border-radius:10px" src="views/img/carrousel/carrousel_no_registrado_1.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item" data-bs-interval="6000">
                    <img style="width: 100%; height:70vh; border-radius:10px" src="views/img/carrousel/carrousel_no_registrado_2.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item" data-bs-interval="6000">
                    <img style="width: 100%; height:70vh; border-radius:10px" src="views/img/carrousel/carrousel_no_registrado_3.png" class="d-block w-100" alt="...">
                </div>
            </div>
        </div>

    </section> -->

    <section class="mb-8 mt-8" id="conecta-con-otros">
        <div class="row mb-6 mb-lg-7 mb-xl-10">
            <h3 class="mb-3 fs-8 fs-md-7 fs-xxl-6 text-success fw-bold text-center text-lg-start text-capitalize">Conecta con otros</h3>
            <h1 class="fs-5 fs-md-3 fs-xxl-2 text-secondary text-capitalize mb-7 mb-lg-7 text-center text-lg-start">
                No más excusas, <span class="fw-bold">movilízate ya</span>
            </h1>

            <div class="col-12 col-lg-4 mb-5 mb-lg-0 px-lg-2 px-xxl-3">
                <div class="blog-card">
                    <div class="blog-card-top" style="background-image: url('views/img/cards/card_1.jpg')">
                        <div class="inner-div">
                            <p class="fw-semi-bold mb-0">Contrata un transporte</p>
                        </div>
                    </div>
                    <div class="d-flex flex-column justify-content-between h-100">
                        <div class="px-3 px-xl-x1 pt-2">
                            <h2 class="text-success fw-semi-bold text-capitalize mb-lg-4 fs-8 fs-md-11 fs-xxl-7">No te quedes tirado</h2>
                        </div>
                        <div class="px-3 px-xl-x1 pb-2 pt-1">
                            <p class="text-cardText fs-10 fs-md-9 fs-xl-8 fw-light lh-xl mb-2 line-clamp-2">
                                Contrata un transporte para toda tu semana y olvidate de los problemas de transporte.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4 mb-5 mb-lg-0 px-lg-2 px-xxl-3">
                <div class="blog-card">
                    <div class="blog-card-top" style="background-image: url('views/img/cards/card_2.png')">
                        <div class="inner-div">
                            <p class="fw-semi-bold mb-0">Transporte facil y económico</p>
                        </div>
                    </div>
                    <div class="d-flex flex-column justify-content-between h-100">
                        <div class="px-3 px-xl-x1 pt-2">
                            <h2 class="text-success fw-semi-bold text-capitalize mb-lg-4 fs-8 fs-md-11 fs-xxl-7">Variedad de precios</h2>
                        </div>
                        <div class="px-3 px-xl-x1 pb-2 pt-1">
                            <p class="text-cardText fs-10 fs-md-9 fs-xl-8 fw-light lh-xl mb-2 line-clamp-2">
                                Elige entre una variedad de usuario y precios con tan solo un click.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4 mb-5 mb-lg-0 px-lg-2 px-xxl-3">
                <div class="blog-card">
                    <div class="blog-card-top" style="background-image: url('views/img/cards/card_3.jpg')">
                        <div class="inner-div">
                            <p class="fw-semi-bold mb-0">Comprometido con la educación</p>
                        </div>
                    </div>
                    <div class="d-flex flex-column justify-content-between h-100">
                        <div class="px-3 px-xl-x1 pt-2">
                            <h2 class="text-success fw-semi-bold text-capitalize mb-lg-4 fs-8 fs-md-11 fs-xxl-7">Ventajas exclusivas para estudiantes</h2>
                        </div>
                        <div class="px-3 px-xl-x1 pb-2 pt-1">
                            <p class="text-cardText fs-10 fs-md-9 fs-xl-8 fw-light lh-xl mb-2 line-clamp-2">
                                No te quedes sin asistir a tus clases, ¡Ahora está en tus manos!
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="d-flex justify-content-center">
            <button class="btn btn-gradient fs-8 d-inline-flex" id="btn-entrar" onclick="$('<?= (isset($_SESSION['usuario_id']))? '#SelecciónRolUsuario' : '#Registro-Logueo' ?>').modal('show')"><span>Comenzar a usar</span><span class="uil uil-arrow-right"></span></button>
        </div>
    </section>

    <!-- Sobre nosotros -->
    <section class="mb-8 text-center text-lg-start" id="sobre-nosotros">
        <h4 class="mb-x1 fs-8 fs-md-7 fs-xxl-6 text-success fw-bold text-capitalize"> Sobre nosotros </h4>
        <h1 class="fs-5 fs-lg-3 fs-xl-2 text-secondary text-capitalize fw-light mb-x1">Conoce al <span class="fw-bold">Equipo</span><br> y nuestros <span class="fw-bold">Origenes</span></h1>
        <div class="row mb-7 mb-lg-8 mb-xl-9 gap-3">
            <div class="col-12 col-lg">
                <p class="text-black fs-10 fs-md-9 fs-xxl-8 lh-xl mb-0 line-clamp-5"> MovilizaYa consta de pequeño grupo de personas profesionales y ambiciosas que obran detrás de escena para aportar su granito de arena a nuestra sociedad. </p>
            </div>
            <div class="col-12 col-lg">
                <p class="text-black fs-10 fs-md-9 fs-xxl-8 lh-xl mb-0 line-clamp-5"> Nuestra aplicación cuenta con los medios necesarios para poner en contacto a clientes y conductores; contribuyendo de esta manera a solucinar el problemas que miles de personas encuentran para desplazarse de un punto a otro, sobre todo si el destino está fuera del municipio donde residen </p>
            </div>
        </div>
        <div class="d-flex flex-column flex-lg-row justify-content-center align-items-center mb-8 mb-lg-10">
            <img class="img-fluid badhon" src="views/img/arboleda.jpg" alt="" />
            <div class="about-card">
                <h1 class="fs-8 fs-md-7 fs-xxl-6 text-success fw-bold">Origenes</h1>
                <p class="fs-10 fs-md-9 fs-xxl-8 text-primary mb-0 ">
                    Este proyecto comenzó como un proyecto de fin de ciclo para 2º de DAW,
                    el cual fue desarrollado por un joven de 24 años, Alexander Martín.
                    La motivación para desarrollar este proyecto surgió, como es habitual,
                    de la percepcion de una necesidad, que aunque no descuidada, flaqueba en muchos aspectos.
                    Nos referimos por supuesto al transporte, y de como a diario muchas personas
                    que utilizan el trasporte público tienen que adaptarse a estos.
                </p>
            </div>
        </div>
        <div>
            <p class="text-secondary text-capitalize fw-light mb-0 fs-5 fs-lg-4 text-center mb-7 mb-lg-8">
                Conoce al <span class="fw-bold">equipo</span>
            </p>
            <div class="row mb-13 w-lg-75 mb-lg-5 mx-auto gy-2 gy-lg-5 h-100">
                <div class="col-12 col-md-6 col-lg-4 px-3 text-center mb-5 mb-lg-0">
                    <div class="position-relative w-75 w-md-100 mx-auto mb-2">
                        <img class="w-100 team-hero-image" src="views/assets/img/team/team/6.png" alt="" />
                        <div class="social-icons">
                            <a href="#!"> <span class="uil uil-facebook"></span></a>
                            <a href="#!"> <span class="uil uil-instagram-alt"></span></a>
                            <a href="#!"> <span class="uil uil-linkedin"></span></a>
                        </div>
                    </div>
                    <h3 class="fs-9 fs-md-8 text-success fw-bold mb-1">James T. Kirk</h3>
                    <h5 class="text-black fs-10 fs-md-9 fw-medium text-capitalize mb-3">Director Financiero</h5>
                    <p class="fs-10 fs-md-9 fs-xxl-8 text-primary lh-xl mb-0 line-clamp-2">Estamos tratando de enseñarte una técnica aquí y cómo usarla.</p>
                </div>
                <div class="col-12 col-md-6 col-lg-4 px-3 text-center mb-5 mb-lg-0">
                    <div class="position-relative w-75 w-md-100 mx-auto mb-2">
                        <img class="w-100 team-hero-image" src="views/assets/img/team/team/5.png" alt="" />
                        <div class="social-icons">
                            <a href="#!"> <span class="uil uil-facebook"></span></a>
                            <a href="#!"> <span class="uil uil-instagram-alt"></span></a>
                            <a href="#!"> <span class="uil uil-linkedin"></span></a>
                        </div>
                    </div>
                    <h3 class="fs-9 fs-md-8 text-success fw-bold mb-1">Montgomery Scott</h3>
                    <h5 class="text-black fs-10 fs-md-9 fw-medium text-capitalize mb-3">Cuentas</h5>
                    <p class="fs-10 fs-md-9 fs-xxl-8 text-primary lh-xl mb-0 line-clamp-2">Solo toma una decisión y déjala fluir.</p>
                </div>
                <div class="col-12 col-md-6 col-lg-4 px-3 text-center mb-5 mb-lg-0">
                    <div class="position-relative w-75 w-md-100 mx-auto mb-2">
                        <img class="w-100 team-hero-image" src="views/assets/img/team/team/4.png" alt="" />
                        <div class="social-icons">
                            <a href="#!"> <span class="uil uil-facebook"></span></a>
                            <a href="#!"> <span class="uil uil-instagram-alt"></span></a>
                            <a href="#!"> <span class="uil uil-linkedin"></span></a>
                        </div>
                    </div>
                    <h3 class="fs-9 fs-md-8 text-success fw-bold mb-1">Nyota Uhura</h3>
                    <h5 class="text-black fs-10 fs-md-9 fw-medium text-capitalize mb-3">Mercadotecnia</h5>
                    <p class="fs-10 fs-md-9 fs-xxl-8 text-primary lh-xl mb-0 line-clamp-2">Arroja lejos las nubes grises del pasado que te persiguen...</p>
                </div>
                <div class="col-12 col-md-6 col-lg-4 px-3 text-center mb-5 mb-lg-0">
                    <div class="position-relative w-75 w-md-100 mx-auto mb-2">
                        <img class="w-100 team-hero-image" src="views/assets/img/team/team/3.png" alt="" />
                        <div class="social-icons">
                            <a href="#!"> <span class="uil uil-facebook"></span></a>
                            <a href="#!"> <span class="uil uil-instagram-alt"></span></a>
                            <a href="#!"> <span class="uil uil-linkedin"></span></a>
                        </div>
                    </div>
                    <h3 class="fs-9 fs-md-8 text-success fw-bold mb-1">Hikaru Sulu</h3>
                    <h5 class="text-black fs-10 fs-md-9 fw-medium text-capitalize mb-3">Director Financiero</h5>
                    <p class="fs-10 fs-md-9 fs-xxl-8 text-primary lh-xl mb-0 line-clamp-2">No todo es genial en la vida, pero aún podemos encontrar belleza en ella.</p>
                </div>
                <div class="col-12 col-md-6 col-lg-4 px-3 text-center mb-5 mb-lg-0">
                    <div class="position-relative w-75 w-md-100 mx-auto mb-2">
                        <img class="w-100 team-hero-image" src="views/assets/img/team/team/2.png" alt="" />
                        <div class="social-icons">
                            <a href="#!"> <span class="uil uil-facebook"></span></a>
                            <a href="#!"> <span class="uil uil-instagram-alt"></span></a>
                            <a href="#!"> <span class="uil uil-linkedin"></span></a>
                        </div>
                    </div>
                    <h3 class="fs-9 fs-md-8 text-success fw-bold mb-1">Pavel Chekov</h3>
                    <h5 class="text-black fs-10 fs-md-9 fw-medium text-capitalize mb-3">Director de Tecnología</h5>
                    <p class="fs-10 fs-md-9 fs-xxl-8 text-primary lh-xl mb-0 line-clamp-2">Cuando no tienes miedo puedes experimentar la verdadera alegría.</p>
                </div>
                <div class="col-12 col-md-6 col-lg-4 px-3 text-center mb-5 mb-lg-0">
                    <div class="position-relative w-75 w-md-100 mx-auto mb-2">
                        <img class="w-100 team-hero-image" src="views/assets/img/team/team/1.png" alt="" />
                        <div class="social-icons">
                            <a href="#!"> <span class="uil uil-facebook"></span></a>
                            <a href="#!"> <span class="uil uil-instagram-alt"></span></a>
                            <a href="#!"> <span class="uil uil-linkedin"></span></a>
                        </div>
                    </div>
                    <h3 class="fs-9 fs-md-8 text-success fw-bold mb-1">Leonard McCoy</h3>
                    <h5 class="text-black fs-10 fs-md-9 fw-medium text-capitalize mb-3">Recursos Humanos</h5>
                    <p class="fs-10 fs-md-9 fs-xxl-8 text-primary lh-xl mb-0 line-clamp-2">Hagamos un bonito árbol frondoso.</p>
                </div>
            </div>
        </div>

    </section>

    <!-- Sección de contadores -->
    <section class="mb-8">
        <div class="row g-4">
            <div class="col-12 col-lg-4 text-center"><img style="height: 9vh; width: 6vw" class="mb-3 icono-contador" src="views/img/Icon_contador_1.png" alt="" />
                <h1 id="contador-viajes-totales" class="text-secondary fs-4 fs-lg-3 fs-xl-2 counter-delivared" data-countup='{"endValue":<?= $users[0]->contadores ?>}' style="font-variant-numeric: lining-nums proportional-nums;">0</h1>
                <p class="text-success fs-7 fs-xl-6 fw-bold mb-0">
                    Viajes <br class="d-none d-xl-block d-xxl-none" /> totales</p>
            </div>
            <div class="col-12 col-lg-4 text-center"><img style="height: 9vh; width: 6vw" class="mb-3 icono-contador" src="views/img/Icon_contador_2.png" alt="" />
                <h1 id="contador-usuarios" class="text-secondary fs-4 fs-lg-3 fs-xl-2" data-countup='{"endValue":<?= $users[1]->contadores ?>}' style="font-variant-numeric: lining-nums proportional-nums;"> 0</h1>
                <p class="text-success fs-7 fs-xl-6 fw-bold mb-0">
                    Usuarios <br class="d-none d-xl-block d-xxl-none" /> </p>
            </div>
            <div class="col-12 col-lg-4 text-center"><img style="height: 9vh; width: 6vw" class="mb-3 icono-contador" src="views/img/Icon_contador_3.png" alt="" />
                <h1 id="contador-vehiculos" class="text-secondary fs-4 fs-lg-3 fs-xl-2" data-countup='{"endValue":<?= $users[2]->contadores ?>}' style="font-variant-numeric: lining-nums proportional-nums;"> 0</h1>
                <p class="text-success fs-7 fs-xl-6 fw-bold mb-0">
                    Vehículos <br class="d-none d-xl-block d-xxl-none" /> </p>
            </div>
        </div>
    </section>


</div>


<!-- Modal registrarse/loguearse -->
<div style="margin-top:15vh; height:80vh" class="modal fade" id="Registro-Logueo" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 p-5">

            <section id="registro-login" class="text-center text-lg-start">

                <?php if (isset($_SESSION['usuario_id'])) : ?>

                    <!-- Button trigger modal -->
                    <button type="button" class="border-0 bg-transparent col-6 d-block m-auto" data-bs-toggle="modal" data-bs-target="#SelecciónRolUsuario">
                        <div class="card border border-dark text-center card-rol" style="width:100%">
                            <img style="width:8vw; padding-top: 20px" src="views/img/gato_amarillo_seleccion_de_rol.png" class="card-img-top m-auto" alt="...">
                            <div class="card-body">
                                <h3 class="titulo p-2">Elegir rol</h3>
                            </div>
                        </div>
                    </button>

                <?php else : ?>

                    <div class="col-2 pestaña-formulario-registro-login p-1 d-flex justify-content-around">
                        <button onclick="MostrarFormulario(0)" id="btn_pestaña_0" class="btn rounded-0 bg-secondary">No tengo una cuenta</button>
                        <button onclick="MostrarFormulario(1)" id="btn_pestaña_1" class="btn rounded-0 bg-outline-secondary">¡Ya tengo una cuenta!</button>
                    </div>

                    <form class="p-5 formulario-registro-login" id="formularios_registro_y_login" action="#" method="post">

                        <div class="mb-3">
                            <h2 class="titulo">¡Registrate ya!</h2>
                        </div>
                        <p class="text-danger visor-de-error-general"></p>


                        <div class="mb-3">
                            <label for="usuario" class="form-label">Usuario</label>
                            <input data-codigo="0" type="text" class="form-control" name="usuario" id="usuario">
                            <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="0"></ul>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input data-codigo="1" type="password" class="form-control" name="password" id="password" autocomplete="current-password">
                            <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="1"></ul>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input data-codigo="2" type="text" class="form-control" name="email" id="email" autocomplete="username">
                            <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="2"></ul>
                        </div>

                        <div class="mb-3">
                            <label for="tlf" class="form-label">Teléfono</label>
                            <input data-codigo="3" type="text" class="form-control" name="tlf" id="tlf">
                            <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="3"></ul>
                        </div>

                        <div class="mb-3">

                            <button type="button" id="btn-registrase" class="btn bg-secondary">Registrarse</button>
                            <button type="button" class="btn bg-secondary" data-bs-dismiss="modal">Cerrar</button>


                        </div>

                    </form>

                <?php endif ?>

            </section>


        </div>
    </div>
</div>


<!-- Modal seleccion de rol -->
<div style="margin-top:15vh; height:80vh; max-height: 1000px" class="modal fade" id="SelecciónRolUsuario" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4">

            <form action="inicio" method="post">

                <div class="modal-header">
                    <h1 class="modal-title fs-5 titulo" id="staticBackdropLabel">Selecciona el rol para acceder</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body d-flex justify-content-around">

                    <div id="card-rol-0" class="card border border-dark text-center card-rol" onclick="FijarRol(0)">
                        <img style="width:8vw" src="views/img/gato_amarillo_rol_conductor.png" class="card-img-top m-auto" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Conductor</h5>
                        </div>
                    </div>

                    <div id="card-rol-1" class="card border border-dark text-center card-rol" onclick="FijarRol(1)">
                        <img style="width:8vw" src="views/img/gato_amarillo_rol_cliente.png" class="card-img-top m-auto" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Cliente</h5>
                        </div>
                    </div>

                    <input value="conductor" class="d-none" type="radio" name="rol" id="rol-0">
                    <input value="cliente" class="d-none" type="radio" name="rol" id="rol-1">
                    <input type="hidden" name="rol_id" id="rol_id" value="0">

                </div>
                <div class="modal-footer">
                    <button class="btn bg-secondary">Entrar</button>
                    <button type="button" class="btn bg-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>

            </form>

        </div>
    </div>
</div>
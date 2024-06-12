<button class="btn scroll-to-top" data-scroll-top="data-scroll-top"><span class="uil uil-angle-up text-white"></span></button>
<footer class="Footer" style="background-image: url('views/assets/img/illustrations/BOTTOM.png')">
    <div class="pb-x1 px-3 px-lg-0">
        <div class="container">
            <div class="row align-items-end g-4 g-sm-6">
                <div class="col-6 col-md-4">
                    <div class="mb-6 mb-md-8">
                        <a class="navbar-brand me-lg-auto cursor-pointer" href="#page-top"><img class="w-50 w-sl-100 img-fluid" src="views/img/Logo.png" alt="" /></a>
                    </div>
                    <div>


                        <?php if (isset($_SESSION['usuario_id'])) : ?>

                            <?php if (isset($_SESSION['rol']) || isset($_POST['rol'])) : ?>

                                <?php if ($modulo == "chat") : ?>

                                    <!-- <li class="nav-item"> <a class="nav-link nav-bar-item px-0" href="#ir-abajo" title="Ir abajo">Ir abajo</a></li> -->

                                <?php else : ?>

                                    <?php $rol = (isset($_SESSION['rol'])) ? $_SESSION['rol'] : $_POST['rol']; ?>

                                    <?php if ($rol == "conductor") : ?>


                                        <div class="mb-2"> <a class="links" href="#vehiculos">Vehículos</a></div>
                                        <div class="mb-2"> <a class="links" href="#mis-publicaciones">Mis publicaciones</a></div>

                                        <form id="cambiar_rol" class="d-inline-block cursor-pointer" action="inicio" method="post">

                                            <div class="mb-2"> <a class="links" onclick="$('#cambiar_rol').submit()">Cambiar a cliente</a></div>

                                            <input value="cliente" type="hidden" name="rol">
                                            <input type="hidden" name="rol_id" id="rol_id" value="2">

                                        </form>


                                    <?php elseif ($rol == "cliente") : ?>

                                        <div class="mb-2"> <a class="links" href="#publicaciones">Publicaciones</a></div>
                                        <div class="mb-2"> <a class="links" href="#reservas">Reservas</a></div>
                                        <form id="cambiar_rol" class="d-inline-block cursor-pointer" action="inicio" method="post">

                                            <div class="mb-2"> <a class="links" onclick="$('#cambiar_rol').submit()">Cambiar a conductor</a></div>
                                            <input value="conductor" type="hidden" name="rol">
                                            <input type="hidden" name="rol_id" id="rol_id" value="1">

                                        </form>


                                    <?php endif ?>

                                <?php endif ?>

                            <?php else : ?>

                                <div class="mb-2"> <a class="links" href="#conecta-con-otros">Conecta con otros</a></div>
                                <div class="mb-2"> <a class="links" href="#sobre-nosotros">Sobre nosotros</a></div>
                                <div class="mb-2"> <a class="links" onclick="$('#SelecciónRolUsuario').modal('show')">Seleccionar rol</a></div>

                            <?php endif ?>


                        <?php else : ?>

                            <div class="mb-2"> <a class="links" href="#conecta-con-otros">Conecta con otros</a></div>
                            <div class="mb-2"> <a class="links" href="#sobre-nosotros">Sobre nosotros</a></div>

                        <?php endif ?>




                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="mb-3 mb-md-5">
                        <h3 class="fs-9 fs-md-8 fw-bold mb-0" style="color: #FFF0D3;">Cuenta de usuario</h3>
                    </div>
                    <div>

                        <?php if (isset($_SESSION['usuario_id'])) : ?>

                            <div class="mb-2"> <a class="links" href="cerrar-sesion">Cerrar sesión</a></div>

                        <?php else : ?>

                            <div class="mb-2"> <a class="links" onclick="$('#Registro-Logueo').modal('show')">Registro/Login</a></div>

                        <?php endif ?>

                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="row g-4 g-sm-6 g-md-0">
                        <div class="col-6 col-md-12 mb-md-7">
                            <h3 class="fs-9 fs-md-8 fw-bold mb-3" style="color: #FFF0D3;">Siguenos</h3>
                            <div class="d-flex align-items-center"> <a class="social-icon me-2" href="#!"><span class="uil uil-facebook fs-8"></span></a><a class="social-icon me-2" href="#!"><span class="uil uil-linkedin fs-8"></span></a><a class="social-icon me-2" href="#!"><span class="uil uil-youtube fs-8"></span></a><a class="social-icon" href="#!"><span class="uil uil-twitter fs-8"></span></a></div>
                        </div>
                        <div class="col-6 col-md-12">
                            <div class="mb-3">
                                <p class="fs-9 fs-md-8 fw-bold lh-nomal mb-0" style="color: #FFF0D3;"> Contacto </p>
                            </div>
                            <div class="fs-10 fs-md-9">
                                <p class="mb-0 text-white opacity-70"> email: alexander.martin.lopez@gmail.com </p>
                                <p class="mb-0 text-white opacity-70"> tlf: 123456789</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-success py-2 py-md-3 position-relative terms-condition">
        <div class="overley-background"></div>
        <div class="container py-12 text-div text-md-center"><a class="links ms-md-4"> Web creada por Alexander Martín López </a></div>
    </div>
</footer>
</div>
</div>
</main>
<!-- ===============================================-->
<!--    End of Main Content-->
<!-- ===============================================-->


<!-- Añade el contenido automáticamente, según la configuración de config.php -->
<?= TemplateController::ctrAddContentToFooter() ?>

<!-- ===============================================-->
<!--    JavaScripts-->
<!-- ===============================================-->
<script src="views/vendors/popper/popper.min.js"></script>
<script src="views/vendors/bootstrap/bootstrap.min.js"></script>
<script src="views/vendors/is/is.min.js"></script>
<script src="views/vendors/countup/countUp.umd.js"></script>
<script src="views/vendors/swiper/swiper-bundle.min.js"></script>
<script src="views/vendors/lodash/lodash.min.js"></script>
<script src="https://polyfill.io/v3/polyfill.min.js?features=window.scroll"></script>
<script src="views/vendors/list.js/list.min.js"></script>
<script src="views/assets/js/theme.js"></script>


<!-- INICIO SCRIPTS PARA INTEGRAR TOMTOM -->

<!-- CDN API tomtom v6.15.0 -->
<script src="https://api.tomtom.com/maps-sdk-for-web/cdn/6.x/6.15.0/maps/maps-web.min.js"></script>

<!-- Configuración y mapa base de tomtom -->
<script src="views/js_tomtom/tomtom.js"></script>

<!-- CDNs de scripts necesarios para el SearchBox -->
<script src="https://api.tomtom.com/maps-sdk-for-web/cdn/plugins/SearchBox/3.1.3-public-preview.0/SearchBox-web.js"></script>
<script src="https://api.tomtom.com/maps-sdk-for-web/cdn/6.x/6.1.2-public-preview.15/services/services-web.min.js"></script>

<!-- Configuración y integración de SearchBox de tomtom -->
<script src="views/js_tomtom/tomtom_searchbox.js"></script>

<!-- Código puntos para pintar la ruta en el mapa -->
<script src="views/js_tomtom/tomtom_routewaypoints.js"></script>


<!-- FIN SCRIPTS PARA INTEGRAR TOMTOM -->

<script>
    $(document).ready(function() {
        $('#registrar-publicacion').fadeOut(1);
    });
</script>

<!-- Mi script -->
<script type="text/javascript" src="views/js/myjs_inicio.js"></script>

</body>

</html>
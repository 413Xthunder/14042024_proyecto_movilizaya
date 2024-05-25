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
                        <div class="mb-2"> <a class="links" href="#">home</a></div>
                        <div class="mb-2"> <a class="links" href="#about">about</a></div>
                        <div class="mb-2"> <a class="links" href="#products">catalog</a></div>
                        <div class="mb-2"> <a class="links" href="#review">
                                review
                            </a></div><a class="links" href="#support">
                            support
                        </a>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="mb-3 mb-md-5">
                        <h3 class="fs-9 fs-md-8 fw-bold mb-0" style="color: #FFF0D3;">User Account</h3>
                    </div>
                    <div>
                        <div class="mb-2"> <a class="links" href="#!">sign up</a></div>
                        <div class="mb-2"> <a class="links" href="#!">log in </a></div>
                        <div class="mb-2"> <a class="links" href="#!">edit profile</a></div>
                        <div class="mb-2"> <a class="links" href="#!">
                                history
                            </a></div><a class="links" href="#!">
                            refund
                        </a>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="row g-4 g-sm-6 g-md-0">
                        <div class="col-6 col-md-12 mb-md-7">
                            <h3 class="fs-9 fs-md-8 fw-bold mb-3" style="color: #FFF0D3;">Follow Us At</h3>
                            <div class="d-flex align-items-center"> <a class="social-icon me-2" href="#!"><span class="uil uil-facebook fs-8"></span></a><a class="social-icon me-2" href="#!"><span class="uil uil-linkedin fs-8"></span></a><a class="social-icon me-2" href="#!"><span class="uil uil-youtube fs-8"></span></a><a class="social-icon" href="#!"><span class="uil uil-twitter fs-8"></span></a></div>
                        </div>
                        <div class="col-6 col-md-12">
                            <div class="mb-3">
                                <p class="fs-9 fs-md-8 fw-bold lh-nomal mb-0" style="color: #FFF0D3;"> Contact </p>
                            </div>
                            <div class="fs-10 fs-md-9">
                                <p class="mb-0 text-white opacity-70"> Obito Uchiha</p>
                                <p class="mb-0 text-white opacity-70"> Konoha, Leaf Village</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-success py-2 py-md-3 position-relative terms-condition">
        <div class="overley-background"></div>
        <div class="container py-12 text-div text-md-end"><a class="links ms-md-4" href="#!" title="F.A.Q"> F.A.Q </a><a class="links ms-3 ms-md-4" href="#!" title="Cookies Policy"> Cookies Policy</a><a class="links ms-3 ms-md-4" href="#!" title="Legal Terms"> Legal Terms </a><a class="links ms-3 ms-md-4" href="#!" title="Privacy Policy"> Privacy Policy</a></div>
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

<!-- Jquery -->
<script src='https://code.jquery.com/jquery-3.6.0.min.js'></script>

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
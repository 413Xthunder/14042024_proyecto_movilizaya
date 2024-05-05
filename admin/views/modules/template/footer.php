<aside id="sidebar-right" class="sidebar-right">
    <div class="nano">
        <div class="nano-content">
            <a href="#" class="mobile-close visible-xs">
                Collapse <i class="fa fa-chevron-right"></i>
            </a>

            <div class="sidebar-right-wrapper">

                <div class="sidebar-widget widget-calendar">
                    <h6>Upcoming Tasks</h6>
                    <div data-plugin-datepicker data-plugin-skin="dark"></div>

                    <ul>
                        <li>
                            <time datetime="2016-04-19T00:00+00:00">04/19/2016</time>
                            <span>Company Meeting</span>
                        </li>
                    </ul>
                </div>

                <div class="sidebar-widget widget-friends">
                    <h6>Friends</h6>
                    <ul>
                        <li class="status-online">
                            <figure class="profile-picture">
                                <img src="views/assets/images/!sample-user.jpg" alt="Joseph Doe" class="img-circle">
                            </figure>
                            <div class="profile-info">
                                <span class="name">Joseph Doe Junior</span>
                                <span class="title">Hey, how are you?</span>
                            </div>
                        </li>
                        <li class="status-online">
                            <figure class="profile-picture">
                                <img src="views/assets/images/!sample-user.jpg" alt="Joseph Doe" class="img-circle">
                            </figure>
                            <div class="profile-info">
                                <span class="name">Joseph Doe Junior</span>
                                <span class="title">Hey, how are you?</span>
                            </div>
                        </li>
                        <li class="status-offline">
                            <figure class="profile-picture">
                                <img src="views/assets/images/!sample-user.jpg" alt="Joseph Doe" class="img-circle">
                            </figure>
                            <div class="profile-info">
                                <span class="name">Joseph Doe Junior</span>
                                <span class="title">Hey, how are you?</span>
                            </div>
                        </li>
                        <li class="status-offline">
                            <figure class="profile-picture">
                                <img src="views/assets/images/!sample-user.jpg" alt="Joseph Doe" class="img-circle">
                            </figure>
                            <div class="profile-info">
                                <span class="name">Joseph Doe Junior</span>
                                <span class="title">Hey, how are you?</span>
                            </div>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</aside>

</section>

<!-- Añade el contenido automáticamente, según la configuración de config.php -->
<?= TemplateController::ctrAddContentToFooter() ?>
<!-- Vendor -->
<!-- <script src="views/assets/vendor/bootstrap/js/bootstrap.js"></script> -->
<!-- <script src="views/assets/vendor/nanoscroller/nanoscroller.js"></script> -->

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>

<!-- Modales plantilla -->
<script src="views/assets/vendor/magnific-popup/jquery.magnific-popup.js"></script>
<script src="views/assets/javascripts/ui-elements/examples.modals.js"></script>

<!-- Apex charts -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="views/js/apexchart.js"></script>

<!-- Theme Base, Components and Settings -->
<script src="views/assets/javascripts/theme.js"></script>

<!-- Mi script para datatables -->
<script src="views/js/datatable.js"></script>

<!-- js con funciones generales -->
<script src="views/js/myjs_general.js"></script>

<!-- Cargo mi script, si existe, hecho exclusivamente para la página que se carga -->
<?php if (file_exists("views/js/myjs_$modulo.js")): ?>
    <script src="views/js/myjs_<?= $modulo ?>.js"></script>
<?php endif ?>

</body>

</html>
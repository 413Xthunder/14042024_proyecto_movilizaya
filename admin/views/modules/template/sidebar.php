<!-- start: sidebar -->
<aside id="sidebar-left" class="sidebar-left">

    <div class="sidebar-header">
        <div class="sidebar-title">
            Navegación
        </div>
        <div class="sidebar-toggle hidden-xs" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle">
            <i class="fa fa-bars" aria-label="Toggle sidebar"></i>
        </div>
    </div>

    <div class="nano">
        <div class="nano-content">
            <nav id="menu" class="nav-main" role="navigation">

                <ul class="nav nav-main">
                    <li class="nav-active col-12">
                        <a href="inicio">
                            <i class="fa fa-home" aria-hidden="true"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-active col-12">
                        <a href="usuarios">
                            <i class="fa fa-user" aria-hidden="true"></i>
                            <span>Usuarios</span>
                        </a>
                    </li>

                    <li class="nav col-12">
                        <a href="especificaciones">
                            <i class="fa fa-tag" aria-hidden="true"></i>
                            <span>Especificaciones</span>
                        </a>
                    </li>

                    <li class="nav col-12">
                        <a href="cerrar-sesion">
                            <i class="fa fa-eject" aria-hidden="true"></i>
                            <span>Cerrar sesión</span>
                        </a>
                    </li>



                </ul>
            </nav>


        <script>
            // Maintain Scroll Position
            if (typeof localStorage !== 'undefined') {
                if (localStorage.getItem('sidebar-left-position') !== null) {
                    var initialPosition = localStorage.getItem('sidebar-left-position'),
                        sidebarLeft = document.querySelector('#sidebar-left .nano-content');

                    sidebarLeft.scrollTop = initialPosition;
                }
            }
        </script>


    </div>

</aside>
<!-- end: sidebar -->
<div class="container" data-bs-target="#navbar-top" data-bs-spy="scroll" tabindex="0">

    <h1>CONDUCTOR</h1>
    <img style="width:8vw" src="views/img/gato_amarillo_rol_conductor.png" class="card-img-top m-auto" alt="...">

    <section class="mb-9 mb-lg-10 mb-xxl-11 text-center text-lg-start mt-9">

        <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="6000">
                    <img style="width: 100%; height:70vh" src="https://www.copiamuseo.com/wp-content/uploads/2024/02/gatos.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item" data-bs-interval="6000">
                    <img style="width: 100%; height:70vh" src="https://cdn.royalcanin-weshare-online.io/fSI-PmYBaxEApS7LXAYi/v1/ec34h-tips-for-training-your-kitten-hero-cat" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item" data-bs-interval="6000">
                    <img style="width: 100%; height:70vh" src="https://s1.elespanol.com/2021/02/06/curiosidades/mascotas/556955529_172216847_1706x960.jpg" class="d-block w-100" alt="...">
                </div>
            </div>
        </div>

    </section>

    <section class="mb-9 mb-lg-10 mb-xxl-11 text-center text-lg-start mt-9">


        <form class="p-5 formulario-registro-login" action="#" method="post">

            <div class="mb-3">
                <h2 class="titulo">Registra tu vehículo</h2>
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

            </div>

        </form>

    </section>

</div>
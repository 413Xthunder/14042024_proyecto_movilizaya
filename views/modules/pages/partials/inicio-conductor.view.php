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

    <section class="mb-9 mb-lg-10 mb-xxl-11 text-center text-lg-start mt-9" id="registrar-vehiculo">


        <form class="p-5 formulario-registro-login" action="#" method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <h2 class="titulo">Registra tu vehículo</h2>
            </div>
            <p class="text-danger visor-de-error-general"></p>


            <div class="mb-3">
                <label for="matricula" class="form-label">Matrícula</label>
                <input data-codigo="0" type="text" class="form-control" name="matricula" id="matricula">
                <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="0"></ul>
            </div>

            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo</label>
                <select data-codigo="1" name="tipo" class="form-select" aria-label="Default select example">
                    <option value="" selected>Selecciona tipo de vehículo</option>
                    <option>Turismo</option>
                    <option>Mixto adaptable</option>
                </select>
                <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="1"></ul>
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea data-codigo="2" class="form-control" name="descripcion" id="descripcion" rows="3"></textarea>
                <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="2"></ul>
            </div>

            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="registrarvehiculo-switch">
                    <label class="form-check-label" for="flexSwitchCheckDefault">Mi ya vehículo ha pasado su primera ITV</label>
                </div>
            </div>

            <div id="registrarvehiculo-contenedor" class="mb-3 d-none">
                <label for="fecha_ultima_revision" class="form-label">Fecha última ITV</label>
                <input data-codigo="3" type="date" class="form-control" name="fecha_ultima_revision" id="fecha_ultima_revision" disabled>
                <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="3"></ul>
            </div>

            <div class="mb-3">
                <label for="fecha_matriculacion" class="form-label">Fecha matriculación</label>
                <input data-codigo="4" type="date" class="form-control" name="fecha_matriculacion" id="fecha_matriculacion">
                <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="4"></ul>
            </div>

            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen</label><br>
                <input id="registrarvehiculo-file" data-codigo="5" type="file" class="form-control d-none" name="imagen" id="imagen" onchange="PrevisualizarImagen(this.form,0)">
                <button id="registrarvehiculo-boton-file" type="button" class="btn bg-outline-secondary" onclick="$('#registrarvehiculo-file').click()">¡Selecciona una foto de tu vehículo!</button>
                <div class="mt-3" data-visor-preview="0"></div>
                <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="5"></ul>
            </div>

            <div class="mb-3 row justify-content-center">
                <label for="fecha_matriculacion" class="form-label">¡Ponle alguna etiqueta a tu vehículo!</label>
                <?php foreach ($especificacion as $EspData) : ?>

                    <input value="<?= $EspData->id ?>" name="especificaciones[]" type="checkbox" class="btn-check" id="btn-check-<?= $EspData->id ?>" autocomplete="off">
                    <label class="btn btn-secondary col-3 mx-1" for="btn-check-<?= $EspData->id ?>"><?= $EspData->especificacion ?></label>

                <?php endforeach ?>
            </div>

            <div class="mb-3">

                <button type="button" id="btn-registrar-vehiculo" class="btn bg-secondary">Registrar</button>

            </div>

        </form>

    </section>

</div>
<div class="container" data-bs-target="#navbar-top" data-bs-spy="scroll" tabindex="0">

    <section class="mb-9 mb-lg-10 mb-xxl-11 text-center text-lg-start mt-9" id="tus-vehiculo">
        <div class="mb-3">
            <h2 class="titulo">Mis vehículo</h2>
        </div>

        <div class="row justify-content-center">

            <?php if (count($vehicle) > 0) : ?>

                <div class="accordion" id="AcordeonVehiculos">


                    <?php foreach ($vehicle as $vehData) : ?>

                        <div id="acordeon-<?= $vehData['id'] ?>" class="accordion-item mb-3 rounded-4">
                            <h2 class="accordion-header rounded-top-4">
                                <button class="accordion-button bg-primary rounded-top-4" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse-<?= $vehData['id'] ?>" aria-expanded="true" aria-controls="panelsStayOpen-collapse-<?= $vehData['id'] ?>">
                                    <img style="width:6vw" class="rounded-circle" src="views/img/vehiculos/<?= $vehData['imagen'] ?>" alt="" />
                                    <h4 class="ms-2"><b>Matrícula:</b> <?= $vehData['matricula'] ?></h4>
                                </button>
                            </h2>
                            <div id="panelsStayOpen-collapse-<?= $vehData['id'] ?>" class="accordion-collapse collapse">
                                <div class="accordion-body rounded-bottom-4" style="border: 2px solid #fce2af">

                                    <div class="row">

                                        <div class="col-6">

                                            <p><b>Descripcion: </b><?= $vehData['descripcion'] ?></p>
                                            <p><b>Tipo: </b><?= $vehData['tipo'] ?></p>
                                            <p><b>Fecha matriculación:</b> <?= date('d/m/Y', strtotime($vehData['fecha_matriculacion'])) ?></p>
                                            <p><b>Fecha última revisión:</b> <?= ($vehData['fecha_ultima_revision']) ? date('d/m/Y', strtotime($vehData['fecha_ultima_revision'])) : null ?></p>
                                            <p><b>Fecha estimada de la siguiente ITV:</b> <?= date('d/m/Y', strtotime($vehData['fecha_estimada_siguiente_revision'])) ?></p>

                                        </div>

                                        <div class="col-6">

                                            <p><b>Especificaciones (<?= count($vehData['especificaciones']) ?>):</b> </p>

                                            <?php foreach ($vehData['especificaciones'] as $espData) : ?>

                                                <button style="cursor: default" type="button" class="btn bg-secondary m-1 col-5"><?= $espData ?></button>

                                            <?php endforeach ?>

                                        </div>

                                        <button class="col mx-2 my-2 btn btn-warning" onclick="AbrirFormularioEdicionVehiculo('<?= $vehData['id'] ?>')">Editar</button>
                                        <button class="col mx-2 my-2 btn btn-danger" onclick="EliminarVehiculo('<?= $vehData['id'] ?>')">Eliminar</button>

                                        <p class="visor-de-error-general"></p>

                                    </div>

                                </div>
                            </div>
                        </div>

                    <?php endforeach ?>


                </div>

            <?php else : ?>
                <div class="d-inline-block" id="sin-vehiculo">
                    <h4 class="text-center">No tienes ningún vehículo...</h4>
                    <img class="d-block mx-auto" style="width: 20%" src="views/img/gato_amarillo_sin_registros.png" alt="">
                </div>
            <?php endif ?>

            <div class="d-flex justify-content-center mt-3">
                <button class="btn btn-gradient fs-8 d-inline-flex" id="btn-entrar" onclick="$('#registro-vehiculo').modal('show')"><span>Nuevo vehículo</span></button>
            </div>

        </div>





    </section>

    <section class="mb-9 mb-lg-10 mb-xxl-11 text-center text-lg-start mt-9" id="tus-publicaciones">

        <div class="mb-3">
            <h2 class="titulo">Mis publicaciones</h2>
        </div>

        <div class="row justify-content-center">


            <?php foreach ($posts as $post) : ?>

                <div class="product-card swiper-slide col-3 mx-5 p-0" style="background:cornsilk; min-height: 35vh">
                    <div class="product-card-top pb-1" style="min-height: 35vh">
                        <img style="width: 90%" class="rounded-3 my-auto mx-auto" src="views/img/vehiculos/<?= $post->vehiculo_imagen ?>" alt="">
                        <div class="add-section bg-secondary">
                            <a class="fis-10 fs-md-9 d-flex flex-column flex-xl-row align-items-center" href="#!"><span class="uil uil-file-heart me-1 align-middle"></span>Editar </a>
                            <a class="fs-10 fs-md-9 d-flex flex-column flex-xl-row align-items-center text-success fw-bold" href="#!"><span class="uil uil-shopping-cart me-1 align-middle"></span>Eliminar</a>
                        </div>
                    </div>
                    <div class="d-flex flex-column gap-x1 p-x1 pb-5 product-card-body">
                        <h6 class="text-success fw-semi-bold text-center line-clamp-2 fs-8 fs-md-11 fs-xxl-7">
                            <b style="font-size: 0.6em"><?= $post->origen ?></b> - <b style="font-size: 0.6em"><?= $post->destino ?></b> <span style="font-size: 0.5em"> </span><br>
                            <span style="font-size: 0.5em"> <?= date('d/m/Y', strtotime($post->fecha)) ?> - </span> <span style="font-size: 0.5em"> <?= $post->hora ?> </span>
                        </h6>
                        <p class="text-dark fs-10 fs-md-9 fs-xl-8 text-capitalize lh-xl mb-0 line-clamp-3"><?= ($post->info_adicional) ? $post->info_adicional : "Sin información adicional..." ?></p>
                    </div>
                </div>

            <?php endforeach ?>

        </div>

        <div class="d-flex justify-content-center mt-3">
            <button class="btn btn-gradient fs-8 d-inline-flex" id="btn-entrar" onclick="$('#new-publicacion').modal('show')"><span>Nueva publicación</span></button>
        </div>

    </section>

</div>


<!-- Modal registrar vehiculo -->
<div class="modal fade" id="registro-vehiculo" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 p-5">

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
                        <input data-codigo="5" type="file" class="form-control d-none registrarvehiculo-file" name="imagen" id="new-imagen-preview" onchange="PrevisualizarImagen(this.form,0)">
                        <button id="registrarvehiculo-boton-file" type="button" class="btn bg-outline-secondary" onclick="$('#new-imagen-preview').click()">¡Selecciona una foto de tu vehículo!</button>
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
                        <button type="button" class="btn bg-secondary" data-bs-dismiss="modal">Close</button>


                    </div>

                </form>

            </section>


        </div>
    </div>
</div>

<!-- Modal editar vehiculo -->
<div class="modal fade" id="edicion-vehiculo" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 p-5">

            <section class="mb-9 mb-lg-10 mb-xxl-11 text-center text-lg-start mt-9" id="registrar-vehiculo">


                <form id="formularioEdicionVehiculo" method="post" action="#" class="p-5 formulario-registro-login" enctype="multipart/form-data">

                    <div class="mb-3">
                        <h2 class="titulo">Editar tu vehículo</h2>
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

                    <div id="registrarvehiculo-contenedor" class="mb-3">
                        <label for="fecha_ultima_revision" class="form-label">Fecha última ITV</label>
                        <input data-codigo="3" type="date" class="form-control" name="fecha_ultima_revision" id="fecha_ultima_revision">
                        <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="3"></ul>
                    </div>

                    <div class="mb-3">
                        <label for="fecha_matriculacion" class="form-label">Fecha matriculación</label>
                        <input data-codigo="4" type="date" class="form-control" name="fecha_matriculacion" id="fecha_matriculacion">
                        <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="4"></ul>
                    </div>

                    <div class="mb-3">
                        <label for="imagen" class="form-label">Imagen</label><br>
                        <input data-codigo="5" type="file" class="form-control d-none registrarvehiculo-file" name="imagen" id="edit-imagen-preview" onchange="PrevisualizarImagen(this.form,0)">
                        <button id="registrarvehiculo-boton-file" type="button" class="btn bg-secondary" onclick="$('#edit-imagen-preview').click()">Cambiar foto...</button>
                        <div class="mt-3" data-visor-preview="0"></div>
                        <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="5"></ul>
                    </div>

                    <div class="mb-3 row justify-content-center">
                        <label for="fecha_matriculacion" class="form-label">¡Ponle alguna etiqueta a tu vehículo!</label>
                        <?php foreach ($especificacion as $EspData) : ?>

                            <input value="<?= $EspData->id ?>" name="especificaciones[]" type="checkbox" class="btn-check" id="btn-edit-check-<?= $EspData->id ?>" autocomplete="off">
                            <label class="btn btn-secondary col-3 mx-1" for="btn-edit-check-<?= $EspData->id ?>"><?= $EspData->especificacion ?></label>

                        <?php endforeach ?>
                    </div>

                    <input type="hidden" name="vehiculo_id">
                    <input type="hidden" name="imagen_original">

                    <div class="mb-3">

                        <button type="button" id="btn-editar-vehiculo" class="btn bg-secondary">Editar</button>
                        <button type="button" class="btn bg-secondary" data-bs-dismiss="modal">Close</button>


                    </div>

                </form>

            </section>


        </div>
    </div>
</div>

<!-- Modal nueva publicación -->
<div class="modal fade" id="new-publicacion" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 p-5">

            <section class="mb-9 mb-lg-10 mb-xxl-11 text-center text-lg-start mt-9" id="registrar-vehiculo">


                <form id="formularioEdicionVehiculo" method="post" action="#" class="p-5 formulario-registro-login" enctype="multipart/form-data">

                    <div class="mb-3">
                        <h2 class="titulo">Editar tu vehículo</h2>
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

                    <div id="registrarvehiculo-contenedor" class="mb-3">
                        <label for="fecha_ultima_revision" class="form-label">Fecha última ITV</label>
                        <input data-codigo="3" type="date" class="form-control" name="fecha_ultima_revision" id="fecha_ultima_revision">
                        <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="3"></ul>
                    </div>

                    <div class="mb-3">
                        <label for="fecha_matriculacion" class="form-label">Fecha matriculación</label>
                        <input data-codigo="4" type="date" class="form-control" name="fecha_matriculacion" id="fecha_matriculacion">
                        <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="4"></ul>
                    </div>

                    <div class="mb-3">
                        <label for="imagen" class="form-label">Imagen</label><br>
                        <input data-codigo="5" type="file" class="form-control d-none registrarvehiculo-file" name="imagen" id="edit-imagen-preview" onchange="PrevisualizarImagen(this.form,0)">
                        <button id="registrarvehiculo-boton-file" type="button" class="btn bg-secondary" onclick="$('#edit-imagen-preview').click()">Cambiar foto...</button>
                        <div class="mt-3" data-visor-preview="0"></div>
                        <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="5"></ul>
                    </div>

                    <div class="mb-3 row justify-content-center">
                        <label for="fecha_matriculacion" class="form-label">¡Ponle alguna etiqueta a tu vehículo!</label>
                        <?php foreach ($especificacion as $EspData) : ?>

                            <input value="<?= $EspData->id ?>" name="especificaciones[]" type="checkbox" class="btn-check" id="btn-edit-check-<?= $EspData->id ?>" autocomplete="off">
                            <label class="btn btn-secondary col-3 mx-1" for="btn-edit-check-<?= $EspData->id ?>"><?= $EspData->especificacion ?></label>

                        <?php endforeach ?>
                    </div>

                    <input type="hidden" name="vehiculo_id">
                    <input type="hidden" name="imagen_original">

                    <div class="mb-3">

                        <button type="button" id="btn-editar-vehiculo" class="btn bg-secondary">Editar</button>
                        <button type="button" class="btn bg-secondary" data-bs-dismiss="modal">Close</button>


                    </div>

                </form>

            </section>


        </div>
    </div>
</div>
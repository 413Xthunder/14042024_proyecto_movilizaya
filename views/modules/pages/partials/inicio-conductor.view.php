<div class="container" data-bs-target="#navbar-top" data-bs-spy="scroll" tabindex="0">

    <section class="mb-8 mt-8 text-center text-lg-start" id="vehiculos">

        <div class="mb-3">
            <h2 class="titulo">Vehículos</h2>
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
                    <img class="d-block mx-auto" style="width: 20%" src="views/img/gato_amarillo_sin_registros_1.png" alt="">
                </div>
            <?php endif ?>

            <div class="d-flex justify-content-center mt-3">
                <button class="btn btn-gradient fs-8 d-inline-flex" id="btn-entrar" onclick="$('#registro-vehiculo').modal('show')"><span>Nuevo vehículo</span></button>
            </div>


        </div>





    </section>

    <section class="mb-8 text-center text-lg-start" id="mis-publicaciones">

        <div class="mb-3">
            <h2 class="titulo">Mis publicaciones</h2>
        </div>

        <div id="publicaciones-cards" class="row justify-content-center">

            <?php if (count($posts) > 0) : ?>


                <?php foreach ($posts as $post) : ?>

                    <div id="card-publicacion-<?= $post->id ?>" class="product-card swiper-slide col-xl-3 col-lg-5 col-md-12 mx-5 p-0" style="background:cornsilk; min-height: 35vh">
                        <?php if (isset($bookin[$post->id])) : ?>

                            <span id="card-publicaciones-mensajes-sin-leer-<?= $bookin[$post->id]->usuario_id ?>"> </span>

                        <?php endif ?>

                        <div class="product-card-top pb-1" style="min-height: 35vh">
                            <img style="width: 90%; height:27vh" class="rounded-3 my-auto mx-auto" src="views/img/vehiculos/<?= $post->vehiculo_imagen ?>" alt="">

                            <div class="d-flex bg-secondary justify-content-center p-2 ps-3 pe-3">

                                <?php if (isset($bookin[$post->id])) : ?>

                                    <form id="btn-open-chat" target="blank" class="d-inline-block mx-auto" action="chat" method="post">
                                        <input type="hidden" name="receptor" value="<?= $bookin[$post->id]->usuario_id ?>">
                                        <input type="hidden" name="receptor_usuario" value="<?= $bookin[$post->id]->usuario ?>">
                                        <a style="font-size: 100%;" onclick="$('#btn-open-chat').submit()" class="titulo-hover cursor-pointer text-light fw-bolder d-flex"><span style="font-size: 100%;" class="uil uil-chat me-1 align-middle"></span>Chat </a>
                                        <!-- <div class="d-inline-block float ">
                                            
                                            </div> -->
                                    </form>


                                <?php endif ?>

                                <a style="font-size: 100%;" onclick="$('#<?= $post->id ?>').modal('show')" class="titulo-hover cursor-pointer text-light fw-bolder d-flex mx-auto"><span style="font-size: 100%;" class="uil uil-info-circle me-1"></span>+info</a>
                                <a style="font-size: 100%;" class="titulo-hover cursor-pointer text-light fw-bolder d-flex mx-auto" onclick="EliminarPublicacion('<?= $post->id ?>')"><span style="font-size: 100%;" class="uil uil-trash-alt me-1 align-middle"></span>Eliminar</a>

                            </div>
                        </div>
                        <div style="min-height: 0" class="d-flex flex-column h-fit-content product-card-body">
                            <h6 class="text-success  text-center fs-8 fs-md-11 fs-xxl-7">

                                <?php if (substr($post->origen, strpos($post->origen, ',') + 1, strpos(substr($post->origen, strpos($post->origen, ',') + 1), ',')) != substr($post->destino, strpos($post->destino, ',') + 1, strpos(substr($post->destino, strpos($post->destino, ',') + 1), ','))) : ?>

                                    <span style="font-size: 60%"><?= str_truncar(13, substr($post->origen, strpos($post->origen, ',') + 1, strpos(substr($post->origen, strpos($post->origen, ',') + 1), ','))) ?> - <?= str_truncar(13, substr($post->destino, strpos($post->destino, ',') + 1, strpos(substr($post->destino, strpos($post->destino, ',') + 1), ','))) ?> (<?= date('d-m', strtotime($post->fecha)) ?>) </span><br>

                                <?php else : ?>

                                    <span style="font-size: 60%"><?= str_truncar(13, substr($post->origen, strpos($post->origen, ',') + 1, strpos(substr($post->origen, strpos($post->origen, ',') + 1), ','))) ?> (<?= date('d-m', strtotime($post->fecha)) ?>) </span><br>

                                <?php endif ?>

                            </h6>


                            <div class="modal modal-xl fade" style="margin-top:24vh; height: 80vh" id="<?= $post->id ?>" tabindex="-1" aria-labelledby="<?= $post->id ?>Label" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-body p-3">

                                            <div class="row">

                                                <div class="col" style="width:fit-content ;border-right: 1px black solid">

                                                    <p class="ms-5 m-3"><b class="titulo">Origen: </b> <?= $post->origen ?> </p>
                                                    <hr class="ms-3">
                                                    <p class="ms-5 m-3"><b class="titulo">Destino: </b> <?= $post->destino ?> </p>
                                                    <hr class="ms-3">
                                                    <p class="ms-5 m-3"><b class="titulo">Fecha: </b> <?= date('d/m/Y', strtotime($post->fecha)) ?> </p>
                                                    <hr class="ms-3">
                                                    <p class="ms-5 m-3"><b class="titulo">Hora: </b> <?= date('H:m', strtotime($post->hora)) ?> </p>
                                                    <hr class="ms-3">
                                                    <p class="ms-5 m-3"><b class="titulo">Precio: </b> <?= number_format($post->precio, 2, ',', '.') ?> € </p>

                                                </div>

                                                <div class="col">

                                                    <p class="ms-5 m-3"><b class="titulo">Publicado por: </b> <?= $post->usuario ?> </p>
                                                    <hr class="ms-3">
                                                    <p class="ms-5 m-3">
                                                        <b class="titulo">Vehiculo: </b> <br>
                                                        <img style="width: 75%; height:27vh" class="rounded-3 d-block mx-auto mt-3" src="views/img/vehiculos/<?= $post->vehiculo_imagen ?>" alt="">

                                                    </p>

                                                </div>

                                                <div class="col-12">

                                                    <hr class="border border-dark">
                                                    <p class="ms-5 m-3"><b class="titulo">Información adicional: </b> <?= $post->info_adicional ?> </p>

                                                </div>


                                            </div>

                                        </div>
                                        <div class="modal-footer p-1">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>



                        </div>
                    </div>

                <?php endforeach ?>

            <?php else : ?>

                <div class="d-inline-block" id="sin-publicacion">
                    <?php if (count($vehicle) > 0) : ?>
                        <h4 id="txt-new-post" class="text-center">¡Aun no has publicado nada!</h4>
                    <?php else : ?>
                        <h4 id="txt-new-post" class="text-center">No puedes públicar sin no tienes vehículos</h4>
                    <?php endif ?>

                    <img class="d-block mx-auto" style="width: 22%" src="views/img/gato_amarillo_sin_registros_2.png" alt="">
                </div>

            <?php endif ?>

        </div>

        <div id="botonera-new-post" class="d-flex justify-content-center mt-3">
            <?php if (count($vehicle) > 0) : ?>

                <button class="btn btn-gradient fs-8 d-inline-flex" id="btn-publicacion-in" onclick="AlternarFormularioNuevaPublicacion(true)"><span>Nueva publicación</span></button>
                <button class="btn btn-gradient fs-8 d-none" id="btn-publicacion-out" onclick="AlternarFormularioNuevaPublicacion(false)"><span>Cancelar publicación</span></button>

            <?php endif ?>

        </div>

        <section class="text-center text-lg-start mt-8" id="registrar-publicacion">


            <form id="formularioNuevaPublicacion" method="post" action="#" class="p-5 formulario-registro-login" enctype="multipart/form-data">


                <div class="mb-3">
                    <h2 class="titulo">Nueva publicación</h2>
                </div>

                <p class="text-danger visor-de-error-general"></p>

                <div id="map" class="map mb-5">
                    <button type="button" id="clearMarkersButton" class="bg-secondary rounded-4">Limpiar Marcadores</button>
                </div>

                <div class="row justify-content-between mb-3">

                    <div class="mb-3 col">
                        <label for="origen" class="form-label">Origen</label>
                        <input data-codigo="0" type="text" class="form-control" name="origen" id="origen" readonly>
                    </div>
                    <div class="mb-3 col">
                        <label for="destino" class="form-label">Destino</label>
                        <input data-codigo="1" type="text" class="form-control" name="destino" id="destino" readonly>
                    </div>

                </div>

                <div class="row justify-content-between mb-3">
                    <div class="mb-3 col">
                        <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="0"></ul>
                    </div>
                    <div class="mb-3 col">
                        <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="1"></ul>
                    </div>
                </div>



                <input id="x_origen" type="hidden" name="x_origen">
                <input id="y_origen" type="hidden" name="y_origen">
                <input id="x_destino" type="hidden" name="x_destino">
                <input id="y_destino" type="hidden" name="y_destino">

                <div class="row justify-content-between mb-3">

                    <div class="mb-3 col">
                        <label for="fecha" class="form-label">Fecha</label>
                        <input data-codigo="2" type="date" class="form-control" name="fecha" id="fecha">
                    </div>
                    <div class="mb-3 col">
                        <label for="hora" class="form-label">Hora</label>
                        <input data-codigo="3" type="time" class="form-control" name="hora" id="hora">
                    </div>

                </div>
                <div class="row justify-content-between mb-3">
                    <div class="mb-3 col">
                        <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="2"></ul>
                    </div>
                    <div class="mb-3 col">
                        <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="3"></ul>
                    </div>
                </div>


                <div class="mb-6 col">
                    <label for="precio" class="form-label">Precio</label>
                    <input data-codigo="5" type="number" min="0.10" step="0.01" class="form-control" name="precio" id="precio">
                    <ul style="list-style-type: none" class="text-start mt-4 text-danger" data-para-el-codigo="5"></ul>
                </div>


                <div id="new-post-imgs_car" class="row justify-content-center mb-3">
                    <label for="vehiculo" class="form-label">Vehiculo</label>
                    <input data-codigo="4" type="hidden" class="form-control" name="vehiculo" id="vehiculo">
                    <input type="hidden" name="vehiculo_img" id="vehiculo_img">
                    <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="4"></ul>

                    <?php foreach ($vehicle as $vehData) : ?>

                        <img id="new-post-img_car-<?= $vehData['id'] ?>" onclick="$('#formularioNuevaPublicacion').find('#vehiculo_img').val('<?= $vehData['imagen'] ?>'); $('#formularioNuevaPublicacion').find('input[name='+'vehiculo'+']').val('<?= $vehData['id'] ?>'); $('#formularioNuevaPublicacion').find('.selected').removeClass('selected'); $(this).addClass('selected')" style="width:10vw" class="rounded-circle p-0 ms-3 me-3 select-vehiculo" src="views/img/vehiculos/<?= $vehData['imagen'] ?>" alt="" />

                    <?php endforeach ?>


                </div>

                <div class="row justify-content-center mb-3">
                    <label for="info_adicional" class="form-label">Información adicional</label>
                    <textarea class="form-control" id="info_adicional" name="info_adicional" rows="3"></textarea>

                </div>

                <input type="hidden" name="usuario" value="<?= $_SESSION['usuario_id'] ?>">



                <div class="mb-3">

                    <button type="button" class="btn bg-secondary" onclick="RegistrarPublicacion(this.form, '<?= $_SESSION['usuario_nombre'] ?>')">Registrar</button>

                </div>

            </form>

        </section>


    </section>

</div>




<!-- Modal registrar vehiculo -->
<div class="modal modal-xl fade py-5 mt-5" id="registro-vehiculo" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 p-5">

            <section class="text-center text-lg-start" id="registrar-vehiculo">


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

                    <div>

                        <button type="button" id="btn-registrar-vehiculo" class="btn bg-secondary">Registrar</button>
                        <button type="button" class="btn bg-secondary" data-bs-dismiss="modal">Cerrar</button>


                    </div>

                </form>

            </section>


        </div>
    </div>
</div>

<!-- Modal editar vehiculo -->
<div class="modal modal-xl fade py-5 mt-5" id="edicion-vehiculo" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 p-5">

            <section class="text-center text-lg-start" id="registrar-vehiculo">


                <form id="formularioEdicionVehiculo" method="post" action="#" class="p-5 formulario-registro-login" enctype="multipart/form-data">


                    <p class="text-danger visor-de-error-general"></p>

                    <div class="mb-3">
                        <h2 class="titulo">Editar tu vehículo</h2>
                    </div>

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

                    <div>

                        <button type="button" id="btn-editar-vehiculo" class="btn bg-secondary">Editar</button>
                        <button type="button" class="btn bg-secondary" data-bs-dismiss="modal">Cerrar</button>


                    </div>

                </form>

            </section>


        </div>
    </div>
</div>

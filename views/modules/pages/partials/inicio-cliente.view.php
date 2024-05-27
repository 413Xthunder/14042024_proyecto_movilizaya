<div class="container" data-bs-target="#navbar-top" data-bs-spy="scroll" tabindex="0">

    <section class="mb-8 mt-8 text-center text-lg-start" id="publicaciones">

        <div class="mb-3">
            <h2 class="titulo">Publicaciones</h2>
        </div>

        <div id="publicaciones-cards" class="row justify-content-center">

            <?php if (count($posts) > 0) : ?>


                <?php foreach ($posts as $post) : ?>

                    <div id="card-publicacion-<?= $post->id ?>" class="product-card swiper-slide col-lg-3 col-md-12 mx-5 p-0" style="background:cornsilk; min-height: 35vh">
                        <div class="product-card-top pb-1" style="min-height: 35vh">
                            <img style="width: 90%; height:27vh" class="rounded-3 my-auto mx-auto" src="views/img/vehiculos/<?= $post->vehiculo_imagen ?>" alt="">
                            <div class="add-section bg-secondary">


                                <a onclick="$('#<?= $post->id ?>').modal('show')" class="cursor-pointer text-light fw-bolder"><span class="uil uil-info-circle me-1 align-middle"></span>+info</a>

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


                            <div class="modal modal-xl fade" style="margin-top:30vh" id="<?= $post->id ?>" tabindex="-1" aria-labelledby="<?= $post->id ?>Label" aria-hidden="true">
                                <div class="modal-dialog">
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
                                                    <p class="ms-5 m-3"><b class="titulo">Precio: </b> <?= $post->precio ?> € </p>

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
                                            <button type="button" class="btn bg-secondary" onclick="$('#registro-reserva').modal('show'); $('#input-publicacion').val('<?= $post->id ?>'); $('#input-publicador').val('<?= $post->usuario_id ?>'); $('#input-publicador-nombre').val('<?= $post->usuario ?>'); $('#input-precio').val('<?= $post->precio ?>'); EstablecerPrecioDinamico('<?= $post->precio ?>')" data-bs-dismiss="modal">Reservar</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>



                        </div>
                    </div>

                <?php endforeach ?>

            <?php else : ?>

                <div class="d-inline-block" id="sin-publicacion">
                    <h4 class="text-center">¡Aun no hay publicaciones!</h4>
                    <img class="d-block mx-auto" style="width: 18%" src="views/img/gato_amarillo_sin_registros_3.png" alt="">
                </div>

            <?php endif ?>

        </div>

    </section>


    <section class="mb-8 mt-8 text-center text-lg-start" id="reservas">

        <div class="mb-3">
            <h2 class="titulo">Reservas</h2>
        </div>

        <div id="reservas-cards" class="row justify-content-center">

            <?php if (count($bookin) > 0) : ?>


                <?php foreach ($bookin as $reservation) : ?>

                    <div id="card-reserva-<?= $reservation->reserva_id ?>" class="product-card swiper-slide col-lg-3 col-md-12 mx-5 p-0" style="background:cornsilk; min-height: 35vh">
                        <div class="product-card-top pb-1" style="min-height: 35vh">
                            <img style="width: 90%; height:27vh" class="rounded-3 my-auto mx-auto" src="views/img/vehiculos/<?= $reservation->vehiculo_imagen ?>" alt="">
                            <div class="add-section bg-secondary">



                                <form id="btn-open-chat-<?= $reservation->id ?>" target="blank" class="d-inline" action="chat" method="post">
                                    <input type="hidden" name="receptor" value="<?= $reservation->usuario_id ?>">
                                    <input type="hidden" name="receptor_usuario" value="<?= $reservation->usuario ?>">
                                    <a onclick="$('#btn-open-chat-<?= $reservation->id ?>').submit()" class="cursor-pointer text-light fw-bolder"><span class="uil uil-chat me-1 align-middle"></span>Chat</a>
                                </form>
                                <a onclick="$('#modal-info-<?= $reservation->reserva_id ?>').modal('show')" class="cursor-pointer text-light fw-bolder"><span class="uil uil-info-circle me-1 align-middle"></span>+info</a>

                            </div>
                        </div>
                        <div style="min-height: 0" class="d-flex flex-column h-fit-content product-card-body">
                            <h6 class="text-success  text-center fs-8 fs-md-11 fs-xxl-7">

                                <?php if (substr($reservation->origen, strpos($reservation->origen, ',') + 1, strpos(substr($reservation->origen, strpos($reservation->origen, ',') + 1), ',')) != substr($reservation->destino, strpos($reservation->destino, ',') + 1, strpos(substr($reservation->destino, strpos($reservation->destino, ',') + 1), ','))) : ?>

                                    <span style="font-size: 60%"><?= str_truncar(13, substr($reservation->origen, strpos($reservation->origen, ',') + 1, strpos(substr($reservation->origen, strpos($reservation->origen, ',') + 1), ','))) ?> - <?= str_truncar(13, substr($reservation->destino, strpos($reservation->destino, ',') + 1, strpos(substr($reservation->destino, strpos($reservation->destino, ',') + 1), ','))) ?> (<?= date('d-m', strtotime($reservation->fecha)) ?>) </span><br>

                                <?php else : ?>

                                    <span style="font-size: 60%"><?= str_truncar(13, substr($reservation->origen, strpos($reservation->origen, ',') + 1, strpos(substr($reservation->origen, strpos($reservation->origen, ',') + 1), ','))) ?> (<?= date('d-m', strtotime($reservation->fecha)) ?>) </span><br>

                                <?php endif ?>

                            </h6>


                            <div class="modal modal-xl fade" style="margin-top:30vh" id="modal-info-<?= $reservation->reserva_id ?>" tabindex="-1" aria-labelledby="<?= $reservation->reserva_id ?>Label" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-body p-3">

                                            <div class="row">

                                                <div class="col" style="width:fit-content ;border-right: 1px black solid">

                                                    <p class="ms-5 m-3"><b class="titulo">Origen: </b> <?= $reservation->origen ?> </p>
                                                    <hr class="ms-3">
                                                    <p class="ms-5 m-3"><b class="titulo">Destino: </b> <?= $reservation->destino ?> </p>
                                                    <hr class="ms-3">
                                                    <p class="ms-5 m-3"><b class="titulo">Fecha: </b> <?= date('d/m/Y', strtotime($reservation->fecha)) ?> </p>
                                                    <hr class="ms-3">
                                                    <p class="ms-5 m-3"><b class="titulo">Hora: </b> <?= date('H:m', strtotime($reservation->hora)) ?> </p>
                                                    <hr class="ms-3">
                                                    <p class="ms-5 m-3"><b class="titulo">Precio: </b> <?= $reservation->precio ?> € </p>
                                                    <hr class="border border-dark">
                                                    <p class="ms-5 m-3"><b class="titulo">Número de personas: </b> <?= $reservation->numero_personas ?> </p>
                                                    <p class="ms-5 m-3"><b class="titulo">Información de la reserva: </b> <?= $reservation->info_reserva ?> </p>

                                                </div>

                                                <div class="col">

                                                    <p class="ms-5 m-3"><b class="titulo">Publicado por: </b> <?= $reservation->usuario ?> </p>
                                                    <hr class="ms-3">
                                                    <p class="ms-5 m-3">
                                                        <b class="titulo">Vehiculo: </b> <br>
                                                        <img style="width: 75%; height:27vh" class="rounded-3 d-block mx-auto mt-3" src="views/img/vehiculos/<?= $reservation->vehiculo_imagen ?>" alt="">

                                                    </p>

                                                </div>

                                                <div class="col-12">

                                                    <hr class="border border-dark">
                                                    <p class="ms-5 m-3"><b class="titulo">Información adicional: </b> <?= $reservation->info_adicional ?> </p>

                                                </div>


                                            </div>

                                        </div>
                                        <div class="modal-footer p-1">
                                            <button type="button" onclick="DeleteReserva('<?= $reservation->reserva_id ?>')" class="btn bg-secondary">Cancelar reserva</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>



                        </div>
                    </div>

                <?php endforeach ?>

            <?php else : ?>

                <div class="d-inline-block" id="reservas-sin-publicacion">
                    <h4 class="text-center">No tienes reservas</h4>
                    <img class="d-block mx-auto" style="width: 18%" src="views/img/gato_amarillo_sin_registros_4.png" alt="">
                </div>

            <?php endif ?>

        </div>

    </section>

</div>




<!-- Modal registrar reserva -->
<div class="modal modal-xl fade" id="registro-reserva" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 p-5">

            <section class="text-center text-lg-start" id="registrar-reserva">


                <form class="p-5 formulario-registro-login" action="#" method="post" enctype="multipart/form-data">

                    <div class="mb-3">
                        <h2 class="titulo">Reservar plaza</h2>
                    </div>
                    <p class="text-danger visor-de-error-general"></p>

                    <div class="mb-3">
                        <label for="numero_personas" class="form-label">Número de personas</label>
                        <input data-codigo="0" type="number" min="1" class="form-control" name="numero_personas" id="numero_personas">
                        <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="0"></ul>
                    </div>

                    <div class="mb-3">
                        <label for="info_adicional" class="form-label">Información adicional</label>
                        <textarea data-codigo="1" class="form-control" name="info_adicional" id="info_adicional" rows="3"></textarea>
                        <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="1"></ul>
                    </div>

                    <p> <b class="my-3" id="visor-paypal"></b> </p>
                    <div class="mt-3" id="paypal-button-container"></div>


                    <input id="input-publicacion" type="hidden" name="publicacion">
                    <input id="input-publicador" type="hidden" name="publicador_id">
                    <input id="input-publicador-nombre" type="hidden" name="publicador">
                    <input id="input-precio" type="hidden" name="precio">
                    <input type="hidden" name="usuario" value="<?= $_SESSION['usuario_id'] ?>">

                    <input class="d-none" type="checkbox" name="pagado" id="pagado">

                    <div>

                        <button type="button" onclick="InsertarReserva(this.form)" id="btn-registrar-reserva" class="btn bg-secondary">Reservar</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>


                    </div>

                </form>

            </section>


        </div>
    </div>
</div>

<script type="text/javascript" src="views/js/paypal.js"></script>
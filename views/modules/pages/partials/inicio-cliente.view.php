<div class="container" data-bs-target="#navbar-top" data-bs-spy="scroll" tabindex="0">

    <section class="mb-9 mb-lg-10 mb-xxl-11 text-center text-lg-start mt-9" id="publicaciones">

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
                    <h4 class="text-center">¡Aun no has publicado nada!</h4>
                    <img class="d-block mx-auto" style="width: 22%" src="views/img/gato_amarillo_sin_registros_2.png" alt="">
                </div>

            <?php endif ?>

        </div>

    </section>

</div>
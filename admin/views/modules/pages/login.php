<?php

    $usu = new UsuarioController;
    echo $usu->ctrLogin();
    echo $usu->ctrRegistrarse();

?>

<!--::regervation_part start::-->
<section class="regervation_part section_padding">
        <div class="container">
            <div class="row align-items-center regervation_content">
                <div class="col-lg-8">
                    <div class="regervation_part_iner">
                        <form method="POST">
                            <h2>Login</h2>
                                <div class="form-group col-md-8">
                                    <p>Usuario</p>
                                    <input name="usuario" type="text" class="form-control" placeholder="Usuario">

                                </div>

                                <div class="form-group col-md-8">
                                    <p>Password</p>
                                    <input name="password" type="text" class="form-control" placeholder="Password">

                                </div>

                            <div class="regerv_btn">
                                <button name="login" class="btn_2">Login</button>
                            </div>
                            
                        </form>
                    </div>
                </div>
                <div class="col-lg-8">
                    <hr>
                    <div class="regervation_part_iner">
                        <form method="POST">
                            <h2>Registro</h2>

                                <div class="form-group col-md-8">
                                    <p>Nombre</p>
                                    <input name="nombre" type="text" class="form-control" placeholder="Usuario">
                                </div>
                            
                                <div class="form-group col-md-8">
                                    <p>Usuario</p>
                                    <input name="usuario" type="text" class="form-control" placeholder="Usuario">
                                </div>

                                <div class="form-group col-md-8">
                                    <p>Password</p>
                                    <input name="password" type="text" class="form-control" placeholder="Password">
                                </div>

                            <div class="regerv_btn">
                                <button name="registro" class="btn_2">Registrarse</button>
                            </div>
                            
                        </form>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="reservation_img">
                        <img src="views/img/reservation.png" alt="" class="reservation_img_iner">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--::regervation_part end::-->
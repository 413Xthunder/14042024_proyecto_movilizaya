<div class="container" data-bs-target="#navbar-top" data-bs-spy="scroll" tabindex="0">


    <section class="mb-8 mt-8 text-start" id="seccion-chat">


        <div class="p-5 formulario-registro-login">

            <div class="mb-3">
                <h2 class="titulo">Chat</h2>
            </div>

            <div id="mensaje-container" class="mb-8">


            </div>

            <a id="ir-abajo"></a>

            <form id="formulario-chat">

                <div class="mb-3 d-flex">

                    <input placeholder="Escribe tu mensaje" type="text" class="form-control mx-2" name="mensaje" id="mensaje">
                    <input type="hidden" id="receptor" name="receptor" value="<?= $receptor ?>">
                    <input type="hidden" id="receptor_usuario" name="receptor_usuario" value="<?= $receptor_usuario ?>">
                    <input type="hidden" id="emisor_usuario" name="emisor_usuario" value="<?= $_SESSION['usuario_nombre'] ?>">
                    <button type="button" onclick="enviarMensaje(this.form)" id="btn-enviar-chat" class="btn bg-secondary mx-2">Enviar</button>

                </div>

            </form>

        </div>

    </section>

</div>

<script src="views/js/chat.js"></script>
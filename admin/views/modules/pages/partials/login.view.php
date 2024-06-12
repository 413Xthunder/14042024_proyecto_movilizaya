<section class="row bg-light justify-content-center col-12 p-5 mx-auto my-auto" style="border: 1px black solid; height:fit-content; width: 30vw">
    <form class="col-md-6 col-lg-12" action="inicio" method="POST">
        <h2 class="text-center mb-4 text-info">Login</h2>
        <p class="text-danger visor-de-error-general"><?= $error_general ?></p>
        <div class="form-group">
            <label class="text-primary" for="usuario">Usuario</label>
            <input data-codigo="0" name="usuario" type="text" class="form-control" placeholder="Usuario">
            <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="0"></ul>
        </div>
        <div class="form-group">
            <label class="text-primary" for="password">Password</label>
            <input data-codigo="1" name="password" type="password" class="form-control" placeholder="Password">
            <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="1"></ul>
        </div>
        <div class="text-center">
            <button type="button" onclick="Loguearse(this.form)" class="btn btn-success col-6">Login</button>
        </div>
    </form>
</section>
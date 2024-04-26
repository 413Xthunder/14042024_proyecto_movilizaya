<section role="main" class="content-body">
    <header class="page-header">
        <h2>Usuarios</h2>

        <div class="right-wrapper pull-right">

            <?=
            TemplateController::ctrPrintBreadcrumbs([
                '<i class="fa fa-home"></i>' => 'inicio',
                'Layouts' => '',
            ])
            ?>

            <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
        </div>
    </header>

    <div class="content">

        <div class="row">

            <div class="bg-light col text-dark" style="padding: 2%">

                <table id="datatable_usuarios" class="table table-primary table-striped text-center">
                    <thead>
                        <div class="buttons-container"></div>
                        <!-- Encabezado -->
                        <tr>
                            <?php TemplateController::ctrPrintTableHead($all_users, array('password')) ?>
                        </tr>
                    </thead>
                    <tbody>

                        <!-- Datos -->
                        <?php foreach ($all_users as $user) : ?>
                            <tr>
                                <td><?= $user->id ?></td>
                                <td><?= $user->usuario ?></td>
                                <td><?= $user->email ?></td>
                                <td><?= $user->tlf ?></td>
                                <td><?= $user->puntos_regalos ?></td>
                                <td><?= date('d/m/Y', strtotime($user->fecha_inicio)) ?></td>
                                <td>
                                    <button id="usuarios-adminbutton-<?= $user->id ?>" class="bg-none border-0 <?= ($user->activo == 1) ? "d-none" : null ?>" onclick="AlternarAdmin(<?= $user->id ?>)" title="Establece/Quita administrador"><?= ($user->admin == 0) ? "🟢" : "🔴" ?></button>
                                    <button id="usuarios-disabled-adminbutton-<?= $user->id ?>" class="bg-none border-0 <?= ($user->activo == 0) ? "d-none" : null ?>" title="Deshabilitado">🟡</button>
                                    <input id="usuarios-admin-<?= $user->id ?>" type="hidden" value="<?= $user->admin ?>">
                                </td>

                                <td>
                                    <button id="usuarios-premiumbutton-<?= $user->id ?>" class="bg-none border-0 <?= (($user->admin == 1 && $user->activo == 0)) ? "d-inline" : 'd-none' ?>" onclick="AlternarPremium(<?= $user->id ?>)" title="Establece/Quita premium"><?= ($user->premium == 0) ? "🟢" : "🔴" ?></button>
                                    <button id="usuarios-disabled-premiumbutton-<?= $user->id ?>" class="bg-none border-0 <?= (($user->admin == 1 && $user->activo == 1) || ($user->admin == 0 && $user->activo == 0)) ? "d-inline" : 'd-none' ?>" title="Deshabilitado">🟡</button>
                                    <input id="usuarios-premium-<?= $user->id ?>" type="hidden" value="<?= $user->premium ?>">
                                </td>
                                <td>
                                    <button id="usuarios-activobutton-<?= $user->id ?>" class="bg-none border-0 <?= ($user->admin == 0) ? "d-none" : null ?>" onclick="AlternarActivo(<?= $user->id ?>)" title="Establece/Quita activo"><?= ($user->activo == 0) ? "🟢" : "🔴" ?></button>
                                    <button id="usuarios-disabled-activobutton-<?= $user->id ?>" class="bg-none border-0 <?= ($user->admin != 0) ? "d-none" : null ?>" title="Deshabilitado">🟡</button>
                                    <input id="usuarios-activo-<?= $user->id ?>" type="hidden" value="<?= $user->activo ?>">
                                </td>
                            </tr>
                        <?php endforeach ?>

                    </tbody>
                </table>

            </div>

        </div>

    </div>

    <!-- Modal Form -->
    <div id="newUserFormModal" class="modal-block modal-block-primary mfp-hide">
        <form id="newUserForm">
        <section class="panel">
            <header class="panel-heading bg-primary">
                <h2 class="panel-title">Nuevo usuario</h2>
            </header>
                <div class="panel-body">
                    <div class="form-group mt-lg">
                        <label class="col-sm-3 control-label">Usuario</label>
                        <div class="col-sm-9">
                            <input value="asd" type="text" name="usuario" class="form-control" placeholder="Nombre" required />
                        </div>
                    </div>
                    <div class="form-group mt-lg">
                        <label class="col-sm-3 control-label">Contraseña</label>
                        <div class="col-sm-9">
                            <input value="123" type="password" name="password" class="form-control" placeholder="Contraseña" required />
                        </div>
                    </div>
                    <div class="form-group mt-lg">
                        <label class="col-sm-3 control-label">Email</label>
                        <div class="col-sm-9">
                            <input value="asd@g.com" type="email" name="email" class="form-control" placeholder="Email" required />
                        </div>
                    </div>
                    <div class="form-group mt-lg">
                        <label class="col-sm-3 control-label">Tlf</label>
                        <div class="col-sm-9">
                            <input value="123123321" type="tel" name="tlf" class="form-control" min="9" max="9" placeholder="Tlf" required />
                        </div>
                    </div>


                </div>
                <footer class="panel-footer">
                    <div class="row">
                        <div class="col-md-12 text-right">
                            <button type="submit" class="btn btn-default bg-secondary">Submit</button>
                            <button class="btn btn-default modal-dismiss">Cancel</button>
                        </div>
                    </div>
                </footer>
            </section>
        </form>
    </div>
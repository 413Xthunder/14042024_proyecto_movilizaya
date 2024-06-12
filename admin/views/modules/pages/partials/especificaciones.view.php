<section role="main" class="content-body">
    <header class="page-header">
        <h2>Especificaciones</h2>

        <div class="right-wrapper pull-right">

            <?=
            TemplateController::ctrPrintBreadcrumbs([
                '<i style="font-size: 1em" class="fa fa-home"></i>' => 'inicio',
                'Especificaciones' => '',
            ])
            ?>

            <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
        </div>
    </header>



    <div class="content">

        <div class="row">

            <div class="bg-light col text-dark" style="padding: 2%">

                <div class="table-responsive">

                    <table id="datatable_usuarios" class="table table-primary table-bordered table-striped text-center">
                        <thead>
                            <div class="buttons-container"></div>
                            <!-- Encabezado -->
                            <tr>
                                <?php TemplateController::ctrPrintTableHead($especification, array()) ?>
                            </tr>
                        </thead>
                        <tbody>

                            <!-- Datos -->
                            <?php foreach ($especification as $espData) : ?>
                                <tr>
                                    <td><?= $espData->id ?></td>
                                    <td><?= $espData->especificacion ?></td>
                                    <td><?= $espData->numero_asignado ?></td>
                                </tr>
                            <?php endforeach ?>

                        </tbody>
                    </table>

                </div>

            </div>

        </div>

    </div>

    <!-- Modal Form -->
    <div id="newUserFormModal" class="modal-block modal-block-primary mfp-hide">
        <form id="newEspecificationForm">
            <section class="panel">
                <header class="panel-heading bg-primary">
                    <h2 class="panel-title">Nueva especificación</h2>
                </header>
                <div class="panel-body">
                    <p class="text-danger visor-de-error-general"></p>
                    <div class="form-group mt-lg">
                        <label class="col-sm-3 control-label">Especificacion: </label>
                        <div class="col-sm-9">
                            <input type="text" name="especificacion" class="form-control" placeholder="especificacion" />
                        </div>
                    </div>

                </div>
                <footer class="panel-footer">
                    <div class="row">
                        <div class="col-md-12 text-right">
                            <button type="button" onclick="InsertarEspecificacion(this.form)" class="btn btn-default bg-secondary">Guardar</button>
                            <button class="btn btn-default modal-dismiss">Cerrar</button>
                        </div>
                    </div>
                </footer>
            </section>
        </form>
    </div>

    <!-- Modal Form -->
    <div id="editEspecificationFormModal" class="modal-block modal-block-primary mfp-hide">
        <form id="editEspecificationForm">
            <section class="panel">
                <header class="panel-heading bg-primary">
                    <h2 class="panel-title">Editar Especificación</h2>
                </header>
                <div class="panel-body">
                    <p class="text-danger visor-de-error-general"></p>
                    <div class="form-group mt-lg">
                        <label class="col-sm-3 control-label">Especificación</label>
                        <div class="col-sm-9">
                            <input data-codigo="0" type="text" name="especificacion" class="form-control" placeholder="Nombre de especificación" />
                            <ul style="list-style-type: none" class="text-start mt-1 text-danger" data-para-el-codigo="0"></ul>
                        </div>
                    </div>

                    <input type="hidden" name="id">


                </div>
                <footer class="panel-footer">
                    <div class="row">
                        <div class="col-md-12 text-right">
                            <button type="button" onclick="EditEspecificacion(this.form)" class="btn btn-default bg-secondary">Editar</button>
                            <button class="btn btn-default modal-dismiss">Cerrar</button>
                        </div>
                    </div>
                </footer>
            </section>
        </form>
    </div>


    <!-- Menu contextual -->
    <div id="context-menu" style="float:left" class="dropdown clearfix">
        <ul class="dropdown-menu" role="menu" aria-labelledby="dropdownMenu" style="display:block;position:static;">
            <!-- <li id="view" role="presentation"><a role="menuitem" tabindex="-1" href="#" class="hover-bg-secondary">Ver</a></li> -->
            <li id="edit" role="presentation"><a role="menuitem" tabindex="-1" href="#" class="hover-bg-primary">Editar</a></li>
            <li id="delete" role="presentation"><a role="menuitem" tabindex="-1" href="#" class="hover-bg-danger">Eliminar</a></li>
        </ul>
    </div>
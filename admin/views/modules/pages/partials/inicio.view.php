<section role="main" class="content-body">
    <header class="page-header">
        <h2>Dashboard</h2>

        <div class="right-wrapper pull-right">

            <?=
            TemplateController::ctrPrintBreadcrumbs([
                '<i style="font-size:1em" class="fa fa-home"></i>' => '',
            ])
            ?>

            <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
        </div>
    </header>

    <div class="container">
        <div class="row">


            <div class="col-md-6 col-lg-12 col-xl-6">
                <section class="panel">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12">

                                <input type="hidden" id="datos_chart_usuarios_por_mes" value='<?= json_encode($grafica_usuarios_por_mes) ?>'>
                                <div id="chart_usuarios_por_mes"></div>

                            </div>
                        </div>
                    </div>
                </section>

            </div>

        </div>
        <div class="row">

            <section class="panel col">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">

                            <input type="hidden" id="datos_chart_usuarios_normales_y_premium" value='<?= json_encode($grafica_usuarios_normales_y_premium) ?>'>
                            <div class="d-flex justify-content-center" id="chart_usuarios_normales_y_premium"></div>

                        </div>
                    </div>
                </div>
            </section>

            <section class="panel col">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">

                            <input type="hidden" id="datos_chart_usuarios_activos" value='<?= json_encode($grafica_usuarios_activos) ?>'>
                            <div class="d-flex justify-content-center" id="chart_usuarios_activos"></div>

                        </div>
                    </div>
                </div>
            </section>

        </div>

    </div>
<?php

    session_start();

    # DEFINICIÓN DE CONEXIÓN A LA BASE DE DATOS

        define('HOST', 'localhost');
        define('USUARIO', 'root');
        define('PASSWORD', '');
        define('BDNOMBRE', '14042024_proyecto_movilizaya'); //Nombre de la base de datos

    # DEFINICIÓN DE RUTAS

        define('PUBLIC_PAGES', 'views/modules/pages'); //Ruta de la páginas públicas
        define('PUBLIC_TEMPLATE', 'views/modules/template'); //Ruta para la platilla pública
        define('RUTA_IMG', 'views/img'); //Ruta de la carpeta imagen

    # DEFINICIÓN DE CDNs

        define('DATATABLE', false); //Tablas responsive prefabricadas. ( class = 'dttable')

        //EJEPLO DE TABLA:
            // <table class="table table-bordered table-hover text-center dttable dt-responsive">
            //     <thead class="table-primary">
            //         <!-- Encabezado -->
            //         <tr>
            //             <th>Columna 1</th>
            //             <th>Columna 2</th>
            //             <th>Columna 3</th>
            //             <th>Columna 4</th>
            //         </tr>
            //     </thead>
            //     <tbody>
            //         <!-- Datos -->
            //         <tr>
            //             <td>Dato 1</td>
            //             <td>Dato 2</td>
            //             <td>Dato 3</td>
            //             <td>Dato 4</td>
            //         </tr>
            //     </tbody>
            // </table>
        //----------------------->

        define('SWEET_ALERT', true); //Alerta más estéticas. (Estos son los diferentes tipos de iconos => success, error, warning, question, info)

        //EJEPLO DE ALERTA:
            // return '<script> Swal.fire({
            //            title: "Error",
            //            text: "Campo password vacío",
            //            icon: "error"
            //         }); </script>';
        //----------------------->

        define('BOOTSTRAP', false); //Esto solo lo utilizo si la plantilla no incluye ya bootstrap
        define('FONT_AWESOME', false); //Esto solo lo utilizo si la plantilla no incluye ya font awesome

    # REGLAS ADICIONALES

        // Reglas adicionales y explicitas a la hora de singularizar una palabra con la función str_singularizar()
        $str_singularizar_reglas = [    // PONER REGLAS EN MINÚSCULAS
            'palabra_en_plural' => 'palabra_en_singular',
        ];

        // El tamaño máximo permitido para las subidas de archivos (En MB)
        define('MAX_TAMAÑO_ARCHIVOS', 1); // Si se deja por defecto no se validará el tamaño de los archivos

        // Define los mime types admitidos y los que no lo son (SON USADOS EN EL ArchivoController.php)
        $mime_types = [
            // SI ESTOS ARRAYS ESTAN VACÍOS SE ENTIENDE QUE NO HAY RESTRICCIÓN
            // mime types admitidos en la aplicación
            'admitidos' => [ // Array escalar, no asociativo
                // 'image/jpeg',
                // 'image/png',
                // 'application/pdf',
            ],
            // mime types no admitidos en la aplicación
            'inautorizados' => [ // Array escalar, no asociativo
                // 'image/jpeg',
                // 'image/png',
                // 'application/pdf',
            ],
        ];

    # HELPERS 

        include 'helpers.php';

<?php

    class Archivo {

       public $file;

        public function __construct($instancia_file) {

            $this->file = $_FILES[$instancia_file];

        }

        public function mover($ruta, $nombre_fichero, $retornar_booleano = false) {

            global $mime_types;
            $mime_types_admitidos = $mime_types['admitidos'];
            $mime_types_inautorizados = $mime_types['inautorizados'];
            // dd($mime_types_admitidos);

            if ($this->file['error'] === UPLOAD_ERR_OK) {

                if (MAX_TAMAÑO_ARCHIVOS) {

                    if ($this->file['size'] > (MAX_TAMAÑO_ARCHIVOS * 1024 * 1024)) {

                        return ($retornar_booleano)? [false, 'El tamaño máximo permitido es '. MAX_TAMAÑO_ARCHIVOS .' Mb'] :
                        '<script> Swal.fire({
                        title: "Error",
                        text: "El tamaño máximo permitido es '. MAX_TAMAÑO_ARCHIVOS .' Mb",
                        icon: "error"
                        }); </script>';

                    }

                }

                if (count($mime_types_admitidos)) {


                    if (!in_array($this->file['type'], $mime_types_admitidos)) {

                        return ($retornar_booleano)? [false, 'Los tipos admitidos son:<br> '. listar_array($mime_types_admitidos) .''] :
                         '<script> Swal.fire({
                            title: "Error",
                            html: "Los tipos admitidos son:<br> '. listar_array($mime_types_admitidos) .'",
                            icon: "error"
                         }); </script>';

                    }

                }

                if (count($mime_types_inautorizados)) {


                    if (in_array($this->file['type'], $mime_types_inautorizados)) {

                        return ($retornar_booleano)? [false, 'No son admitidos los tupos:<br> '. listar_array($mime_types_inautorizados) .''] :
                         '<script> Swal.fire({
                            title: "Error",
                            html: "No son admitidos los tupos:<br> '. listar_array($mime_types_inautorizados) .'",
                            icon: "error"
                         }); </script>';

                    }

                }

                $ruta_temporal = $this->file['tmp_name'];

                $ruta_destino = str_singularizar($ruta, '/', '') . "/" . $nombre_fichero;

                if (move_uploaded_file($ruta_temporal, $ruta_destino)) {

                    return ($retornar_booleano)? [true] :
                     '<script> Swal.fire({
                        title: "Error",
                        html: "Archivo subido exitosamente",
                        icon: "success"
                     }); </script>';

                }

                return ($retornar_booleano)? [false, 'No se pudo mover la imagen a la ruta de destino'] :
                 '<script> Swal.fire({
                    title: "Error",
                    html: "No se pudo mover la imagen a la ruta de destino",
                    icon: "error"
                 }); </script>';

            }

            return ($retornar_booleano)? [false, 'Error al subir el archivo'] :
             '<script> Swal.fire({
                title: "Error",
                html: "Error al subir el archivo",
                icon: "error"
             }); </script>';

        }

        public function getNombreOriginal() {

            return $this->file['name'];

        }

        static public function existe($ruta) {

                return file_exists($ruta);

        }

        static public function borrar($ruta, $retornar_booleano = false) {

            if (self::existe($ruta)) {

                if (unlink($ruta)) {

                    return ($retornar_booleano)? [true] :
                     '<script> Swal.fire({
                        title: "Error",
                        text: "El archivo fue eliminado",
                        icon: "success"
                     }); </script>';

                }

                return ($retornar_booleano)? [false, 'El archivo no se puedo eliminar'] :
                 '<script> Swal.fire({
                    title: "Error",
                    text: "El archivo no se puedo eliminar",
                    icon: "error"
                 }); </script>';

            }

            return ($retornar_booleano)? [false, 'El archivo no existe'] :
             '<script> Swal.fire({
                title: "Error",
                text: "El archivo no existe",
                icon: "error"
             }); </script>';


        }

        public function actualizar($ruta_borrado, $nombre_nuevo_fichero) {

            $depuracion = $this->mover(dirname($ruta_borrado), $nombre_nuevo_fichero, true);

            if (!$depuracion[0]) {

                return '<script> Swal.fire({
                    title: "Error",
                    html: "'. $depuracion[1] .'",
                    icon: "error"
                 }); </script>';

            }

            $depuracion = self::borrar($ruta_borrado, true);

            // dd($depuracion);

            if (!$depuracion[0]) {

                return '<script> Swal.fire({
                    title: "Error",
                    html: "'. $depuracion[1] .'",
                    icon: "error"
                 }); </script>';

            }

            return '<script> Swal.fire({
                title: "Error",
                text: "Se ha actualizado el archivo",
                icon: "success"
             }); </script>';

        }

    }
<?php

    class PaginacionController {

        public $tabla;
        public $registroXpagina;
        public $where = null;

        public function __construct($tabla, $registroXpagina, $where = null) {
            
            $this->tabla = $tabla;
            $this->registroXpagina = $registroXpagina;
            $this->where = $where;

        }

        private function ctrGetNumeroRegistros() {

            return count(PaginacionModel::mdlGetAll($this->tabla));

        }

        public function ctrGetTotalPaginas() {

            $paginacion = new PaginacionModel($this->tabla);

            // dc($paginacion->mdlGetWhere($this->where));

            $numRegistros = count($paginacion->mdlGetWhere($this->where));

            $totalPaginas = ceil($numRegistros / $this->registroXpagina);

            // dc($numRegistros);

            return $totalPaginas;

        }

        public function ctrGetRegistrosPaginados() {
            
            // var_dump($where);
            
            $registros = PaginacionModel::mdlGetRegistrosPaginados($this->tabla, $this->registroXpagina, $this->where);
            // var_dump($registros);
            // exit();

            if (empty($registros)) {

                return false;

            }

            return $registros;

        }

        public function ctrPaginaActual() {

            if (isset($_GET['pag'])) {

                if ($_GET['pag'] > $this->ctrGetTotalPaginas($this->where) || $_GET['pag'] < 1) {

                    $_SESSION['pag'] = 1;

                }
                else {

                    $_SESSION['pag'] = $_GET['pag'];

                }

            }
            else {

                $_SESSION['pag'] = 1;

            }

        }

        public function ctrRAppend($tabla_ajena, $campos_ajenos, $objeto_actual, $clave_ajena = null) {

            $paginacion = new PaginacionModel($this->tabla);

            return $paginacion->mdlRAppend($tabla_ajena, $campos_ajenos, $objeto_actual, $clave_ajena);

        }

        public function ctrLAppend($tabla_ajena, $campos_ajenos, $objeto_actual, $clave_ajena = null) {
            
            $paginacion = new PaginacionModel($this->tabla);

            return $paginacion->mdlLAppend($tabla_ajena, $campos_ajenos, $objeto_actual, $clave_ajena);
        
        }

        public function ctrBotonPrevio($modulo, $texto = 'Previous') {
            
            $clase = ($_SESSION['pag'] <= 1)? 'disabled' : null;

            return '<li class="page-item '. $clase .'"><a class="page-link" href="'. $modulo .'&pag='. $_SESSION['pag'] - 1 .'">'. $texto .'</a></li>';

        }

        public function ctrBotonSiguiente($modulo, $texto = 'Next') {
            
            $clase = ($_SESSION['pag'] >= $this->ctrGetTotalPaginas())? 'disabled' : null;

            return '<li class="page-item '. $clase .'"><a class="page-link" href="'. $modulo .'&pag='. $_SESSION['pag'] + 1 .'">'. $texto .'</a></li>';

        }

        public function ctrRaw($sql) {

            $paginacion = new PaginacionModel($this->tabla);

            return $paginacion->mdlRaw($sql);

        }

    }
<?php

    function dd($data) {

        echo "<pre style='background-color: #ffffed ;padding: 1em; border-radius: 0.3em; border: 2px solid #ff0000;'>";
        echo "<code style='font-family: Consolas, Monaco, monospace; font-size: 15px; font-weight:bolder'>";
        print_r($data);
        echo "</code>";
        echo "</pre>";

        die();

    }

    function dc($data, $nombre_contador = 'contador_por_defecto') {

        static $contador = [];

        if (!isset($contador[$nombre_contador])) {

            $contador[$nombre_contador] = 0;

        }

        $contador[$nombre_contador]++;

        echo "<pre style='background-color: #ffffed ;padding: 1em; border-radius: 0.3em; border: 2px solid #00ffff;'>";
        echo "<code style='font-family: Consolas, Monaco, monospace; font-size: 15px; font-weight:bolder'>";
        echo "<p style='font-size: 18px; color: red'>Ejecuciones(". $nombre_contador ."): $contador[$nombre_contador]</p>";
        print_r($data);
        echo "</code>";
        echo "</pre>";

    }

    function objecto_a_array($obj) {

        // dd(gettype($obj));

        if (gettype($obj) == "array") {

            $aux_array = [];

            foreach ($obj as $fila) {

                $aux_array[] = get_object_vars($fila);

            }
            
            return $aux_array;
            
        }
        else if (gettype($obj) == "object") {

            return get_object_vars($obj);

        }

        return $obj;

    }

    function str_singularizar($cadena, $search = null, $replace = '') {

        global $str_singularizar_reglas;

            if (strtolower(in_array(strtolower($cadena), array_keys($str_singularizar_reglas)))) {

                return $str_singularizar_reglas[strtolower($cadena)];

            }
            else if (!$search) {

                if (substr($cadena, -3) == 'ces') {

                    return substr($cadena, 0, -3) . 'z';

                }

                if (substr($cadena, -3) == 'ves') { // Esto es común es los plurales en inglés

                    return substr($cadena, 0, -3) . 'f';

                }

                if (substr($cadena, -3) == 'ies') { // Esto es común es los plurales en inglés

                    return substr($cadena, 0, -3) . 'y';

                }

                if (substr($cadena, -2) == 'es') {
        
                    return substr($cadena, 0, -2);
        
                }
        
                if (substr($cadena, -1) == 's') {
        
                    return substr($cadena, 0, -1);
        
                }

            }
            else {

                return str_ireplace($search, $replace, $cadena);

            }

        return $cadena;


    }

    function str_truncar(int $limite, string $cadena) {

        if (strlen($cadena) > $limite) {

            return substr($cadena,0,$limite) . "...";

        }

        return $cadena;

    }

    function Go($url) {

        $url = sanitizar_url($url);

        // dd($url);

        echo "<script> window.location = '$url' </script>";

    }

    function go_page($pagina) {

        header('location: '. $pagina .'');

    }

    function validar_expresion($expresionRegular, $cadena) {

        return preg_match('/^' . $expresionRegular . '$/', $cadena);

    }

    function validar_email($email) {

        // dc(filter_var($email, FILTER_VALIDATE_EMAIL));

        return filter_var($email, FILTER_VALIDATE_EMAIL);

    }

    function sanitizar_cadena($cadena) {

        return filter_var($cadena, FILTER_SANITIZE_STRING);

    }

    function sanitizar_caracteres_especiales($cadena) {

        return filter_var($cadena, FILTER_SANITIZE_SPECIAL_CHARS);

    }

    function validar_entero($cadena) {

        return filter_var($cadena, FILTER_VALIDATE_INT);

    }

    function sanitizar_entero($cadena) {

        return filter_var($cadena, FILTER_SANITIZE_NUMBER_INT);

    }

    function sanitizar_url($cadena) {

        return filter_var($cadena, FILTER_SANITIZE_URL);

    }

    function validar_decimal($cadena) {

        return filter_var($cadena, FILTER_VALIDATE_FLOAT);

    }

    function sanitizar_decimal($cadena) {

        return filter_var($cadena, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

    }

    function elemento_aleatorio(Array $array) {

        $longitud = count($array)-1;

        if ($longitud >= 0) {

            return $array[rand(0, $longitud)];

        }

        throw new InvalidArgumentException("El array no puede estar vacío");

    }

    function generar_semilla(Int $longitud) {

        $semilla[0] = array('A','E','I','O','U','J','L','K','M');
        $semilla[1] = array('a','b','c','d','e','f','g','h','i');
        $semilla[2] = array('1','2','3','4','5','6','7','8','9');
        $semilla[3] = array('z','y','x','w','v','u','t','s','r');
        $semilla[4] = array('?','!','&','#','*','+','$','%','-');

        $generación = NULL;

        for ($i = 0; $i < $longitud; $i++) {

            $generación .= $semilla[rand(0,4)][rand(0,8)];

        }

        // var_dump($generación);
        return $generación;

    }

    function generar_nombre() {

        $nombres = ['Juan', 'María', 'Pedro', 'Ana', 'Luis', 'Laura', 'Carlos', 'Sofía', 'Diego', 'Elena'];
        $apellidos = ['García', 'Martínez', 'López', 'Rodríguez', 'Fernández', 'González', 'Pérez', 'Sanchez', 'Romero', 'Serrano'];
        $apellidos2 = ['Smith', 'Johnson', 'Williams', 'Jones', 'Brown', 'Davis', 'Miller', 'Wilson', 'Moore', 'Taylor'];

        return elemento_aleatorio($nombres) . " " . elemento_aleatorio(elemento_aleatorio([$apellidos, $apellidos2])) . " " . elemento_aleatorio(elemento_aleatorio([$apellidos, $apellidos2])) ;

    }

    function generar_email() {

        $nombres = ['juan13', 'maria_cruz_gonzalez', 'pedro123', 'anita__', 'luisramirez', 'laura.martin', 'carlosss33', 'sofiaa', 'd1eg0', 'elenaML'];
        $dominio = ['gmail', 'hotmail', 'yahoo', 'outlook', 'aol'];
        $extension = ['com', 'es', 'net', 'org', 'info'];

        return elemento_aleatorio($nombres) . "@" . elemento_aleatorio($dominio) . "." . elemento_aleatorio($extension) ;

    }

    function generar_nombre_usuario() {

        $nombres = ['calor', 'luna', 'tormenta', 'mariposa', 'rayo_de_sol', 'montaña', 'oso_pardo', 'nube', 'luz', 'flor'];
        $separador = ['' ,' ', '_', '-'];
        $nombre2 = ['', 'ramirez2', 'azul', '99', '23', 'violeta', 'alta', 'viajante', 'de_sol', 'silvestre'];

        return elemento_aleatorio($nombres) . elemento_aleatorio($separador) . elemento_aleatorio($nombre2) ;
        
    }

    function generar_contraseña(Bool $cifrada = false) {

        $caracteres = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $longitud = rand(8, 16);
        $contra = '';

        for ($i = 0; $i <= $longitud; $i++) {

            $contra .= $caracteres[rand(0, strlen($caracteres)-1)];

        }

        if ($cifrada) {

            $contra = bcrypt($contra);

        }

        return $contra;
        
    }

    function generar_fecha(Int $anio_min = 1990, Int $anio_max = null) {

        if (!$anio_max) {

            $anio_max = date('Y');

        }

        $anio = rand($anio_min, $anio_max);
        
        $mes = rand(1, 12);
        
        $dia_max = cal_days_in_month(CAL_GREGORIAN, $mes, $anio);
        $dia = rand(1, $dia_max);
        
        return strtotime(sprintf("%04d-%02d-%02d", $anio, $mes, $dia));

    }

    function listar_array(Array $array, $etiqueta = "ul") {

        $lista = "<$etiqueta>";

        foreach ($array as $fila) {

            $lista .= '<li>'. basename($fila) .'</li>';

        // dd($lista);


        }

        $lista .= '</'.$etiqueta.'>';

        return $lista;

    }

    function get_existe($instancia) {

        if (isset($_GET[$instancia])) {

            return true;

        }

        return false;

    }

    function post_existe($instancia) {

        if (isset($_POST[$instancia])) {

            return true;

        }

        return false;

    }
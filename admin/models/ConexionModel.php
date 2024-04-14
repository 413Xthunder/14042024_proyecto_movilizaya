<?php

    class ConexionModel {

        public static function mdlConectar() {

            $c = new PDO("mysql:host=" . HOST . ";dbname=" . BDNOMBRE, USUARIO, PASSWORD);

            if (!$c) {
            
               die('Error al conectar a la base de datos');
            
            }
        
            return $c;

        }

    }
<?php

    class PaginacionModel extends TablaModel {

        public function __construct($tabla) {

            parent::__construct($tabla);

        }

        public static function mdlGetRegistrosPaginados($tabla, $final, $where = null) {

            $c = ConexionModel::mdlConectar();

            $sql = "SELECT *  FROM ". $tabla ." ";

            if ($where) {

                $sql .= "WHERE ";

                foreach(array_keys($where) as $i => $campo) {

                    $sql .= "$campo = :$campo ";

                    if ($i != count($where)-1) {

                        $sql .= "AND ";

                    }

                }

            }

            $sql .= "LIMIT " . ($_SESSION['pag'] - 1) * $final . ", $final ";

            $sentencia = $c->prepare($sql);

            if ($where) {

                foreach($where as $campo => $valor) {
    
                    // echo $campo . " => " . $valor . "<br>";
    
                    $sentencia->bindValue(":$campo", $valor);
    
                }

            }


            $sentencia->execute();
            
            return $sentencia->fetchAll(PDO::FETCH_OBJ);

        }

    }
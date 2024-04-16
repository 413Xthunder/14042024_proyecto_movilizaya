<?php

class UsuarioModel extends TablaModel
{



    public function __construct($tabla = null)
    {
        parent::__construct($tabla);
    }

    public static function mdlGetUsuariosPorMes()
    {

        $meses = array(
            'Enero',
            'Febrero',
            'Marzo',
            'Abril',
            'Mayo',
            'Junio',
            'Julio',
            'Agosto',
            'Septiembre',
            'Octubre',
            'Noviembre',
            'Diciembre'
        );

        $sql = "";

        foreach ($meses as $numero_mes => $mes) {

            $sql .= "
                select '$mes' as mes, COUNT(*) as total_usuarios
                from usuarios
                where MONTH(Fecha_inicio) = " .$numero_mes +1 . " 
                AND YEAR(Fecha_inicio) = YEAR(CURRENT_DATE()) 
                AND admin = 0 
            ";

            if ($mes != "Diciembre") {
                $sql .= " union ";
            }

        }

        // echo "<br><br>" . $sql . "<br><br>";

        try {
            $c = ConexionModel::mdlConectar();
            $sentencia = $c->prepare($sql);
            $sentencia->execute();

            return $sentencia->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return ['Hubo un error en la consulta'];
        }
    }
}

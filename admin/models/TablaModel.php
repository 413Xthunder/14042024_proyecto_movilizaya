<?php

abstract class TablaModel
{

    public $tabla;
    public $c;

    public function __construct($tabla)
    {

        $this->c = ConexionModel::mdlConectar();

        $sql = "SHOW TABLES LIKE '" . strtolower(str_replace('Model', '', get_class($this))) . "%'";

        $result = $this->c->query($sql);

        if ($result && $result->rowCount() > 0) {

            $this->tabla = $tabla ?: $result->fetch()[0];
        } else {

            $this->tabla = $tabla;
        }
    }

    public function mdlAll()
    {

        $sql = "SELECT * FROM " . $this->tabla . " ";

        $result = $this->c->query($sql);

        if (!$result) {

            return false;
        }

        return $result->fetchAll(PDO::FETCH_OBJ);
    }

    public function mdlSelect($select, $from, $where, $groupBy, $imprimir_consulta)
    {


        // Exploto la cadena que me llega, ya que cada flechita corresponde a un JOIN
        $selecciones = explode('->', trim($from));
        $select = (is_array($select)) ? implode(",", $select) : $select;

        // dc($select);

        $sql = "";

        // dc($selecciones);

        // SELECCION......
        foreach ($selecciones as $i => $seleccion) {

            if (count($selecciones) > 1) {

                // La el select actual...
                $seleccion_actual = [
                    'tabla' => substr($seleccion, 0, strpos($seleccion, '(')),
                    'referencia' => substr(substr($seleccion, strpos($seleccion, '(') + 1), 0, -1),
                ];

            }
            else {
                // La el select actual...
                $seleccion_actual['tabla'] = $seleccion;
            }


            // Para iniciar la cadena sql...
            if ($i == 0) {

                $sql .= "SELECT $select FROM " . $seleccion_actual['tabla'] . " ";
            }
            // Una vez pasado el inicio...
            else {

                // Selección anterior, es necesario para las referencias
                $seleccion_anterior = [
                    'tabla' => substr($selecciones[$i - 1], 0, strpos($selecciones[$i - 1], '(')),
                    'referencia' => substr(substr($selecciones[$i - 1], strpos($selecciones[$i - 1], '(') + 1), 0, -1),
                ];

                // Si la columna actual y anterior coinciden se salta escribirla de nuevo en la cadena sql. Esto es así ya que muchas veces en una relación de N:M 
                // me interesa cambiar la referencia (referencia de la clave ajena), pero no me interesa hacer un inner join de la misma tabla.
                if ($seleccion_actual['tabla'] != $seleccion_anterior['tabla']) {

                    $sql .= "LEFT JOIN " . $seleccion_actual['tabla'] . " ON " . $seleccion_anterior['tabla'] . "." . $seleccion_anterior['referencia'] . " = "  . $seleccion_actual['tabla'] . "." . $seleccion_actual['referencia'] . " ";
                }
            }
        }

        if (!is_null($where)) {

            // WHERE.......
            if ($where && is_array($where)) {
    
                $sql .= "WHERE ";
    
                $i = 0;

                foreach ($where as $campo => $condicion) {
    
                    if (is_array($condicion)) {

                        $sql .= "$campo ". $condicion[0] ." " . $condicion[1];

                    }
                    else {

                        $sql .= "$campo = $condicion ";

                    }

    
                    if ($i != count($where) - 1) {
    
                        $sql .= " AND ";
                    }

                    $i++;

                }
            } else if ($where && gettype(intval($where)) == "integer") {
    
                $sql .= "WHERE id = :id ";
            }

        }

        // dc(count($groupBy));

        if (count($groupBy) > 0) {

            $sql .= " GROUP BY " . implode(",", $groupBy) . " ";

        }


        if ($imprimir_consulta) {

            dc($sql);
            
        }


        $sentencia = $this->c->prepare($sql);

        if (!is_null($where)) {

            if (!is_array($where) && gettype(intval($where)) == "integer") {
    
                $sentencia->bindValue(":id", $where);
            }

        }


        $sentencia->execute();

        return $sentencia->fetchAll(PDO::FETCH_OBJ);
    }

    public function mdlGetWhere($where, $tipoDato = 'STR')
    {

        $sql = "SELECT * FROM " . $this->tabla . " ";

        // var_dump($where);

        if ($where && is_array($where)) {

            $sql .= "WHERE ";

            foreach (array_keys($where) as $i => $campo) {

                $sql .= "$campo = :$campo ";

                if ($i != count($where) - 1) {

                    $sql .= "AND ";
                }
            }
        } else if ($where && gettype(intval($where)) == "integer") {

            $sql .= "WHERE id = :id ";
        }

        // dc($sql);
        // dc($where, 'where');


        $sentencia = $this->c->prepare($sql);

        if ($where && is_array($where)) {

            foreach ($where as $campo => $valor) {

                // echo $campo . " => " . $valor . "<br>";

                $sentencia->bindValue(":$campo", $valor);
            }
        } else if ($where && gettype(intval($where)) == "integer") {

            $sentencia->bindValue(":id", $where);
        }

        $sentencia->execute();

        // dd($sentencia->fetchAll(PDO::FETCH_OBJ));

        return $sentencia->fetchAll(PDO::FETCH_OBJ);
    }

    public function mdlInsert($value, $tipoDato = "STR")
    {


        $sql = "INSERT INTO " . $this->tabla . " (" . implode(', ', array_keys($value)) . ") VALUES (:" . implode(', :', array_keys($value)) . ")";

        // echo $sql;
        // exit();


        $sentencia = $this->c->prepare($sql);

        foreach ($value as $campo => $valor) {

            // echo $campo . " => " . $valor . "<br>";

            $sentencia->bindValue(":$campo", $valor, constant("PDO::PARAM_" . $tipoDato));
        }

        if (!$sentencia->execute()) {

            return false;
        }

        return $this->c->lastInsertId();
    }

    public function mdlUpdate($set, $where, $tipoDato = 'STR')
    {


        $sql = "UPDATE " . $this->tabla . " SET ";

        foreach (array_keys($set) as $i => $campo) {

            $sql .= "$campo = :$campo ";

            if ($i != count($set) - 1) {

                $sql .= ", ";
            }
        }

        $sql .= "WHERE ";

        foreach (array_keys($where) as $i => $campo) {

            $sql .= "$campo = :$campo ";

            if ($i != count($where) - 1) {

                $sql .= "AND ";
            }
        }

        // echo $sql;
        // exit()

        $sentencia = $this->c->prepare($sql);

        foreach ($set as $campo => $valor) {

            // echo $campo . " => " . $valor . "<br>";

            $sentencia->bindValue(":$campo", $valor, constant("PDO::PARAM_" . $tipoDato));
        }

        foreach ($where as $campo => $valor) {

            // echo $campo . " => " . $valor . "<br>";

            $sentencia->bindValue(":$campo", $valor, constant("PDO::PARAM_" . $tipoDato));
        }

        if (!$sentencia->execute()) {

            return false;
        }

        return true;
    }

    public function mdlDestroy($where, $tipoDato = 'STR')
    {

        // echo gettype($where);

        $sql = "DELETE FROM " . $this->tabla . " ";

        if (gettype($where) == "object") {

            $sql .= " WHERE id = ?";
            $sentencia = $this->c->prepare($sql);

            if (!$sentencia->execute([$where->id])) {

                return false;
            }

            return true;
        } else if (gettype($where) == "array") {

            foreach (array_keys($where) as $i => $campo) {

                $sql .= "WHERE $campo = :$campo ";

                if ($i != count($where) - 1) {

                    $sql .= "AND ";
                }
            }



            $sentencia = $this->c->prepare($sql);

            foreach ($where as $campo => $valor) {

                // echo $campo . " => " . $valor . "<br>";

                $sentencia->bindValue(":$campo", $valor, constant("PDO::PARAM_" . $tipoDato));
            }

            if (!$sentencia->execute()) {

                return false;
            }

            return true;
        } else if (gettype($where) == "integer") {

            $sql .= " WHERE id = ?";
            $sentencia = $this->c->prepare($sql);

            if (!$sentencia->execute([$where])) {

                return false;
            }

            return true;
        }

        return false;
    }

    public function mdlRAppend($tabla_ajena, $campos_ajenos, $objeto_actual, $clave_ajena = null)
    {

        $tabla_ajena = explode('->', $tabla_ajena);

        // dc($clave_ajena);
        // dc($objeto_actual);
        // dc($tabla_ajena);

        if (!$clave_ajena) {

            for ($i = 1; $i <= 2; $i++) {

                if (count($tabla_ajena) == 1) {

                    $aux_propiedad = substr($tabla_ajena[0], 0, -$i) . "_id";
                } else {

                    $aux_propiedad = $tabla_ajena[0] . "_" . substr($tabla_ajena[1], 0, -$i) . "_id";
                }


                // dc($aux_propiedad);

                if (isset($objeto_actual->$aux_propiedad)) {

                    $clave_ajena = $objeto_actual->$aux_propiedad;
                    break;
                }
            }
        }
        // dd($clave_ajena);


        // Si no se encuentra la clave ajena...
        if ($clave_ajena == null) {
            return $objeto_actual;
        }

        // dd($clave_ajena);

        $sql = "SELECT " . implode(', ', $campos_ajenos) . " FROM " . $tabla_ajena[count($tabla_ajena) - 1] . " WHERE id = ? ";

        // dc($sql);

        $sentencia = $this->c->prepare($sql);
        $sentencia->execute([$clave_ajena]);


        // Si no se encontraron resultados
        if ($sentencia->rowCount() == 0) {
            return $objeto_actual;
        }


        $objeto_ajeno = $sentencia->fetch(PDO::FETCH_OBJ);

        foreach ($objeto_ajeno as $propiedad => $valor) {

            $propiedad = $tabla_ajena[count($tabla_ajena) - 1] . "_" . $propiedad;

            $objeto_actual->$propiedad = $valor;
        }

        return $objeto_actual;
    }

    public function mdlLAppend($tabla_ajena, $campos_ajenos, $objeto_actual, $clave_ajena = null)
    {

        $tabla_ajena = explode('->', $tabla_ajena);

        // dc($clave_ajena);
        // dc($objeto_actual);
        // dc($tabla_ajena);

        if (!$clave_ajena) {

            if (count($tabla_ajena) == 1) {

                $tabla_ajena[1] = $tabla_ajena[0];
                $tabla_ajena[0] = $this->tabla;
            }

            // dd($tabla_ajena);


            if (isset($objeto_actual->id)) {

                $clave_ajena = $objeto_actual->id;
            }
        }
        // dd($clave_ajena);


        // Si no se encuentra la clave ajena...
        if ($clave_ajena == null) {
            return $objeto_actual;
        }

        // dd($clave_ajena);

        $sql = "SELECT " . implode(', ', $campos_ajenos) . " FROM " . $tabla_ajena[count($tabla_ajena) - 1] . " WHERE " . str_singularizar($tabla_ajena[0]) . "_id = ? ";
        // dc($sql);
        $sentencia = $this->c->prepare($sql);
        $sentencia->execute([$clave_ajena]);

        // Si no se encontraron resultados
        if ($sentencia->rowCount() == 0) {
            return $objeto_actual;
        }

        $objeto_ajeno = $sentencia->fetchAll(PDO::FETCH_OBJ);

        // dc($objeto_ajeno);

        // dd($tabla_ajena[count($tabla_ajena)-1]);

        $tabla = $tabla_ajena[count($tabla_ajena) - 1];

        $objeto_actual->$tabla = $objeto_ajeno;

        return $objeto_actual;
    }

    public function mdlRaw($sql)
    {

        $sentencia = $this->c->prepare($sql);
        $sentencia->execute();

        return $sentencia->fetchAll(PDO::FETCH_OBJ);
    }
}

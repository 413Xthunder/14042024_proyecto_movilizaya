<?php

class EspecificacionController
{

    private $tabla = 'especificaciones';

    public function ctrGetXId($id)
    {

        $where = array(
            'id' => $id
        );

        $vehicle = new EspecificacionModel();

        $respuesta = $vehicle->mdlGetWhere($where); //Sustituir opr el modelo correspondiente

        return $respuesta[0];
    }

    public function ctrAll()
    {
        $respuesta = (new EspecificacionModel)->mdlAll();
        return $respuesta;
    }

    public function ctrUpdate($set, $where)
    {
        $respuesta = (new EspecificacionModel)->mdlUpdate($set, $where);
        return $respuesta;
    }

    public function ctrInsert($value)
    {
        $respuesta = (new EspecificacionModel)->mdlInsert($value);
        return $respuesta;
    }

    public function ctrGetWhere($where)
    {
        $respuesta = (new EspecificacionModel)->mdlGetWhere($where);
        return $respuesta;
    }

    public function ctrDestroy($where)
    {
        $respuesta = (new EspecificacionModel)->mdlDestroy($where);
        return $respuesta;
    }

    public function ctrRaw($sql)
    {
        $respuesta = (new EspecificacionModel)->mdlRaw($sql);
        return $respuesta;
    }

    public function ctrSelect($select, $from, $where = null, $groupBy = [], $imprimir_consulta = false)
    {
        $respuesta = (new EspecificacionModel)->mdlSelect($select, $from, $where, $groupBy, $imprimir_consulta);
        return $respuesta;
    }

}

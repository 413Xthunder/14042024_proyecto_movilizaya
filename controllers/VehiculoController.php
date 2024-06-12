<?php

class VehiculoController
{

    private $tabla = 'vehiculos';

    public function ctrGetXId($id)
    {

        $where = array(
            'id' => $id
        );

        $vehicle = new VehiculoModel();

        $respuesta = $vehicle->mdlGetWhere($where); //Sustituir opr el modelo correspondiente

        return $respuesta[0];
    }

    public function ctrAll()
    {
        $respuesta = (new VehiculoModel)->mdlAll();
        return $respuesta;
    }

    public function ctrUpdate($set, $where)
    {
        $respuesta = (new VehiculoModel)->mdlUpdate($set, $where);
        return $respuesta;
    }

    public function ctrInsert($value)
    {
        $respuesta = (new VehiculoModel)->mdlInsert($value);
        return $respuesta;
    }

    public function ctrGetWhere($where)
    {
        $respuesta = (new VehiculoModel)->mdlGetWhere($where);
        return $respuesta;
    }

    public function ctrDestroy($where)
    {
        $respuesta = (new VehiculoModel)->mdlDestroy($where);
        return $respuesta;
    }

    public function ctrRaw($sql)
    {
        $respuesta = (new VehiculoModel)->mdlRaw($sql);
        return $respuesta;
    }

    public function ctrSelect($select,$campos, $where = null, $groupBy = [])
    {
        $respuesta = (new VehiculoModel)->mdlSelect($select,$campos, $where, $groupBy);
        return $respuesta;
    }
}

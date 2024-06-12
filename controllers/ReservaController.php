<?php

class ReservaController
{

    private $tabla = 'reservas';

    public function ctrGetXId($id)
    {

        $where = array(
            'id' => $id
        );

        $post = new ReservaModel();

        $respuesta = $post->mdlGetWhere($where); //Sustituir opr el modelo correspondiente

        return $respuesta[0];
    }

    public function ctrAll()
    {
        $respuesta = (new ReservaModel)->mdlAll();
        return $respuesta;
    }

    public function ctrUpdate($set, $where)
    {
        $respuesta = (new ReservaModel)->mdlUpdate($set, $where);
        return $respuesta;
    }

    public function ctrInsert($value)
    {
        $respuesta = (new ReservaModel)->mdlInsert($value);
        return $respuesta;
    }

    public function ctrGetWhere($where)
    {
        $respuesta = (new ReservaModel)->mdlGetWhere($where);
        return $respuesta;
    }

    public function ctrDestroy($where)
    {
        $respuesta = (new ReservaModel)->mdlDestroy($where);
        return $respuesta;
    }

    public function ctrRaw($sql)
    {
        $respuesta = (new ReservaModel)->mdlRaw($sql);
        return $respuesta;
    }

    public function ctrSelect($select,$campos, $where = null, $groupBy = [])
    {
        $respuesta = (new ReservaModel)->mdlSelect($select,$campos, $where, $groupBy);
        return $respuesta;
    }
}

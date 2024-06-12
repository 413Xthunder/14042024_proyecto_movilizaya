<?php

class MensajeController
{

    private $tabla = 'mensajes';

    public function ctrGetXId($id)
    {

        $where = array(
            'id' => $id
        );

        $post = new MensajeModel();

        $respuesta = $post->mdlGetWhere($where); //Sustituir opr el modelo correspondiente

        return $respuesta[0];
    }

    public function ctrAll()
    {
        $respuesta = (new MensajeModel)->mdlAll();
        return $respuesta;
    }

    public function ctrUpdate($set, $where)
    {
        $respuesta = (new MensajeModel)->mdlUpdate($set, $where);
        return $respuesta;
    }

    public function ctrInsert($value)
    {
        $respuesta = (new MensajeModel)->mdlInsert($value);
        return $respuesta;
    }

    public function ctrGetWhere($where)
    {
        $respuesta = (new MensajeModel)->mdlGetWhere($where);
        return $respuesta;
    }

    public function ctrDestroy($where)
    {
        $respuesta = (new MensajeModel)->mdlDestroy($where);
        return $respuesta;
    }

    public function ctrRaw($sql)
    {
        $respuesta = (new MensajeModel)->mdlRaw($sql);
        return $respuesta;
    }

    public function ctrSelect($select, $campos, $where = null, $groupBy = [])
    {
        $respuesta = (new MensajeModel)->mdlSelect($select, $campos, $where, $groupBy);
        return $respuesta;
    }
}

<?php

class PublicacionController
{

    private $tabla = 'Publicaciones';

    public function ctrGetXId($id)
    {

        $where = array(
            'id' => $id
        );

        $post = new PublicacionModel();

        $respuesta = $post->mdlGetWhere($where); //Sustituir opr el modelo correspondiente

        return $respuesta[0];
    }

    public function ctrAll()
    {
        $respuesta = (new PublicacionModel)->mdlAll();
        return $respuesta;
    }

    public function ctrUpdate($set, $where)
    {
        $respuesta = (new PublicacionModel)->mdlUpdate($set, $where);
        return $respuesta;
    }

    public function ctrInsert($value)
    {
        $respuesta = (new PublicacionModel)->mdlInsert($value);
        return $respuesta;
    }

    public function ctrGetWhere($where)
    {
        $respuesta = (new PublicacionModel)->mdlGetWhere($where);
        return $respuesta;
    }

    public function ctrDestroy($where)
    {
        $respuesta = (new PublicacionModel)->mdlDestroy($where);
        return $respuesta;
    }

    public function ctrRaw($sql)
    {
        $respuesta = (new PublicacionModel)->mdlRaw($sql);
        return $respuesta;
    }

    public function ctrSelect($select,$campos, $where = null, $groupBy = [])
    {
        $respuesta = (new PublicacionModel)->mdlSelect($select,$campos, $where, $groupBy);
        return $respuesta;
    }
}

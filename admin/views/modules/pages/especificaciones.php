<?php

$especificaciones = new EspecificacionController();

$select = ['especificaciones.*', 'COUNT(especificaciones_vehiculos.especificacion_id) AS numero_asignado'];
$from = 'especificaciones(id)->especificaciones_vehiculos(especificacion_id)';
$where = null;
$groupBy = ['id', 'especificacion'];

$especification = $especificaciones->ctrSelect($select, $from, $where, $groupBy);

// dd($especification);

TemplateController::ctrIncludeSelfPartial(__FILE__, compact('especification'));
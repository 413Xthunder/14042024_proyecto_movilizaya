<?php

$usuarios = new UsuarioController();

// Datos para construir la gráfica de usuarios X mes
$grafica_usuarios_por_mes = $usuarios->ctrGetUsuariosPorMes();

// // sql para sacar los usuarios premium, no premium y los que lo tienen deshabilitado
// $sql = "
// SELECT 'Premiums' as tipo_usuario, COUNT(*) as cantidad
// FROM usuarios 
// WHERE premium = 0 
// AND admin = 1 
// AND activo = 0
// UNION 
// SELECT 'No premium', COUNT(*) 
// FROM usuarios 
// WHERE premium = 1 
// AND admin = 1 
// AND activo = 0 
// UNION 
// SELECT 'Premium deshabilitado', COUNT(*) 
// FROM usuarios 
// WHERE (admin = 1 AND activo = 1) 
// OR (admin = 0 AND activo = 0) 
// ";

// Ejecuto el sql
// $grafica_usuarios_normales_y_premium = objecto_a_array($usuarios->ctrRaw($sql));

// sql para sacar los usuarios activos, no activos y los que lo tienen deshabilitado
$sql = "
SELECT 'Activo' as tipo_usuario, COUNT(*) as cantidad
FROM usuarios 
WHERE activo = 0 
AND admin = 1 
UNION 
SELECT 'No activo', COUNT(*) 
FROM usuarios 
WHERE activo = 1 
UNION 
SELECT 'Activo deshabilitado', COUNT(*) 
FROM usuarios 
WHERE admin = 0 
";

// Ejecuto el sql
$grafica_usuarios_activos = objecto_a_array($usuarios->ctrRaw($sql));

// dc($grafica_usuarios_activos);

// Incluyo la plantilla del fichero y le paso las variables
TemplateController::ctrIncludeSelfPartial(__FILE__, compact('grafica_usuarios_por_mes','grafica_usuarios_activos'));
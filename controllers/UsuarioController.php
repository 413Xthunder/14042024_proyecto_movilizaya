<?php

class UsuarioController
{

    private $tabla = 'usuarios';

    public function ctrLogin()
    {

        if (isset($_POST['login'])) {

            if (empty($_POST['usuario'])) {

                return '<script> Swal.fire({
                        title: "Error",
                        text: "Campo nombre vacío",
                        icon: "error"
                      }); </script>';
            }

            if (empty($_POST['password'])) {

                return '<script> Swal.fire({
                        title: "Error",
                        text: "Campo password vacío",
                        icon: "error"
                      }); </script>';
            }

            if (!validar_expresion('[a-zA-Z0-9Ññ ]', $_POST['usuario'])) {

                return '<script> Swal.fire({
                        title: "Error",
                        text: "Nombre inválido",
                        icon: "error"
                      }); </script>';
            }

            if (!validar_expresion('[a-zA-Z0-9]', $_POST['password'])) {

                return '<script> Swal.fire({
                        title: "Error",
                        text: "Contraseña inválida",
                        icon: "error"
                      }); </script>';
            }

            $where = array(
                "usuario" => $_POST['usuario'],
                "password" => $_POST['password']
            );

            // var_dump($where);

            $usuario = new UsuarioModel();

            $respuesta = $usuario->mdlGetWhere($where);

            // var_dump($respuesta);
            // exit();  

            if (count($respuesta) != 1) {

                return '<script> Swal.fire({
                        title: "Error",
                        text: "El usuario no existe",
                        icon: "warning"
                      }); </script>';
            }

            $_SESSION['usuario']['id'] = $respuesta[0]['id'];
            $_SESSION['usuario']['nombre'] = $respuesta[0]['nombre'];
            $_SESSION['usuario']['usuario'] = $respuesta[0]['usuario'];
            $_SESSION['usuario']['tipo'] = 'usuario';

            Go('inicio');

            return;
        }
    }

    public function ctrRegistrarse()
    {

        if (isset($_POST['registro'])) {

            if (empty($_POST['usuario'])) {

                return '<script> Swal.fire({
                        title: "Error",
                        text: "Campo nombre vacío",
                        icon: "error"
                      }); </script>';
            }

            if (empty($_POST['password'])) {

                return '<script> Swal.fire({
                        title: "Error",
                        text: "Campo password vacío",
                        icon: "error"
                      }); </script>';
            }

            if (!validar_expresion('[a-zA-Z0-9Ññ ]', $_POST['usuario'])) {

                return '<script> Swal.fire({
                        title: "Error",
                        text: "Usuario inválido",
                        icon: "error"
                      }); </script>';
            }

            if (!validar_expresion('[a-zA-Z0-9]', $_POST['password'])) {

                return '<script> Swal.fire({
                        title: "Error",
                        text: "Contraseña inválida",
                        icon: "error"
                      }); </script>';
            }

            $where = array(
                "usuario" => $_POST['usuario'],
            );

            // var_dump($where);

            $usuario = new UsuarioModel();

            $respuesta = $usuario->mdlGetWhere($where); //Sustituir por el modelo correspondiente

            if (!empty($respuesta)) {

                return '<script> Swal.fire({
                        title: "Error",
                        text: "El usuario ya existe",
                        icon: "warning"
                      }); </script>';
            }

            $value = array(
                'nombre' => $_POST['nombre'],
                'usuario' => $_POST['usuario'],
                'password' => $_POST['password']
            );

            $respuesta = $usuario->mdlInsert($value); //Sustituir por el modelo correspondiente

            // echo $respuesta;

            return '<script> Swal.fire({
                    title: "Exito",
                    text: "El usuario se ha registrado",
                    icon: "success"
                  }); </script>';
        }
    }

    public function ctrGetXId($idUsuario)
    {

        $where = array(
            'id' => $idUsuario
        );

        $usuario = new UsuarioModel();

        $respuesta = $usuario->mdlGetWhere($where); //Sustituir opr el modelo correspondiente

        return $respuesta[0];
    }

    public function ctrControlUsuario($usuario)
    { // Hay 3 valores posibles conectado = true, desconectado = false, usuario/s específico = tipo/s de usuario

        if ($usuario === true) { //Se compruebas que el usuario tenga la sesión iniciada
            if (!isset($_SESSION['usuario'])) {

                return Go('inicio');
            }
        } elseif ($usuario === false) { //Se comprueba que el usuario esté desconectado

            if (isset($_SESSION['usuario'])) {

                return Go('inicio');
            }
        } else { //Se comprueba que el tipo de usuario esté permitido (En este caso $usuario debe de ser un array con los usuarios permitidos)

            if (!isset($_SESSION['usuario'])) { //Es necesario que el usuario tenga la sesión iniciada

                return Go('inicio');
            }

            if (!in_array($_SESSION['usuario']['tipo'], $usuario)) { // Si la sesión del usuario no coinciden con los valores esperados vuelve a inicio

                return Go('inicio');
            }
        }
    }

    public function ctrGetUsuariosPorMes()
    {

        $respuesta = UsuarioModel::mdlGetUsuariosPorMes();
        return $respuesta;
    }

    public function ctrAll()
    {
        $respuesta = (new UsuarioModel)->mdlAll();
        return $respuesta;
    }

    public function ctrUpdate($set, $where)
    {
        $respuesta = (new UsuarioModel)->mdlUpdate($set, $where);
        return $respuesta;
    }

    public function ctrGetTotalDeAdministradores()
    {

        $where = array(
            'admin' => 0,
        );

        $respuesta = (new UsuarioModel)->mdlGetWhere($where);

        return count($respuesta);
    }

    public function ctrInsert($value)
    {
        $respuesta = (new UsuarioModel)->mdlInsert($value);
        return $respuesta;
    }

    public function ctrGetWhere($where)
    {
        $respuesta = (new UsuarioModel)->mdlGetWhere($where);
        return $respuesta;
    }

    public function ctrDestroy($where)
    {
        $respuesta = (new UsuarioModel)->mdlDestroy($where);
        return $respuesta;
    }

    public function ctrRaw($sql)
    {
        $respuesta = (new UsuarioModel)->mdlRaw($sql);
        return $respuesta;
    }

    public function ctrSelect($select,$campos, $where = null, $groupBy = [])
    {
        $respuesta = (new PublicacionModel)->mdlSelect($select,$campos, $where, $groupBy);
        return $respuesta;
    }
    
}


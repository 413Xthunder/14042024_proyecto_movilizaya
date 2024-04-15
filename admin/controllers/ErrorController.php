<?php

class ErrorController
{

    public static $ultimo_error;
    public static $modo_desarrollador;

    public function __construct()
    {
        self::$ultimo_error = "";

        set_error_handler(array($this, 'ctrErrorHandler'));
        set_exception_handler(array($this, 'ctrExceptionHandler'));
    }

    public static function ctrManejarError500($codigo, $modo_desarrollador = false)
    {
        self::$modo_desarrollador = $modo_desarrollador;
        
        try {
            return $codigo();
        } catch (Exception $e) {
            self::ctrExceptionHandler($e);
            die();
        }
    }

    public static function ctrManejarError404()
    {
        http_response_code(404);
        include PUBLIC_TEMPLATE . "/header.php";
        include PUBLIC_TEMPLATE . "/sidebar.php";
        include PUBLIC_TEMPLATE . "/breadcrumbs.php";
        include PUBLIC_TEMPLATE . "/404.php";
        include PUBLIC_TEMPLATE . "/footer.php";
        die();
    }

    public function ctrErrorHandler($errno, $errstr)
    {

        ob_clean();

        $error = [
            'message' => $errstr,
        ];
        if (self::$modo_desarrollador) {
            $error ['file'] = error_get_last()['file'];
            $error['line'] = error_get_last()['line'];
        }
        self::$ultimo_error = $error['message'];

        if (self::$modo_desarrollador) {
            self::$ultimo_error .=  ". en el fichero: " . $error['file'] . ". en la línea: " . $error['line'];
        }

        http_response_code(500);
        include PUBLIC_TEMPLATE . "/header.php";
        include PUBLIC_TEMPLATE . "/sidebar.php";
        include PUBLIC_TEMPLATE . "/breadcrumbs.php";
        include PUBLIC_TEMPLATE . "/500.php";
        include PUBLIC_TEMPLATE . "/footer.php";

        exit();
    }

    public function ctrExceptionHandler($exception)
    {

        ob_clean();

        $error = [
            'message' => $exception->getMessage(),
        ];
        if (self::$modo_desarrollador) {
            $error ['file'] = $exception->getFile();
            $error ['line'] = $exception->getLine();
        }
        self::$ultimo_error = $error['message'];

        if (self::$modo_desarrollador) {
            self::$ultimo_error .=  ". en el fichero: " . $error['file'] . ". en la línea: " . $error['line'];
        }

        http_response_code(500);
        include PUBLIC_TEMPLATE . "/header.php";
        include PUBLIC_TEMPLATE . "/sidebar.php";
        include PUBLIC_TEMPLATE . "/breadcrumbs.php";
        include PUBLIC_TEMPLATE . "/500.php";
        include PUBLIC_TEMPLATE . "/footer.php";
        exit();
    }
}

<?php

    $errorController = new ErrorController();
        
    include PUBLIC_TEMPLATE . "/whitelist.php"; 
    include PUBLIC_PAGES . "/$modulo" . ".php";
    ob_clean();
    include PUBLIC_TEMPLATE . "/header.php";
    include PUBLIC_TEMPLATE . "/sidebar.php";
    include PUBLIC_TEMPLATE . "/breadcrumbs.php";
    include PUBLIC_PAGES . "/$modulo" . ".php";
    include PUBLIC_TEMPLATE . "/footer.php";


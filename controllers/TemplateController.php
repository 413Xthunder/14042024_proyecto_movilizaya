    <?php

    class TemplateController
    {

        public function ctrGoTemplate()
        {

            include('views/template.php');
        }

        public static function ctrAddContentToHead()
        {

            $plugin = "";

            if (DATATABLE) {

                $plugin = "<link rel='stylesheet' type='text/css' href='https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css'>";
            }

            if (SWEET_ALERT) {

                $plugin .= "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            }

            if (BOOTSTRAP) {

                $plugin .= "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN' crossorigin='anonymous'>";
                $plugin .= "<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js' integrity='sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL' crossorigin='anonymous'></script>";
            }

            return $plugin;
        }

        public static function ctrAddContentToFooter()
        {

            $plugin = NULL;

            if (DATATABLE) {


                $plugin .= "<script src='https://code.jquery.com/jquery-3.6.0.min.js'></script>";
                $plugin .= "<script type='text/javascript' charset='utf8' src='https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js'></script>";
            }

            if (FONT_AWESOME) {

                $plugin .= "<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css'>";
            }

            return $plugin;
        }

        public static function ctrPrintBreadcrumbs($breadcrumbs, $separacion = "/")
        {


            $breadcrumbsHTML = '<ol class="breadcrumbs">';

            foreach ($breadcrumbs as $breadcumb => $enlace) {

                $breadcrumbsHTML .= "<li>";
                if ($enlace) {
                    $breadcrumbsHTML .= "<a href='" . $enlace . "'>";
                } else {
                    $breadcrumbsHTML .= "<span>";
                }

                $breadcrumbsHTML .= $breadcumb;

                if ($enlace) {
                    $breadcrumbsHTML .= "</a>";
                } else {
                    $breadcrumbsHTML .= "</span>";
                }

                $breadcrumbsHTML .= "</li>";
            }

            $breadcrumbsHTML .= '</ol>';

            return $breadcrumbsHTML;
        }

        public static function ctrIncludeSelfPartial($file, $variables = [])
        {

            extract($variables);

            include PUBLIC_PAGES . "/partials/" . basename(str_replace('.php', '', $file)) . ".view.php";
            return;
        }

        public static function ctrPrintTableHead($array, $exclude)
        {
            foreach ($array[0] as $column => $dato) {
                if (!in_array(str_replace('_', ' ', $column), $exclude)) {
                    echo "<th class='text-center'>" . str_replace('_', ' ', $column) . "</th>";
                }
            }
        }
    }

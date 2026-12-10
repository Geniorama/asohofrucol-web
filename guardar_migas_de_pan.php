<?php
session_start();
if(count($_SESSION['breadcrumbs'])>30){
	 session_unset();
        session_destroy();
        $_SESSION = array();
        exit; // Sale del script d
	
}
// Verifica si existe un array en $_SESSION para almacenar las páginas visitadas
if (!isset($_SESSION['breadcrumbs'])) {
    $_SESSION['breadcrumbs'] = array();
}

// Obtén los valores enviados por la solicitud AJAX
$target = isset($_POST['target']) ? $_POST['target'] : '';
$breadcrumb = isset($_POST['breadcrumb']) ? $_POST['breadcrumb'] : '';

// Agrega el destino y las migas de pan al array si no están vacíos
if (!empty($target)) {
    $_SESSION['breadcrumbs'][] = $target;
   
}

// Crea un array con las migas de pan
$breadcrumbs = array();
foreach ($_SESSION['breadcrumbs'] as $index => $page) {
    // Comprueba si es la página actual
    $is_current = ($index === count($_SESSION['breadcrumbs']) - 1);

    // Crea el HTML para la migaja de pan
    $breadcrumb_html = '';
    if ($is_current) {
        $breadcrumb_html .= '<span style="color: green;">' . $page . '</span>';
    } else {
        $breadcrumb_html .= '<a href="' . $page . '" style="color: gray; text-decoration: none;">' . $page . '</a>';
    }

    // Agrega el separador "/" si no es la última página
    if (!$is_current) {
        $breadcrumb_html .= '<span style="color: gray;">&nbsp;/&nbsp;</span>';
    }

    // Agrega la migaja de pan al array
    $breadcrumbs[] = $breadcrumb_html;
}

// Devuelve el HTML de las migas de pan como una cadena JSON
echo json_encode($breadcrumbs);
?>

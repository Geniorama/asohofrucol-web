<?php
include 'admin/inc/adodb5/adodb.inc.php';
date_default_timezone_set('America/bogota');
//conexion odbc sqlserver
$db = ADONewConnection('odbc_mssql');
$dsn = "Driver={SQL Server};Server=WIN-S48BPHQLBM1\PAGINAWEB;Database=asohofrucol;";
$db->Connect($dsn, 'sa', 'As0h0fruc01');
$db->debug = false;
$db->SetFetchMode(ADODB_FETCH_ASSOC);
$db->setCharset('utf8');


$base_url = "";

$base_url = str_replace($base_url, "", $_SERVER['REQUEST_URI']);

$a = explode("?", $base_url);

// URLs /fnfh/... y /administrador-fondo (estructura aprobada, ver inc/as-rutas.php)
include_once __DIR__ . '/inc/as-rutas.php';
$asRutaInfo = as_rutas_analizar($a[0]);
$current_uri = array('', $asRutaInfo['pagina'] === 'home' ? '' : $asRutaInfo['pagina']);

if (empty($current_uri[1])) {

  define('CURRENT_PAGE', 'home');

  define('CURRENT_FILE', 'home.php');
} elseif (strtolower($current_uri[1]) == "index") {

  define('CURRENT_PAGE', 'home');

  define('CURRENT_FILE', 'home.php');
} else {

  define('CURRENT_PAGE', $current_uri[1]);

  define('CURRENT_FILE', $current_uri[1] . ".php");
}

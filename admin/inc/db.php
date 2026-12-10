<?php
if(preg_match("/dominio.com/i",$_SERVER["HTTP_HOST"])){
	define('DB_SERVER','Driver={SQL Server};Server=WIN-S48BPHQLBM1\PAGINAWEB;Database=asohofrucol;');
	define('DB_TIPO','odbc_mssql');
	define('DB_DEBUG',false);
	define('DB_USER','sa');
	define('DB_CLAVE','As0h0fruc01');
	define('DB_DB','asohofrucol');
}else{
	define('DB_SERVER','Driver={SQL Server};Server=WIN-S48BPHQLBM1\PAGINAWEB;Database=asohofrucol;');
	define('DB_TIPO','odbc_mssql');
	define('DB_DEBUG',false);
	define('DB_USER','sa');
	define('DB_CLAVE','As0h0fruc01');
	define('DB_DB','asohofrucol');
}
define('DB_SCHEMAS2', 'Driver={SQL Server};Server=WIN-S48BPHQLBM1\PAGINAWEB;Database=schemas;');


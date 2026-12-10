<?php
include 'adodb5/adodb.inc.php';
$db =ADONewConnection('odbc_mssql');
	$dsn = "Driver={SQL Server};Server=WIN-S48BPHQLBM1\PAGINAWEB;Database=asohofrucol;";
	$db->Connect($dsn,'sa','As0h0fruc01');             
    $db->SetFetchMode(ADODB_FETCH_ASSOC); 
    $rs = $db->Execute("select TOP 3 * from ciudades");
 while(!$rs->EOF){
	echo "Saldo: ".$rs->fields["id"];

	 $rs->MoveNext();
 }
 
 $db->Close();
?>
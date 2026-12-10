<?php
include("config.php"); 
$direcciones=$db->Execute("SELECT directoriooficinas.*,departamentos.codigo FROM directoriooficinas LEFT JOIN departamentos ON departamentos.id=directoriooficinas.departamento_id WHERE departamentos.codigo=".$_POST["codigo"]);
?>
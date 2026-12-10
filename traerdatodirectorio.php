<?php
include("config.php");
$sql="
	SELECT
		directoriooficinas.*, departamentos.codigo, departamentos.departamento
	FROM directoriooficinas
	LEFT JOIN departamentos ON departamentos.id=directoriooficinas.departamento_id
	WHERE departamentos.codigo='".$_POST["codigo"]."' AND directoriooficinas.estado=1
";
$direcciones=$db->Execute($sql);

if($direcciones->_numOfRows>0){
	echo utf8_encode($direcciones->fields["nombre"]."&".$direcciones->fields["direccion"]."&".$direcciones->fields["celular"]."&".$direcciones->fields["email"]."&".$direcciones->fields["departamento"]);
}else{
	echo "n/a&n/a&n/a&n/a&n/a";
}
?>
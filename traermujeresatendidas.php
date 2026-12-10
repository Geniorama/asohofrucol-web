<?php
include("config.php");

$sql = "
	SELECT mujeresatendidas.*, departamentos.codigo, departamentos.departamento
	FROM mujeresatendidas
	LEFT JOIN departamentos ON departamentos.id=mujeresatendidas.departamento_id
	WHERE departamentos.codigo='".$_POST["codigo"]."'
";
$direcciones=$db->Execute($sql);

if($direcciones->_numOfRows>0){
	$sale = $direcciones->fields["nombre"]
			."&"
			.$direcciones->fields["direccion"]
			."&"
			.$direcciones->fields["celular"]
			."&"
			.$direcciones->fields["email"]
			."&"
			.$direcciones->fields["departamento"];
	echo utf8_encode($sale);
}else{
	echo "na";
}
?>
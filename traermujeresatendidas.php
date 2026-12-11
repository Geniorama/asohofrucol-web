<?php
include("config.php");

// El código del departamento se valida antes de usarlo (antes iba sin escapar en el SQL)
$codigo = isset($_POST["codigo"]) ? trim((string)$_POST["codigo"]) : '';
if(!preg_match('/^[A-Za-z0-9\-]{1,20}$/', $codigo)){ echo "na"; exit; }

$sql = "
	SELECT mujeresatendidas.*, departamentos.codigo, departamentos.departamento
	FROM mujeresatendidas
	LEFT JOIN departamentos ON departamentos.id=mujeresatendidas.departamento_id
	WHERE departamentos.codigo=" . $db->qstr($codigo) . "
";
$direcciones=$db->Execute($sql);

if($direcciones && $direcciones->_numOfRows>0){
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

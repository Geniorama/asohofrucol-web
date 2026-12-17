<?php
class configuracionesController extends baseControl
{
	// Ajuste Ekon 7 footer 3 (17 dic): la subida usaba ../img/... (depende del directorio actual) y guardaba
	// el enlace aunque el archivo no se copiara; por eso el PDF daba 403. Ahora ruta absoluta y aviso si falla.
	private $msgArch = '';

	public $valor;
	public $obj;

	public function __construct()
	{
		veraut();
		include_once("model/configuracionesModel.php");
		$this->obj = new configuracionesModel();
	}

	public function index()
	{
		if ($this->obj->cantidad() < 10001) {
			$sale = $this->obj->listar();
			$msg = 1;
		} else {
			$sale = new nada();
			$msg = 2;
		}
		include("view/_header.php");
		include("view/configuraciones_index.php");
		include("view/_footer.php");
	}

	public function ver()
	{
		$sale = $this->obj->ver($this->valor[0]);
		include("view/_header.php");
		include("view/configuraciones_ver.php");
		include("view/_footer.php");
	}

	public function filtrar()
	{
		if (count($_POST) > 0) {
			$llega = limpia2($_POST);
			$sale = $this->obj->filtrar($llega);
			$msg = 0;
		} else {
			if ($this->obj->cantidad() < 10001) {
				$sale = $this->obj->listar();
				$msg = 1;
			} else {
				$sale = new nada();
				$msg = 2;
			}
		}
		include("view/_header.php");
		include("view/configuraciones_index.php");
		include("view/_footer.php");
	}

	public function agregar()
	{
		include("view/_header.php");
		include("view/configuraciones_agregar.php");
		include("view/_footer.php");
	}

	public function agregando()
	{


		$entra = limpia2($_POST);
		$entra["creado"] = date("Y-m-d H:i:s");
		$ret = $this->obj->agregando($entra);

		$fileDataarchivo = $_FILES['archivo'];





		$tempFile2 = $fileDataarchivo['tmp_name'];
		$fileTypes2 = array('pdf', 'doc', 'docx');
		$fileParts2 = pathinfo($fileDataarchivo['name']);
		if (in_array(strtolower($fileParts2['extension']), $fileTypes2) && filesize($tempFile2) > 0) {
			if (@move_uploaded_file($tempFile2, dirname(__DIR__, 2) . '/img/configuracionesFiles/' . $ret->fields["id"] . $entra["nombre"] . '.' . $fileParts2['extension'])) {
				$entra2['archivo'] = PATU . 'img/configuracionesFiles/' . $ret->fields["id"] . $entra["nombre"] . '.' . $fileParts2['extension'];
			} else {
				$this->msgArch = ' ' . __("(el archivo no se guardó: revise el permiso de escritura de img/configuracionesFiles en el servidor)");
			}
		}



		$reted = $this->obj->editando($ret->fields["id"], $entra2);
		$_SESSION["alertas"] = ($ret->fields["id"]) ? iok() . __("Se agrego la informacion") : ierror() . __("Problema al agregar");
		if ($this->msgArch !== '') $_SESSION["alertas"] .= ierror() . $this->msgArch;
		header("Location: " . PATO . "configuraciones/");
		exit;
	}

	public function editar()
	{
		$sale = $this->obj->editar($this->valor[0]);
		include("view/_header.php");
		include("view/configuraciones_editar.php");
		include("view/_footer.php");
	}

	public function editando()
	{
		$fileData = $_FILES['img'];
		$fileDataarchivo = $_FILES['archivo'];
		$entra = limpia2($_POST);
		$entra["editado"] = date("Y-m-d H:i:s");

		$tempFile = $fileData['tmp_name'];
		$fileTypes = array('jpg', 'jpeg', 'gif', 'png', 'svg');
		$fileParts = pathinfo($fileData['name']);
		if (in_array(strtolower($fileParts['extension']), $fileTypes) && filesize($tempFile) > 0) {
			if (@move_uploaded_file($tempFile, dirname(__DIR__, 2) . '/img/configuraciones/' . $this->valor[0] . '.' . $fileParts['extension'])) {
				$entra['img'] = PATU . 'img/configuraciones/' . $this->valor[0] . '.' . $fileParts['extension'];
			} else {
				$this->msgArch = ' ' . __("(el archivo no se guardó: revise el permiso de escritura de img/configuraciones en el servidor)");
			}
		}




		$tempFile2 = $fileDataarchivo['tmp_name'];
		$fileTypes2 = array('pdf', 'doc', 'docx');
		$fileParts2 = pathinfo($fileDataarchivo['name']);
		if (in_array(strtolower($fileParts2['extension']), $fileTypes2) && filesize($tempFile2) > 0) {
			if (@move_uploaded_file($tempFile2, dirname(__DIR__, 2) . '/img/configuracionesFiles/' . $this->valor[0] . $entra["nombre"] . '.' . $fileParts2['extension'])) {
				$entra['archivo'] = PATU . 'img/configuracionesFiles/' . $this->valor[0] . $entra["nombre"] . '.' . $fileParts2['extension'];
			} else {
				$this->msgArch = ' ' . __("(el archivo no se guardó: revise el permiso de escritura de img/configuracionesFiles en el servidor)");
			}
		}



		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se actualizo la informacion") : ierror() . __("Problema al editar");
		if ($this->msgArch !== '') $_SESSION["alertas"] .= ierror() . $this->msgArch;
		header("Location: " . PATO . "configuraciones/");
		exit;
	}

	public function eliminar()
	{
		$ret = $this->obj->eliminar($this->valor[0]);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se elimino correctamente") : ierror() . __("Problema al eliminar");
		header("Location: " . PATO . "configuraciones/");
		exit;
	}

	public function activar()
	{
		$entra["editado"] = date("Y-m-d H:i:s");
		$entra["estado"] = 1;
		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se Activo correctamente") : ierror() . __("Problema al Activar");
		header("Location: " . PATO . "configuraciones/");
		exit;
	}

	public function desactivar()
	{
		$entra["editado"] = date("Y-m-d H:i:s");
		$entra["estado"] = 0;
		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se Desactivo correctamente") : ierror() . __("Problema al Desactivar");
		header("Location: " . PATO . "configuraciones/");
		exit;
	}

	public function descargar()
	{
		$rs = $this->obj->ver($this->valor[0]);
		header("Content-length: " . $rs->fields[$this->valor[1] . "_size"]);
		header("Content-type: " . $rs->fields[$this->valor[1] . "_type"]);
		header("Content-Disposition: attachment; filename=" . $rs->fields[$this->valor[1] . "_name"]); //inline
		echo $rs->fields[$this->valor[1]];
		exit;
	}
}

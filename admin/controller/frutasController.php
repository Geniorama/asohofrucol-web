<?php
class frutasController extends baseControl
{

	public $valor;
	public $obj;

	public function __construct()
	{
		veraut();
		include_once("model/frutasModel.php");
		$this->obj = new frutasModel();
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
		include("view/frutas_index.php");
		include("view/_footer.php");
	}

	public function ver()
	{
		$sale = $this->obj->ver($this->valor[0]);
		include("view/_header.php");
		include("view/frutas_ver.php");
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
		include("view/frutas_index.php");
		include("view/_footer.php");
	}

	public function agregar()
	{
		include("view/_header.php");
		include("view/frutas_agregar.php");
		include("view/_footer.php");
	}

	public function agregando()
	{

		$entra = $_POST;
		$entra["creado"] = date("Y-m-d H:i:s");

		$ret = $this->obj->agregando($entra);
		$fileData = $_FILES['img'];

		$tempFile = $fileData['tmp_name'];
		$fileTypes = array('jpg', 'jpeg', 'gif', 'png', 'svg');
		$fileParts = pathinfo($fileData['name']);
		if (in_array(strtolower($fileParts['extension']), $fileTypes) && filesize($tempFile) > 0) {
			move_uploaded_file($tempFile, '../img/frutas/' . $ret . '.' . $fileParts['extension']);
			$entra['img'] = PATU . 'img/frutas/' . $ret . '.' . $fileParts['extension'];
		}
		$reted = $this->obj->editando($ret, $entra['img']);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se agrego la informacion") : ierror() . __("Problema al agregar");
		header("Location: " . PATO . "frutas/");
		exit;
	}

	public function editar()
	{
		$sale = $this->obj->editar($this->valor[0]);
		include("view/_header.php");
		include("view/frutas_editar.php");
		include("view/_footer.php");
	}

	public function editando()
	{
		$fileData = $_FILES['img'];
		$entra = $_POST;
		$entra["editado"] = date("Y-m-d H:i:s");

		$tempFile = $fileData['tmp_name'];
		$fileTypes = array('jpg', 'jpeg', 'gif', 'png', 'svg');
		$fileParts = pathinfo($fileData['name']);
		if (in_array(strtolower($fileParts['extension']), $fileTypes) && filesize($tempFile) > 0) {
			move_uploaded_file($tempFile, '../img/frutas/' . $this->valor[0] . '.' . $fileParts['extension']);
			$entra['img'] = PATU . 'img/frutas/' . $this->valor[0] . '.' . $fileParts['extension'];
		}
		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se actualizo la informacion") : ierror() . __("Problema al editar");
		header("Location: " . PATO . "frutas/");
		exit;
	}

	public function eliminar()
	{
		$ret = $this->obj->eliminar($this->valor[0]);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se elimino correctamente") : ierror() . __("Problema al eliminar");
		header("Location: " . PATO . "frutas/");
		exit;
	}

	public function activar()
	{
		$entra["editado"] = date("Y-m-d H:i:s");
		$entra["estado"] = 1;
		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se Activo correctamente") : ierror() . __("Problema al Activar");
		header("Location: " . PATO . "frutas/");
		exit;
	}

	public function desactivar()
	{
		$entra["editado"] = date("Y-m-d H:i:s");
		$entra["estado"] = 0;
		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se Desactivo correctamente") : ierror() . __("Problema al Desactivar");
		header("Location: " . PATO . "frutas/");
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

<?php
class formatosController extends baseControl
{

	public $valor;
	public $obj;

	public function __construct()
	{
		veraut();
		include_once("model/formatosModel.php");
		$this->obj = new formatosModel();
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
		include("view/formatos_index.php");
		include("view/_footer.php");
	}

	public function ver()
	{
		$sale = $this->obj->ver($this->valor[0]);
		include("view/_header.php");
		include("view/formatos_ver.php");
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
		include("view/formatos_index.php");
		include("view/_footer.php");
	}

	public function agregar()
	{
		include("view/_header.php");
		include("view/formatos_agregar.php");
		include("view/_footer.php");
	}

	public function agregando()
	{


		$entra = limpia2($_POST);
		$entra["creado"] = date("Y-m-d H:i:s");
		$ret = $this->obj->agregando($entra);

		$fileDataarchivo = $_FILES['archivo'];


		if ($entra["tipo"] == 1) {
			$tempFile2 = $fileDataarchivo['tmp_name'];
			$fileTypes2 = array('pdf', 'doc', 'docx', 'xls', 'xlsx');
			$fileParts2 = pathinfo($fileDataarchivo['name']);
			if (in_array(strtolower($fileParts2['extension']), $fileTypes2) && filesize($tempFile2) > 0) {
				move_uploaded_file($tempFile2, '../img/formatosFiles/' .  $ret->fields["id"] . $entra["nombre"] . '.' . $fileParts2['extension']);
				$entra2['archivo'] = PATU . 'img/formatosFiles/' . $ret->fields["id"] . $entra["nombre"] . '.' . $fileParts2['extension'];
			}
		}

		if ($entra["tipo"] == 0) {

			for ($i = 1; $i < 11; $i++) {
				$fileDataarchivo = $_FILES['archivo' . $i];
				$tempFile2 = $fileDataarchivo['tmp_name'];
				$nombre = $fileDataarchivo['name'] . $i;
				$fileTypes2 = array('pdf', 'doc', 'docx', 'xls', 'xlsx');
				$fileParts2 = pathinfo($fileDataarchivo['name']);
				if (in_array(strtolower($fileParts2['extension']), $fileTypes2) && filesize($tempFile2) > 0) {
					move_uploaded_file($tempFile2, '../img/formatosFiles/' .  $nombre . '.' . $fileParts2['extension']);
					$entra2['archivo' . $i] = PATU . 'img/formatosFiles/' . $nombre . '.' . $fileParts2['extension'];
				}
			}
		}
		$reted = $this->obj->editando($ret->fields["id"], $entra2);
		$_SESSION["alertas"] = ($ret->fields["id"]) ? iok() . __("Se agrego la informacion") : ierror() . __("Problema al agregar");
		header("Location: " . PATO . "formatos/");
		exit;
	}

	public function editar()
	{
		$sale = $this->obj->editar($this->valor[0]);
		include("view/_header.php");
		include("view/formatos_editar.php");
		include("view/_footer.php");
	}

	public function editando()
	{

		$fileDataarchivo = $_FILES['archivo'];
		$entra = limpia2($_POST);
		$entra["editado"] = date("Y-m-d H:i:s");



		if ($entra["tipo"] == 1) {

			$tempFile2 = $fileDataarchivo['tmp_name'];
			$fileTypes2 = array('pdf', 'doc', 'docx', 'xls', 'xlsx');
			$fileParts2 = pathinfo($fileDataarchivo['name']);
			$nombre = $fileDataarchivo['name'];
			if (in_array(strtolower($fileParts2['extension']), $fileTypes2) && filesize($tempFile2) > 0) {
				move_uploaded_file($tempFile2, '../img/formatosFiles/' .  $this->valor[0] . $nombre . '.' . $fileParts2['extension']);
				$entra['archivo'] = PATU . 'img/formatosFiles/' . $this->valor[0] . $nombre . '.' . $fileParts2['extension'];
			}
		}

		if ($entra["tipo"] == 0) {

			for ($i = 1; $i < 11; $i++) {
				$fileDataarchivo = $_FILES['archivo' . $i];
				$tempFile2 = $fileDataarchivo['tmp_name'];
				$nombre = $fileDataarchivo['name'] . $i;
				$fileTypes2 = array('pdf', 'doc', 'docx', 'xls', 'xlsx');
				$fileParts2 = pathinfo($fileDataarchivo['name']);
				if (in_array(strtolower($fileParts2['extension']), $fileTypes2) && filesize($tempFile2) > 0) {
					move_uploaded_file($tempFile2, '../img/formatosFiles/' .  $nombre . '.' . $fileParts2['extension']);
					$entra['archivo' . $i] = PATU . 'img/formatosFiles/' . $nombre . '.' . $fileParts2['extension'];
				}
			}
		}

		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se actualizo la informacion") : ierror() . __("Problema al editar");
		header("Location: " . PATO . "formatos/");
		exit;
	}

	public function eliminar()
	{
		$ret = $this->obj->eliminar($this->valor[0]);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se elimino correctamente") : ierror() . __("Problema al eliminar");
		header("Location: " . PATO . "formatos/");
		exit;
	}

	public function activar()
	{
		$entra["editado"] = date("Y-m-d H:i:s");
		$entra["estado"] = 1;
		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se Activo correctamente") : ierror() . __("Problema al Activar");
		header("Location: " . PATO . "formatos/");
		exit;
	}

	public function desactivar()
	{
		$entra["editado"] = date("Y-m-d H:i:s");
		$entra["estado"] = 0;
		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se Desactivo correctamente") : ierror() . __("Problema al Desactivar");
		header("Location: " . PATO . "formatos/");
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

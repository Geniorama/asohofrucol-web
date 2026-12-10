<?php
class perfilesController extends baseControl
{

	public $valor;
	public $obj;

	public function __construct()
	{
		veraut();
		include_once("model/perfilesModel.php");
		$this->obj = new perfilesModel();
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
		include("view/perfiles_index.php");
		include("view/_footer.php");
	}

	public function ver()
	{
		$sale = $this->obj->ver($this->valor[0]);
		include("view/_header.php");
		include("view/perfiles_ver.php");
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
		include("view/perfiles_index.php");
		include("view/_footer.php");
	}

	public function agregar()
	{
		include("view/_header.php");
		include("view/perfiles_agregar.php");
		include("view/_footer.php");
	}

	public function agregando()
	{

		$entra = $_POST;

		foreach ($entra["privilegios"] as $key => $val) {
			$entra[$val] = 1;
		}

		$ret = $this->obj->agregando($entra);
		$ret = 1;
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se agrego la informacion") : ierror() . __("Problema al agregar");
		header("Location: " . PATO . "perfiles/");
		exit;
	}

	public function editar()
	{
		$sale = $this->obj->editar($this->valor[0]);
		include("view/_header.php");
		include("view/perfiles_editar.php");
		include("view/_footer.php");
	}

	public function editando()
	{

		$entra = limpia2($_POST);


		$entra1["leytrasparencia"] = 0;
		$entra1["contactenos"] = 0;
		$entra1["trabaje"] = 0;
		$entra1["fnfh"] = 0;
		$entra1["recaudo"] = 0;
		$entra1["quienes"] = 0;
		$entra1["noticias"] = 0;
		$entra1["eventos"] = 0;
		$entra1["pqrs"] = 0;
		$entra1["biblioteca"] = 0;
		$entra1["comasano"] = 0;
		$entra1["amigos"] = 0;
		$entra1["proyectos"] = 0;
		$entra1["contenidos"] = 0;
		$entra1["home"] = 0;
		$entra1["pnfh"] = 0;
		$entra1["certificados"] = 0;
		$entra1["contabilidad"] = 0;
		$entra1["generales"] = 0;

		$ret = $this->obj->editando($this->valor[0], $entra1);
		$entra = $_POST;


		foreach ($entra["privilegios"] as $key => $val) {
			$entra[$val] = 1;
		}

		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se actualizo la informacion") : ierror() . __("Problema al editar");
		header("Location: " . PATO . "perfiles/");
		exit;
	}

	public function eliminar()
	{
		$ret = $this->obj->eliminar($this->valor[0]);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se elimino correctamente") : ierror() . __("Problema al eliminar");
		header("Location: " . PATO . "perfiles/");
		exit;
	}

	public function activar()
	{

		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se Activo correctamente") : ierror() . __("Problema al Activar");
		header("Location: " . PATO . "perfiles/");
		exit;
	}

	public function desactivar()
	{

		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"] = ($ret) ? iok() . __("Se Desactivo correctamente") : ierror() . __("Problema al Desactivar");
		header("Location: " . PATO . "perfiles/");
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

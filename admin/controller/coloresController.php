<?php
// G08: colores editables desde el CMS. Solo se editan colores existentes
// (se crean con sql/2026-12-colores-cms.sql), no se agregan ni se borran desde aquí.
class coloresController extends baseControl {

	public $valor;
	public $obj;

	public function __construct(){
		veraut();
		include_once("model/coloresModel.php");$this->obj = new coloresModel();
	}

	public function index(){
		$sale = $this->obj->listar();
		if(!$sale){$sale = new nada();}
		$msg = 1;
		include("view/_header.php");
		include("view/colores_index.php");
		include("view/_footer.php");
	}

	public function editar(){
		$sale = $this->obj->editar($this->valor[0]);
		include("view/_header.php");
		include("view/colores_editar.php");
		include("view/_footer.php");
	}

	public function editando(){
		$valor = isset($_POST["valor"]) ? trim($_POST["valor"]) : '';
		if(!preg_match('/^#[0-9a-fA-F]{6}$/', $valor)){
			$_SESSION["alertas"] = ierror().__("El color debe tener el formato #RRGGBB");
			header("Location: ".PATO."colores/editar/".(int)$this->valor[0]."/");exit;
		}
		$entra = array("valor" => strtoupper($valor), "editado" => date("Y-m-d H:i:s"));
		$ret = $this->obj->editando($this->valor[0], $entra);
		$_SESSION["alertas"]=($ret)?iok().__("Se actualizo la informacion"):ierror().__("Problema al editar");
		header("Location: ".PATO."colores/");exit;
	}
}

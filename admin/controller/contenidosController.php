<?php
class contenidosController extends baseControl {

	public $valor;
	public $obj;

	public function __construct(){
		veraut();
		include_once("model/contenidosModel.php");$this->obj = new contenidosModel();
	}

	public function index(){
		if($this->obj->cantidad()<10001){$sale = $this->obj->listar();$msg=1;}else{$sale=new nada();$msg=2;}
		include("view/_header.php");
		include("view/contenidos_index.php");
		include("view/_footer.php");
	}

	public function ver(){
		$sale = $this->obj->ver($this->valor[0]);
		include("view/_header.php");
		include("view/contenidos_ver.php");
		include("view/_footer.php");
	}

	public function filtrar(){
		if(count($_POST)>0){
			$llega = limpia2($_POST);
			$sale = $this->obj->filtrar($llega);$msg=0;
		}else{
			if($this->obj->cantidad()<10001){$sale = $this->obj->listar();$msg=1;}else{$sale=new nada();$msg=2;}
		}
		include("view/_header.php");
		include("view/contenidos_index.php");
		include("view/_footer.php");
	}

	public function agregar(){
		include("view/_header.php");
		include("view/contenidos_agregar.php");
		include("view/_footer.php");
	}

	public function agregando(){

		$entra = limpia2($_POST);
		$entra["creado"]=date("Y-m-d H:i:s");
		$ret = $this->obj->agregando($entra);

		$entra2 = array();
		$asImg = $ret ? $this->guardarImg($ret->fields["id"]) : false;
		if ($asImg) $entra2['img'] = $asImg;

		if ($entra2) $reted = $this->obj->editando($ret->fields["id"],$entra2);

		$_SESSION["alertas"]=($ret)?iok().__("Se agrego la informacion"):ierror().__("Problema al agregar");
		if ($this->msgImg !== '') $_SESSION["alertas"] .= ierror() . $this->msgImg;
		header("Location: ".PATO."contenidos/");exit;
	}

	public function editar(){
		$sale = $this->obj->editar($this->valor[0]);
		include("view/_header.php");
		include("view/contenidos_editar.php");
		include("view/_footer.php");
	}

	public function editando(){
		$entra = limpia2($_POST);
		$entra["editado"]=date("Y-m-d H:i:s");
		$asImg = $this->guardarImg($this->valor[0]);
		if ($asImg) $entra['img'] = $asImg;

		$ret = $this->obj->editando($this->valor[0],$entra);
		$_SESSION["alertas"]=($ret)?iok().__("Se actualizo la informacion"):ierror().__("Problema al editar");
		if ($this->msgImg !== '') $_SESSION["alertas"] .= ierror() . $this->msgImg;
		header("Location: ".PATO."contenidos/");exit;
	}

	// R13 (16 dic): la imagen subida no se guardaba y no se avisaba. La ruta relativa ../img/contenido
	// depende del directorio actual de PHP (en el demo IIS no es admin/) y el error quedaba oculto.
	// Ahora: ruta absoluta y mensaje si falla (en IIS el usuario del sitio necesita permiso M en img\contenido).
	private $msgImg = '';
	private function guardarImg($id){
		$this->msgImg = '';
		if (empty($_FILES['img']) || $_FILES['img']['error'] === UPLOAD_ERR_NO_FILE) return false;
		$f = $_FILES['img'];
		if ($f['error'] !== UPLOAD_ERR_OK || empty($f['tmp_name'])) { $this->msgImg = ' ' . __("(la imagen no se guardó: el servidor rechazó la subida, código") . ' ' . (int)$f['error'] . ')'; return false; }
		$ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
		if (!in_array($ext, array('jpg', 'jpeg', 'gif', 'png', 'svg')) || filesize($f['tmp_name']) <= 0) { $this->msgImg = ' ' . __("(la imagen no se guardó: use JPG, PNG, GIF o SVG)"); return false; }
		$id = preg_replace('/[^0-9]/', '', (string)$id);
		if ($id === '') return false;
		$dir = dirname(__DIR__, 2) . '/img/contenido/';
		if (!is_dir($dir)) { $this->msgImg = ' ' . __("(la imagen no se guardó: PHP no encuentra la carpeta img/contenido)"); return false; }
		// Si cambia la extensión, borrar la anterior para no dejar dos versiones del mismo contenido
		foreach (array('jpg', 'jpeg', 'gif', 'png', 'svg') as $x) { if ($x !== $ext && is_file($dir . $id . '.' . $x)) @unlink($dir . $id . '.' . $x); }
		if (!@move_uploaded_file($f['tmp_name'], $dir . $id . '.' . $ext)) {
			$e = error_get_last();
			$det = $e ? preg_replace('/^.*\):\s*/', '', strip_tags($e['message'])) : '';
			$this->msgImg = ' ' . __("(la imagen no se guardó: no se pudo escribir en img/contenido") . ($det !== '' ? ': ' . htmlspecialchars(substr(trim($det), 0, 160), ENT_QUOTES, 'UTF-8') : '') . ')';
			return false;
		}
		return PATU . 'img/contenido/' . $id . '.' . $ext;
	}

	public function eliminar(){
		$ret = $this->obj->eliminar($this->valor[0]);
		$_SESSION["alertas"]=($ret)?iok().__("Se elimino correctamente"):ierror().__("Problema al eliminar");
		header("Location: ".PATO."contenidos/");exit;
	}

	public function activar(){
		$entra["editado"]=date("Y-m-d H:i:s");
		$entra["estado"]=1;
		$ret = $this->obj->editando($this->valor[0],$entra);
		$_SESSION["alertas"]=($ret)?iok().__("Se Activo correctamente"):ierror().__("Problema al Activar");
		header("Location: ".PATO."contenidos/");exit;
	}

	public function desactivar(){
		$entra["editado"]=date("Y-m-d H:i:s");
		$entra["estado"]=0;
		$ret = $this->obj->editando($this->valor[0],$entra);
		$_SESSION["alertas"]=($ret)?iok().__("Se Desactivo correctamente"):ierror().__("Problema al Desactivar");
		header("Location: ".PATO."contenidos/");exit;
	}

	public function descargar(){
		$rs = $this->obj->ver($this->valor[0]);
		header("Content-length: ".$rs->fields[$this->valor[1]."_size"]);
		header("Content-type: ".$rs->fields[$this->valor[1]."_type"]);
		header("Content-Disposition: attachment; filename=".$rs->fields[$this->valor[1]."_name"]);//inline
		echo $rs->fields[$this->valor[1]];exit;
	}


}


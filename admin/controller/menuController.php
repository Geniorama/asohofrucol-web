<?php
// ============================================================================
// A·AS-6 · Menú del sitio (megamenú ASOHOFRUCOL / FNFH)
// - Opciones de primer nivel: categoría desplegable (con opciones de 2.º nivel)
//   o acceso directo a una página / ancla (campo URL).
// - Máximo dos niveles. GIF de lengua de señas opcional por categoría y por opción (G12).
// - Logos del encabezado por entidad.
// Tablas: sql/2026-12-megamenu.sql
// ============================================================================
class menuController extends baseControl {

	public $valor;
	public $obj;
	private $entidades = array('fnfh' => 'FNFH', 'asohofrucol' => 'ASOHOFRUCOL');

	public function __construct(){
		veraut();
		include_once("model/menuModel.php");$this->obj = new menuModel();
	}

	// Texto del CMS: sin etiquetas y con tildes como entidades HTML (igual que el resto del CMS)
	private function txt($v, $max = 200){
		$v = trim(strip_tags((string)$v));
		$v = function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
		return htmlentities($v, ENT_QUOTES, 'UTF-8');
	}

	// URL: página (recaudo), ancla (leyes#manual), ruta (/fnfh/recaudo) o URL completa (https://...)
	private function url($v){
		$v = trim(strip_tags((string)$v));
		$v = preg_replace('/\s+/', '', $v);
		if(preg_match('#^\s*(javascript|data|vbscript):#i', $v)) return '';
		$v = str_replace(array('"', "'", '<', '>'), '', $v);
		return substr($v, 0, 500);
	}

	private function entidadValida($e){
		$e = strtolower(trim((string)$e));
		return isset($this->entidades[$e]) ? $e : 'asohofrucol';
	}

	// Guarda una imagen subida en img/menu/ y devuelve su ruta pública, '' si no hay archivo o false si no es válida
	private $msgImg = '';
	private function subir($campo, $prefijo, $tipos){
		if(!isset($_FILES[$campo]) || (isset($_FILES[$campo]['error']) && $_FILES[$campo]['error'] === UPLOAD_ERR_NO_FILE)) return '';
		$f = $_FILES[$campo];
		if($f['error'] !== UPLOAD_ERR_OK || empty($f['tmp_name'])){ $this->msgImg = ' ' . __("(un logo no se guardó: el servidor rechazó la subida, código") . ' ' . (int)$f['error'] . ')'; return false; }
		$ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
		if(!in_array($ext, $tipos) || $f['size'] <= 0 || $f['size'] > 8 * 1024 * 1024){ $this->msgImg = ' ' . __("(un logo no se guardó: use PNG, SVG, JPG o WEBP de máximo 8 MB)"); return false; }
		if($ext === 'svg'){
			$svg = (string)@file_get_contents($f['tmp_name']);
			if(preg_match('#<script|on[a-z]+\s*=|javascript:|<foreignObject#i', $svg)){ $this->msgImg = ' ' . __("(un logo no se guardó: el SVG tiene código no permitido)"); return false; }
		}elseif(@getimagesize($f['tmp_name']) === false){ $this->msgImg = ' ' . __("(un logo no se guardó: el archivo no es una imagen válida)"); return false; }
		// Ruta absoluta: la relativa dependía del directorio de trabajo de PHP en IIS
		$dir = dirname(__DIR__, 2) . '/img/menu/';
		if(!is_dir($dir)) @mkdir($dir, 0775, true);
		if(!is_dir($dir)){ $this->msgImg = ' ' . __("(un logo no se guardó: PHP no encuentra la carpeta img/menu)"); return false; }
		$nombre = preg_replace('/[^a-z0-9\-]/', '', strtolower($prefijo)) . '-' . date('YmdHis') . '-' . substr(md5(uniqid('', true)), 0, 4) . '.' . $ext;
		if(!@move_uploaded_file($f['tmp_name'], $dir . $nombre)){
			$e = error_get_last();
			$det = $e ? preg_replace('/^.*\):\s*/', '', strip_tags($e['message'])) : '';
			$this->msgImg = ' ' . __("(un logo no se guardó: no se pudo escribir en img/menu") . ($det !== '' ? ': ' . htmlspecialchars(substr(trim($det), 0, 160), ENT_QUOTES, 'UTF-8') : '') . ')';
			return false;
		}
		return PATU . 'img/menu/' . $nombre;
	}

	public function index(){
		$arbol = $this->obj->arbol();
		$entidadesDatos = ($arbol === false) ? array() : $this->obj->entidades();
		$tab = isset($_GET['entidad']) ? $this->entidadValida($_GET['entidad']) : 'fnfh';
		$entidades = $this->entidades;
		include("view/_header.php");
		include("view/menu_index.php");
		include("view/_footer.php");
	}

	public function agregar(){
		$entidad = $this->entidadValida(isset($this->valor[0]) ? $this->valor[0] : 'fnfh');
		$padreSel = isset($this->valor[1]) ? (int)$this->valor[1] : 0;
		$sale = array('id' => 0, 'entidad' => $entidad, 'padre_id' => $padreSel, 'titulo' => '', 'url' => '', 'gif' => '', 'gif_alt' => '', 'icono' => '', 'nueva_ventana' => 0, 'estado' => 1);
		$padres = $this->obj->padres($entidad);
		$tieneHijos = false;
		$entidades = $this->entidades;
		$accion = 'agregando';
		include("view/_header.php");
		include("view/menu_form.php");
		include("view/_footer.php");
	}

	public function editar(){
		$sale = $this->obj->uno($this->valor[0]);
		if(!$sale){ header("Location: ".PATO."menu/"); exit; }
		$entidad = $this->entidadValida($sale['entidad']);
		$padres = $this->obj->padres($entidad, (int)$sale['id']);
		$tieneHijos = $this->obj->cantidadHijos((int)$sale['id']) > 0;
		$entidades = $this->entidades;
		$accion = 'editando';
		include("view/_header.php");
		include("view/menu_form.php");
		include("view/_footer.php");
	}

	private function datosFormulario($id){
		$entidad = $this->entidadValida(isset($_POST['entidad']) ? $_POST['entidad'] : '');
		$padre = isset($_POST['padre_id']) ? (int)$_POST['padre_id'] : 0;
		// Máximo dos niveles: el padre debe ser de primer nivel y de la misma entidad; una categoría con opciones no puede volverse opción
		if($padre){
			$p = $this->obj->uno($padre);
			if(!$p || !empty($p['padre_id']) || strtolower($p['entidad']) !== $entidad || $padre === (int)$id) $padre = 0;
			if($id && $this->obj->cantidadHijos($id) > 0) $padre = 0;
		}
		$entra = array(
			'entidad' => $entidad,
			'titulo' => $this->txt(isset($_POST['titulo']) ? $_POST['titulo'] : ''),
			'url' => $this->url(isset($_POST['url']) ? $_POST['url'] : ''),
			'gif_alt' => $this->txt(isset($_POST['gif_alt']) ? $_POST['gif_alt'] : '', 300),
			'icono' => (isset($_POST['icono']) && $_POST['icono'] === 'inicio') ? 'inicio' : '',
			'nueva_ventana' => !empty($_POST['nueva_ventana']) ? 1 : 0,
			'estado' => !empty($_POST['estado']) ? 1 : 0,
		);
		return array($entra, $padre);
	}

	public function agregando(){
		list($entra, $padre) = $this->datosFormulario(0);
		if($entra['titulo'] === ''){ $_SESSION["alertas"] = ierror().__("Escriba el nombre de la opción"); header("Location: ".PATO."menu/agregar/".$entra['entidad']."/"); exit; }
		if($padre) $entra['padre_id'] = $padre;
		$entra['orden'] = $this->obj->siguienteOrden($entra['entidad'], $padre);
		$entra['creado'] = date("Y-m-d H:i:s");
		$id = $this->obj->agregando($entra);
		if($id){
			$gif = $this->subir('gif', 'gif-' . $id, array('gif', 'png', 'jpg', 'jpeg', 'webp'));
			if($gif === false) $_SESSION["alertas_gif"] = 1;
			elseif($gif !== '') $this->obj->editando($id, array('gif' => $gif));
		}
		$_SESSION["alertas"] = $id ? iok().__("Se agrego la opción al menú") : ierror().__("Problema al agregar");
		if(!empty($_SESSION["alertas_gif"])){ $_SESSION["alertas"] .= ' ' . __("(el GIF no se guardó: use GIF, PNG, JPG o WEBP de máximo 8 MB)"); unset($_SESSION["alertas_gif"]); }
		header("Location: ".PATO."menu/?entidad=".$entra['entidad']); exit;
	}

	public function editando(){
		$id = (int)$this->valor[0];
		$actual = $this->obj->uno($id);
		if(!$actual){ header("Location: ".PATO."menu/"); exit; }
		list($entra, $padre) = $this->datosFormulario($id);
		if($entra['titulo'] === ''){ $_SESSION["alertas"] = ierror().__("Escriba el nombre de la opción"); header("Location: ".PATO."menu/editar/".$id."/"); exit; }
		// Si cambia de entidad o de nivel, va al final del nuevo grupo
		$cambiaGrupo = (strtolower($actual['entidad']) !== $entra['entidad']) || ((int)$actual['padre_id'] !== $padre);
		if($cambiaGrupo) $entra['orden'] = $this->obj->siguienteOrden($entra['entidad'], $padre);
		if($padre) $entra['padre_id'] = $padre;
		$entra['editado'] = date("Y-m-d H:i:s");
		$msgGif = '';
		// G12: categorías y opciones pueden tener GIF de lengua de señas
		if(!empty($_POST['quitar_gif'])) $entra['gif'] = '';
		$gif = $this->subir('gif', 'gif-' . $id, array('gif', 'png', 'jpg', 'jpeg', 'webp'));
		if($gif === false) $msgGif = ' ' . __("(el GIF no se guardó: use GIF, PNG, JPG o WEBP de máximo 8 MB)");
		elseif($gif !== '') $entra['gif'] = $gif;
		$ret = $this->obj->editando($id, $entra);
		if($ret && !$padre && !empty($actual['padre_id'])) $this->obj->db->Execute("UPDATE menu_items SET padre_id=NULL WHERE id=" . $id);
		// Las opciones de una categoría cambian de entidad junto con ella
		if($ret && !$padre && strtolower($actual['entidad']) !== $entra['entidad']) $this->obj->db->Execute("UPDATE menu_items SET entidad=" . $this->obj->db->qstr($entra['entidad']) . " WHERE padre_id=" . $id);
		$_SESSION["alertas"] = ($ret ? iok().__("Se actualizo la informacion") : ierror().__("Problema al editar")) . $msgGif;
		header("Location: ".PATO."menu/?entidad=".$entra['entidad']); exit;
	}

	public function eliminar(){
		$it = $this->obj->uno($this->valor[0]);
		$ret = $it ? $this->obj->eliminar((int)$it['id']) : false;
		$_SESSION["alertas"] = ($ret) ? iok().__("Se elimino correctamente") : ierror().__("Problema al eliminar");
		header("Location: ".PATO."menu/?entidad=".($it ? strtolower($it['entidad']) : 'fnfh')); exit;
	}

	public function subir_orden(){ $this->mover('subir'); }
	public function bajar_orden(){ $this->mover('bajar'); }
	private function mover($dir){
		$it = $this->obj->uno($this->valor[0]);
		if($it) $this->obj->mover((int)$it['id'], $dir);
		header("Location: ".PATO."menu/?entidad=".($it ? strtolower($it['entidad']) : 'fnfh')."#item-".(int)$this->valor[0]); exit;
	}

	// ------------------------------------------------- logos del encabezado
	public function entidad(){
		$clave = $this->entidadValida(isset($this->valor[0]) ? $this->valor[0] : '');
		$todas = $this->obj->entidades();
		if(!isset($todas[$clave])){ header("Location: ".PATO."menu/"); exit; }
		$sale = $todas[$clave];
		$entidades = $this->entidades;
		include("view/_header.php");
		include("view/menu_entidad.php");
		include("view/_footer.php");
	}

	public function entidad_guardar(){
		$clave = $this->entidadValida(isset($this->valor[0]) ? $this->valor[0] : '');
		$entra = array(
			'nombre' => $this->txt(isset($_POST['nombre']) ? $_POST['nombre'] : '', 100),
			'logo1_alt' => $this->txt(isset($_POST['logo1_alt']) ? $_POST['logo1_alt'] : '', 300),
			'logo1_url' => $this->url(isset($_POST['logo1_url']) ? $_POST['logo1_url'] : ''),
			'logo2_alt' => $this->txt(isset($_POST['logo2_alt']) ? $_POST['logo2_alt'] : '', 300),
			'logo2_url' => $this->url(isset($_POST['logo2_url']) ? $_POST['logo2_url'] : ''),
			'editado' => date("Y-m-d H:i:s"),
		);
		if($entra['nombre'] === '') $entra['nombre'] = $this->entidades[$clave];
		$msg = '';
		foreach(array('logo1', 'logo2') as $campo){
			if(!empty($_POST['quitar_' . $campo])) $entra[$campo] = '';
			$img = $this->subir($campo, 'logo-' . $clave . '-' . $campo, array('png', 'svg', 'jpg', 'jpeg', 'webp', 'gif'));
			if($img === false) $msg = $this->msgImg;
			elseif($img !== '') $entra[$campo] = $img;
		}
		$ret = $this->obj->editandoEntidad($clave, $entra);
		$_SESSION["alertas"] = ($ret ? iok().__("Se actualizo la informacion") : ierror().__("Problema al editar")) . $msg;
		header("Location: ".PATO."menu/?entidad=".$clave); exit;
	}
}

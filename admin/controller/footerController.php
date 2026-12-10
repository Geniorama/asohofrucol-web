<?php
// ============================================================================
// A·AS-7 · Footer del sitio (G09, G10)
// - Secciones: Información institucional, Transparencia y atención, Redes sociales,
//   Plataformas, Logos de campañas y Franja inferior. Cada elemento puede ser
//   para ambas entidades o solo para ASOHOFRUCOL / FNFH.
// - Datos de contacto y títulos (footer_datos).
// - Los logos institucionales y el color salen de Menú del sitio y Colores.
// Tablas: sql/2026-12-footer.sql
// ============================================================================
class footerController extends baseControl {

	public $valor;
	public $obj;
	private $entidades = array('todas' => 'Ambas entidades', 'fnfh' => 'Solo FNFH', 'asohofrucol' => 'Solo ASOHOFRUCOL');
	private $secciones = array(
		'info' => 'Información institucional',
		'transparencia' => 'Transparencia y atención',
		'redes' => 'Redes sociales',
		'plataformas' => 'Plataformas',
		'logos' => 'Logos de campañas',
		'legal' => 'Franja inferior',
	);
	private $redes = array('facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'x' => 'X (Twitter)', 'tiktok' => 'TikTok', 'whatsapp' => 'WhatsApp', 'enlace' => 'Otra (ícono de enlace o imagen propia)');
	private $datosCampos = array(
		'titulo_info' => array('Título: Información institucional', 100),
		'titulo_transparencia' => array('Título: Transparencia y atención', 100),
		'titulo_contacto' => array('Título: Contacto', 100),
		'titulo_redes' => array('Título: Redes sociales', 100),
		'titulo_plataformas' => array('Título: Plataformas', 100),
		'correo' => array('Correo de contacto', 150),
		'telefono' => array('Teléfono', 150),
		'horario_titulo' => array('Título del horario', 100),
		'horario' => array('Horario de atención (una línea por renglón)', 400),
		'direccion' => array('Dirección', 300),
		'notificaciones_titulo' => array('Título de notificaciones judiciales', 100),
		'notificaciones_correo' => array('Correo de notificaciones judiciales', 150),
		'copyright' => array('Derechos reservados', 200),
		'creditos_texto' => array('Créditos de diseño y programación', 200),
		'creditos_url' => array('Enlace de los créditos', 300),
	);

	public function __construct(){
		veraut();
		include_once("model/footerModel.php");$this->obj = new footerModel();
	}

	private function txt($v, $max = 200, $multilinea = false){
		$v = trim(strip_tags((string)$v));
		if($multilinea) $v = preg_replace("/\r\n?/", "\n", $v); else $v = preg_replace('/\s+/', ' ', $v);
		$v = function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
		return htmlentities($v, ENT_QUOTES, 'UTF-8');
	}

	private function url($v){
		$v = trim(strip_tags((string)$v));
		if(preg_match('#^\s*(javascript|data|vbscript):#i', $v)) return '';
		$v = str_replace(array('"', "'", '<', '>'), '', $v);
		$v = function_exists('mb_substr') ? mb_substr($v, 0, 500, 'UTF-8') : substr($v, 0, 500);
		return htmlentities($v, ENT_QUOTES, 'UTF-8');
	}

	private function seccionValida($s){
		$s = strtolower(trim((string)$s));
		return isset($this->secciones[$s]) ? $s : 'info';
	}

	private function subir($campo, $prefijo){
		if(!isset($_FILES[$campo]) || empty($_FILES[$campo]['tmp_name']) || $_FILES[$campo]['error'] !== UPLOAD_ERR_OK) return '';
		$f = $_FILES[$campo];
		$ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
		if(!in_array($ext, array('png', 'svg', 'jpg', 'jpeg', 'webp', 'gif')) || $f['size'] <= 0 || $f['size'] > 8 * 1024 * 1024) return false;
		if($ext !== 'svg' && @getimagesize($f['tmp_name']) === false) return false;
		$dir = '../img/footer/';
		if(!is_dir($dir)) @mkdir($dir, 0775, true);
		$nombre = preg_replace('/[^a-z0-9\-]/', '', strtolower($prefijo)) . '-' . date('YmdHis') . '.' . $ext;
		if(!move_uploaded_file($f['tmp_name'], $dir . $nombre)) return false;
		return PATU . 'img/footer/' . $nombre;
	}

	public function index(){
		$tab = isset($_GET['seccion']) ? $this->seccionValida($_GET['seccion']) : 'info';
		$lista = $this->obj->seccion($tab);
		$secciones = $this->secciones;
		$entidades = $this->entidades;
		$redes = $this->redes;
		include("view/_header.php");
		include("view/footer_index.php");
		include("view/_footer.php");
	}

	public function agregar(){
		$seccion = $this->seccionValida(isset($this->valor[0]) ? $this->valor[0] : 'info');
		$sale = array('id' => 0, 'entidad' => in_array($seccion, array('info', 'transparencia')) ? 'fnfh' : 'todas', 'seccion' => $seccion, 'titulo' => '', 'url' => '', 'icono' => ($seccion === 'logos' ? 'blanco' : ''), 'imagen' => '', 'nueva_ventana' => 0, 'estado' => 1);
		$this->formulario($sale, 'agregando');
	}

	public function editar(){
		$sale = $this->obj->uno($this->valor[0]);
		if(!$sale){ header("Location: ".PATO."footer/"); exit; }
		$this->formulario($sale, 'editando');
	}

	private function formulario($sale, $accion){
		$secciones = $this->secciones;
		$entidades = $this->entidades;
		$redes = $this->redes;
		$seccion = $this->seccionValida($sale['seccion']);
		include("view/_header.php");
		include("view/footer_form.php");
		include("view/_footer.php");
	}

	private function datosFormulario(){
		$seccion = $this->seccionValida(isset($_POST['seccion']) ? $_POST['seccion'] : '');
		$ent = isset($_POST['entidad']) ? strtolower($_POST['entidad']) : 'todas';
		if(!isset($this->entidades[$ent])) $ent = 'todas';
		$icono = '';
		if($seccion === 'redes'){ $icono = isset($_POST['icono']) ? strtolower($_POST['icono']) : 'enlace'; if(!isset($this->redes[$icono])) $icono = 'enlace'; }
		if($seccion === 'logos') $icono = !empty($_POST['blanco']) ? 'blanco' : '';
		return array(
			'entidad' => $ent,
			'seccion' => $seccion,
			'titulo' => $this->txt(isset($_POST['titulo']) ? $_POST['titulo'] : ''),
			'url' => $this->url(isset($_POST['url']) ? $_POST['url'] : ''),
			'icono' => $icono,
			'nueva_ventana' => !empty($_POST['nueva_ventana']) ? 1 : 0,
			'estado' => !empty($_POST['estado']) ? 1 : 0,
		);
	}

	public function agregando(){
		$entra = $this->datosFormulario();
		if($entra['titulo'] === ''){ $_SESSION["alertas"] = ierror().__("Escriba el nombre o texto"); header("Location: ".PATO."footer/agregar/".$entra['seccion']."/"); exit; }
		$entra['orden'] = $this->obj->siguienteOrden($entra['seccion']);
		$entra['creado'] = date("Y-m-d H:i:s");
		$id = $this->obj->agregando($entra);
		$msg = '';
		if($id){
			$img = $this->subir('imagen', 'footer-' . $entra['seccion'] . '-' . $id);
			if($img === false) $msg = ' ' . __("(la imagen no se guardó: use PNG, SVG, JPG, WEBP o GIF de máximo 8 MB)");
			elseif($img !== '') $this->obj->editando($id, array('imagen' => $img));
		}
		$_SESSION["alertas"] = ($id ? iok().__("Se agrego al footer") : ierror().__("Problema al agregar")) . $msg;
		header("Location: ".PATO."footer/?seccion=".$entra['seccion']); exit;
	}

	public function editando(){
		$id = (int)$this->valor[0];
		$actual = $this->obj->uno($id);
		if(!$actual){ header("Location: ".PATO."footer/"); exit; }
		$entra = $this->datosFormulario();
		if($entra['titulo'] === ''){ $_SESSION["alertas"] = ierror().__("Escriba el nombre o texto"); header("Location: ".PATO."footer/editar/".$id."/"); exit; }
		if($entra['seccion'] !== $actual['seccion']) $entra['orden'] = $this->obj->siguienteOrden($entra['seccion']);
		$entra['editado'] = date("Y-m-d H:i:s");
		$msg = '';
		if(!empty($_POST['quitar_imagen'])) $entra['imagen'] = '';
		$img = $this->subir('imagen', 'footer-' . $entra['seccion'] . '-' . $id);
		if($img === false) $msg = ' ' . __("(la imagen no se guardó: use PNG, SVG, JPG, WEBP o GIF de máximo 8 MB)");
		elseif($img !== '') $entra['imagen'] = $img;
		$ret = $this->obj->editando($id, $entra);
		$_SESSION["alertas"] = ($ret ? iok().__("Se actualizo la informacion") : ierror().__("Problema al editar")) . $msg;
		header("Location: ".PATO."footer/?seccion=".$entra['seccion']); exit;
	}

	public function eliminar(){
		$it = $this->obj->uno($this->valor[0]);
		$ret = $it ? $this->obj->eliminar((int)$it['id']) : false;
		$_SESSION["alertas"] = ($ret) ? iok().__("Se elimino correctamente") : ierror().__("Problema al eliminar");
		header("Location: ".PATO."footer/?seccion=".($it ? $it['seccion'] : 'info')); exit;
	}

	public function subir_orden(){ $this->mover('subir'); }
	public function bajar_orden(){ $this->mover('bajar'); }
	private function mover($dir){
		$it = $this->obj->uno($this->valor[0]);
		if($it) $this->obj->mover((int)$it['id'], $dir);
		header("Location: ".PATO."footer/?seccion=".($it ? $it['seccion'] : 'info')."#item-".(int)$this->valor[0]); exit;
	}

	// ------------------------------------------- datos de contacto y textos
	public function datos(){
		$datos = $this->obj->datos();
		$campos = $this->datosCampos;
		include("view/_header.php");
		include("view/footer_datos.php");
		include("view/_footer.php");
	}

	public function datos_guardar(){
		$ok = true;
		foreach($this->datosCampos as $k => $c){
			if(!isset($_POST[$k])) continue;
			$v = ($k === 'creditos_url') ? $this->url($_POST[$k]) : $this->txt($_POST[$k], $c[1], $k === 'horario' || $k === 'direccion');
			if(!$this->obj->guardarDato($k, $v)) $ok = false;
		}
		$_SESSION["alertas"] = $ok ? iok().__("Se actualizo la informacion") : ierror().__("Problema al guardar");
		header("Location: ".PATO."footer/datos/"); exit;
	}
}

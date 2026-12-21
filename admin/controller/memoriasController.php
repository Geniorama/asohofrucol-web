<?php
// ============================================================================
// A·AS-13 · AD01 · Memorias de eventos (final de la página Biblioteca)
// Cada evento: año, título, PDF y/o enlace de memorias, y uno o varios días con sus
// conferencias, conferencistas y videos de YouTube. Se crean, editan, ordenan y ocultan.
// Tabla: sql/2026-12-memorias-eventos.sql
// ============================================================================
include_once(__DIR__ . '/../../inc/as-memorias.php');

class memoriasController extends baseControl {

	public $valor;
	public $obj;

	public function __construct(){
		veraut();
		include_once("model/memoriasModel.php");$this->obj = new memoriasModel();
	}

	// ------------------------------------------------------------ utilidades
	private function corta($v, $max){
		return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
	}

	// Texto plano sin etiquetas; $multilinea conserva los saltos de línea
	private function plano($v, $max = 300, $multilinea = false){
		$v = html_entity_decode(strip_tags((string)$v), ENT_QUOTES, 'UTF-8');
		$v = str_replace("\xC2\xA0", ' ', $v);
		if($multilinea){
			$v = preg_replace("/\r\n?/", "\n", $v);
			$lineas = array();
			foreach(explode("\n", $v) as $l){ $l = trim(preg_replace('/[ \t]+/', ' ', $l)); if($l !== '') $lineas[] = $l; }
			$v = implode("\n", $lineas);
		}else $v = trim(preg_replace('/\s+/', ' ', $v));
		return $this->corta($v, $max);
	}

	private function url($v){
		$v = trim(strip_tags((string)$v));
		if(preg_match('#^\s*(javascript|data|vbscript):#i', $v)) return '';
		$v = str_replace(array('"', "'", '<', '>', ' '), array('', '', '', '', '%20'), $v);
		return $this->corta($v, 500);
	}

	// Uno o varios enlaces de video, uno por línea
	private function videos($v){
		$l = array();
		foreach(preg_split('/[\r\n]+/', (string)$v) as $u){ $u = $this->url($u); if($u !== '') $l[] = $u; }
		return implode("\n", array_slice($l, 0, 30));
	}

	private function subirPdf($campo, $prefijo){
		if(!isset($_FILES[$campo]) || empty($_FILES[$campo]['tmp_name'])) return '';
		$f = $_FILES[$campo];
		if($f['error'] !== UPLOAD_ERR_OK) return false;
		$ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
		if($ext !== 'pdf' || $f['size'] <= 0 || $f['size'] > 30 * 1024 * 1024) return false;
		$fh = @fopen($f['tmp_name'], 'rb'); $cab = $fh ? fread($fh, 5) : ''; if($fh) fclose($fh);
		if($cab !== '%PDF-') return false;
		$dir = dirname(__DIR__, 2) . '/img/memorias/';
		if(!is_dir($dir)) @mkdir($dir, 0775, true);
		$nombre = preg_replace('/[^a-z0-9\-]/', '', strtolower($prefijo)) . '-' . date('YmdHis') . '.pdf';
		if(!@move_uploaded_file($f['tmp_name'], $dir . $nombre)) return false;
		return PATU . 'img/memorias/' . $nombre;
	}

	private function ir($ruta){ header("Location: ".PATO."memorias/".$ruta); exit; }

	// ------------------------------------------------------------ listado
	public function index(){
		$lista = $this->obj->todos();
		include("view/_header.php");
		include("view/memorias_index.php");
		include("view/_footer.php");
	}

	public function agregar(){
		$sale = array('id' => 0, 'anio' => date('Y'), 'titulo' => '', 'pdf_url' => '', 'conferencias' => '', 'video_url' => '', 'estado' => 1);
		$this->formulario($sale, 'agregando');
	}

	public function editar(){
		$sale = $this->obj->uno(isset($this->valor[0]) ? $this->valor[0] : 0);
		if(!$sale) $this->ir('');
		$this->formulario($sale, 'editando');
	}

	private function formulario($sale, $accion){
		include("view/_header.php");
		include("view/memorias_form.php");
		include("view/_footer.php");
	}

	// Días del formulario: dia[i][nombre], dia[i][videos], dia[i][conf][j][titulo|personas]
	private function dias(){
		$dias = array();
		foreach(isset($_POST['dia']) && is_array($_POST['dia']) ? $_POST['dia'] : array() as $d){
			if(!is_array($d)) continue;
			$conf = array();
			foreach(isset($d['conf']) && is_array($d['conf']) ? $d['conf'] : array() as $c){
				$t = $this->plano(isset($c['titulo']) ? $c['titulo'] : '', 400);
				$p = as_mem_html(isset($c['personas']) ? $c['personas'] : '');
				if($t !== '' || $p !== '') $conf[] = array('titulo' => $t, 'conferencistas' => $p);
			}
			$videos = $this->videos(isset($d['videos']) ? $d['videos'] : '');
			if($conf || $videos !== '') $dias[] = array('nombre' => $this->plano(isset($d['nombre']) ? $d['nombre'] : '', 150), 'conferencias' => $conf, 'videos' => $videos);
		}
		// Con varios días, todos llevan nombre: es el título de su acordeón
		if(count($dias) > 1) foreach($dias as $i => $d){ if($d['nombre'] === '') $dias[$i]['nombre'] = 'Día ' . ($i + 1); }
		return $dias;
	}

	private function datosFormulario(){
		$dias = $this->dias();
		$enlace = $this->url(isset($_POST['enlace']) ? $_POST['enlace'] : '');
		if(preg_match('#^[a-z0-9\-]+(\.[a-z0-9\-]+)+(/|$)#i', $enlace)) $enlace = 'https://' . $enlace; // dominio sin https://
		$enlace = as_mem_url($enlace);
		$anio = isset($_POST['anio']) ? (int)$_POST['anio'] : 0;
		return array(
			'anio' => ($anio >= 1900 && $anio <= 2100) ? $anio : null,
			'titulo' => htmlentities($this->plano(isset($_POST['titulo']) ? $_POST['titulo'] : '', 300), ENT_QUOTES, 'UTF-8'),
			'pdf_url' => $this->url(isset($_POST['pdf_url']) ? $_POST['pdf_url'] : ''),
			// Solo ASCII y sin < > & ': no lo alteran ni ODBC ni la decodificación de entidades
			'conferencias' => ($dias || $enlace !== '') ? json_encode(array('v' => 2, 'enlace' => $enlace, 'dias' => $dias), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) : '',
			'video_url' => '', // desde la versión 2 los videos van dentro de cada día
			'estado' => !empty($_POST['estado']) ? 1 : 0,
		);
	}

	// Sube el PDF si viene; devuelve mensaje de error o ''
	private function pdf($id, &$entra){
		$pdf = $this->subirPdf('pdf_archivo', 'memorias-' . $id);
		if($pdf === false) return ' ' . __("(el PDF no se guardó: use un PDF de máximo 30 MB; si persiste, revise los permisos de la carpeta img/memorias)");
		if($pdf !== '') $entra['pdf_url'] = $pdf;
		return '';
	}

	private function avisoVideo($entra){
		foreach(as_mem_contenido($entra)['dias'] as $d){
			$n = $d['videos'] === '' ? 0 : count(array_unique(explode("\n", $d['videos'])));
			if($n > count(as_mem_videos($d['videos']))) return ' ' . __("(Ojo: algún enlace de video no es de YouTube; no se mostrará)");
		}
		return '';
	}

	public function agregando(){
		$entra = $this->datosFormulario();
		if($entra['titulo'] === ''){ $_SESSION["alertas"] = ierror().__("Escriba el título del evento"); $this->ir('agregar/'); }
		$entra['orden'] = $this->obj->ordenInicial();
		$entra['creado'] = date("Y-m-d H:i:s");
		$id = $this->obj->agregar($entra);
		$msg = '';
		if($id){
			$extra = array();
			$msg = $this->pdf($id, $extra);
			if($extra) $this->obj->editar($id, $extra);
		}
		$_SESSION["alertas"] = ($id ? iok().__("Se agrego el evento") : ierror().__("Problema al agregar")) . $msg . $this->avisoVideo($entra);
		$this->ir('');
	}

	public function editando(){
		$id = isset($this->valor[0]) ? (int)$this->valor[0] : 0;
		if(!$this->obj->uno($id)) $this->ir('');
		$entra = $this->datosFormulario();
		if($entra['titulo'] === ''){ $_SESSION["alertas"] = ierror().__("Escriba el título del evento"); $this->ir('editar/'.$id.'/'); }
		$entra['editado'] = date("Y-m-d H:i:s");
		$msg = $this->pdf($id, $entra);
		$ret = $this->obj->editar($id, $entra);
		$_SESSION["alertas"] = ($ret ? iok().__("Se actualizo la informacion") : ierror().__("Problema al editar")) . $msg . $this->avisoVideo($entra);
		$this->ir('');
	}

	public function eliminar(){
		$e = $this->obj->uno(isset($this->valor[0]) ? $this->valor[0] : 0);
		$ret = $e ? $this->obj->eliminar((int)$e['id']) : false;
		$_SESSION["alertas"] = $ret ? iok().__("Se elimino correctamente") : ierror().__("Problema al eliminar");
		$this->ir('');
	}

	public function visible(){
		$e = $this->obj->uno(isset($this->valor[0]) ? $this->valor[0] : 0);
		if($e) $this->obj->estado((int)$e['id'], !$e['estado']);
		$this->ir('');
	}

	public function subir(){ $this->mover('subir'); }
	public function bajar(){ $this->mover('bajar'); }
	private function mover($dir){
		$this->obj->mover(isset($this->valor[0]) ? (int)$this->valor[0] : 0, $dir);
		$this->ir('');
	}
}

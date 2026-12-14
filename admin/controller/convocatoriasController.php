<?php
// ============================================================================
// A·AS-8 · G13 · Convocatorias (repositorio compartido ASOHOFRUCOL / FNFH)
// - Convocatorias: número, título, descripción, tipo, fechas, estado, campos
//   extra, destino (detalle o PDF directo) y publicación.
// - Bloques del detalle (reordenables): texto, imagen, PDF con visor,
//   formularios externos y tabla. Un PDF puede marcarse como actualización.
// - Tipos de convocatoria y textos/banner de la página.
// Tablas: sql/2026-12-convocatorias.sql
// ============================================================================
include_once(__DIR__ . '/../../inc/as-bloques.php');

class convocatoriasController extends baseControl {

	public $valor;
	public $obj;
	private $tiposBloque = array(
		'texto' => 'Texto (con títulos, listas y enlaces)',
		'imagen' => 'Imagen',
		'pdf' => 'Documento PDF (con visor)',
		'formularios' => 'Formularios externos',
		'tabla' => 'Tabla',
	);
	private $sugerenciasCampos = array('Dirigido a', 'Fecha de apertura', 'Ubicación', 'Vacantes', 'Tipo de contrato', 'Remuneración', 'Duración', 'Requisitos', 'Correo de contacto');

	public function __construct(){
		veraut();
		include_once("model/convocatoriasModel.php");$this->obj = new convocatoriasModel();
	}

	// ------------------------------------------------------------ utilidades
	private function corta($v, $max){
		return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
	}

	// Texto plano (quita etiquetas que mete CKEditor) guardado con entidades
	private function txt($v, $max = 200, $multilinea = false){
		$v = (string)$v;
		if($multilinea) $v = preg_replace('#</p>\s*<p[^>]*>|<br\s*/?>#i', "\n", $v);
		$v = html_entity_decode(strip_tags($v), ENT_QUOTES, 'UTF-8');
		$v = trim(str_replace("\xC2\xA0", ' ', $v));
		if($multilinea) $v = preg_replace("/[ \t]+/", ' ', preg_replace("/\r\n?/", "\n", $v)); else $v = preg_replace('/\s+/', ' ', $v);
		return htmlentities($this->corta($v, $max), ENT_QUOTES, 'UTF-8');
	}

	// Texto plano sin entidades (para el JSON de campos y formularios)
	private function plano($v, $max = 300){
		$v = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string)$v), ENT_QUOTES, 'UTF-8')));
		return $this->corta($v, $max);
	}

	private function url($v){
		$v = trim(strip_tags((string)$v));
		if(preg_match('#^\s*(javascript|data|vbscript):#i', $v)) return '';
		$v = str_replace(array('"', "'", '<', '>', ' '), array('', '', '', '', '%20'), $v);
		return $this->corta($v, 500);
	}

	// HTML del editor: se limpia lo peligroso
	private function html($v){
		return trim(as_blq_html((string)$v));
	}

	// AAAA-MM-DD (+ HH:MM opcional) -> 'AAAA-MM-DD HH:MM:SS' o null
	private function fecha($d, $h = ''){
		$d = trim((string)$d);
		if(!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) return null;
		$h = trim((string)$h);
		if(!preg_match('/^\d{2}:\d{2}$/', $h)) $h = '00:00';
		$t = strtotime($d . ' ' . $h);
		return $t ? date('Y-m-d H:i:s', $t) : null;
	}

	private function subir($campo, $prefijo, $exts){
		if(!isset($_FILES[$campo]) || empty($_FILES[$campo]['tmp_name']) || $_FILES[$campo]['error'] !== UPLOAD_ERR_OK) return '';
		$f = $_FILES[$campo];
		$ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
		if(!in_array($ext, $exts) || $f['size'] <= 0 || $f['size'] > 30 * 1024 * 1024) return false;
		if($ext === 'pdf'){
			$fh = @fopen($f['tmp_name'], 'rb'); $cab = $fh ? fread($fh, 5) : ''; if($fh) fclose($fh);
			if($cab !== '%PDF-') return false;
		}elseif(@getimagesize($f['tmp_name']) === false) return false;
		$dir = dirname(__DIR__, 2) . '/img/convocatorias/';
		if(!is_dir($dir)) @mkdir($dir, 0775, true);
		$nombre = preg_replace('/[^a-z0-9\-]/', '', strtolower($prefijo)) . '-' . date('YmdHis') . '.' . $ext;
		if(!move_uploaded_file($f['tmp_name'], $dir . $nombre)) return false;
		return PATU . 'img/convocatorias/' . $nombre;
	}

	private function ir($ruta){ header("Location: ".PATO."convocatorias/".$ruta); exit; }

	// ------------------------------------------------------------ listado
	public function index(){
		$lista = $this->obj->todas();
		$tipos = $this->obj->tipos(false);
		$historicas = $this->obj->historicas();
		include("view/_header.php");
		include("view/convocatorias_index.php");
		include("view/_footer.php");
	}

	public function agregar(){
		$sale = array('id' => 0, 'numero' => '', 'titulo' => '', 'descripcion' => '', 'tipo_id' => 0, 'fecha' => date('Y-m-d'), 'fecha_cierre' => '', 'prorroga' => '', 'estado_manual' => 'auto', 'campos' => '', 'destino' => 'detalle', 'pdf_url' => '', 'publicado' => 0);
		$this->formulario($sale, 'agregando');
	}

	public function editar(){
		$sale = $this->obj->una(isset($this->valor[0]) ? $this->valor[0] : 0);
		if(!$sale) $this->ir('');
		$this->formulario($sale, 'editando');
	}

	private function formulario($sale, $accion){
		$tipos = $this->obj->tipos(false);
		$sugerencias = $this->sugerenciasCampos;
		include("view/_header.php");
		include("view/convocatorias_form.php");
		include("view/_footer.php");
	}

	private function datosFormulario(){
		$campos = array();
		if(isset($_POST['campo_etiqueta']) && is_array($_POST['campo_etiqueta'])){
			foreach($_POST['campo_etiqueta'] as $i => $et){
				$et = $this->plano($et, 80);
				$va = $this->plano(isset($_POST['campo_valor'][$i]) ? $_POST['campo_valor'][$i] : '', 300);
				if($et !== '' && $va !== '') $campos[] = array('etiqueta' => $et, 'valor' => $va);
			}
		}
		$est = isset($_POST['estado_manual']) ? $_POST['estado_manual'] : 'auto';
		if(!in_array($est, array('auto', 'vigente', 'cerrada'), true)) $est = 'auto';
		$fecha = $this->fecha(isset($_POST['fecha']) ? $_POST['fecha'] : '');
		return array(
			'numero' => $this->txt(isset($_POST['numero']) ? $_POST['numero'] : '', 40),
			'titulo' => $this->txt(isset($_POST['titulo']) ? $_POST['titulo'] : '', 400),
			'descripcion' => $this->txt(isset($_POST['descripcion']) ? $_POST['descripcion'] : '', 1500, true),
			'tipo_id' => isset($_POST['tipo_id']) ? (int)$_POST['tipo_id'] : 0,
			'fecha' => $fecha ? substr($fecha, 0, 10) : date('Y-m-d'),
			'fecha_cierre' => $this->fecha(isset($_POST['cierre_fecha']) ? $_POST['cierre_fecha'] : '', isset($_POST['cierre_hora']) ? $_POST['cierre_hora'] : ''),
			'prorroga' => $this->fecha(isset($_POST['prorroga_fecha']) ? $_POST['prorroga_fecha'] : '', isset($_POST['prorroga_hora']) ? $_POST['prorroga_hora'] : ''),
			'estado_manual' => $est,
			'campos' => $campos ? json_encode($campos, JSON_UNESCAPED_UNICODE) : '',
			'destino' => (isset($_POST['destino']) && $_POST['destino'] === 'pdf') ? 'pdf' : 'detalle',
			'pdf_url' => $this->url(isset($_POST['pdf_url']) ? $_POST['pdf_url'] : ''),
			'publicado' => !empty($_POST['publicado']) ? 1 : 0,
		);
	}

	// Sube el PDF principal si viene; devuelve mensaje de error o ''
	private function pdfPrincipal($id, &$entra){
		$pdf = $this->subir('pdf_archivo', 'convocatoria-' . $id, array('pdf'));
		if($pdf === false) return ' ' . __("(el PDF no se guardó: use un PDF de máximo 30 MB)");
		if($pdf !== '') $entra['pdf_url'] = $pdf;
		return '';
	}

	public function agregando(){
		$entra = $this->datosFormulario();
		if($entra['titulo'] === ''){ $_SESSION["alertas"] = ierror().__("Escriba el título de la convocatoria"); $this->ir('agregar/'); }
		$entra['creado'] = date("Y-m-d H:i:s");
		$id = $this->obj->agregar($entra);
		$msg = '';
		if($id){
			$extra = array();
			$msg = $this->pdfPrincipal($id, $extra);
			if($extra) $this->obj->editar($id, $extra);
		}
		$_SESSION["alertas"] = ($id ? iok().__("Se agrego la convocatoria. Ahora puede agregar los bloques del detalle.") : ierror().__("Problema al agregar")) . $msg;
		$this->ir($id ? 'bloques/'.$id.'/' : '');
	}

	public function editando(){
		$id = isset($this->valor[0]) ? (int)$this->valor[0] : 0;
		if(!$this->obj->una($id)) $this->ir('');
		$entra = $this->datosFormulario();
		if($entra['titulo'] === ''){ $_SESSION["alertas"] = ierror().__("Escriba el título de la convocatoria"); $this->ir('editar/'.$id.'/'); }
		$entra['editado'] = date("Y-m-d H:i:s");
		$msg = $this->pdfPrincipal($id, $entra);
		$ret = $this->obj->editar($id, $entra);
		$_SESSION["alertas"] = ($ret ? iok().__("Se actualizo la informacion") : ierror().__("Problema al editar")) . $msg;
		$this->ir('');
	}

	public function eliminar(){
		$c = $this->obj->una(isset($this->valor[0]) ? $this->valor[0] : 0);
		$ret = $c ? $this->obj->eliminar((int)$c['id']) : false;
		$_SESSION["alertas"] = $ret ? iok().__("Se elimino correctamente") : ierror().__("Problema al eliminar");
		$this->ir('');
	}

	// ------------------------------------------------------------ bloques del detalle
	public function bloques(){
		$conv = $this->obj->una(isset($this->valor[0]) ? $this->valor[0] : 0);
		if(!$conv) $this->ir('');
		$lista = $this->obj->bloques((int)$conv['id']);
		$tiposBloque = $this->tiposBloque;
		include("view/_header.php");
		include("view/convocatorias_bloques.php");
		include("view/_footer.php");
	}

	public function bloque_agregar(){
		$conv = $this->obj->una(isset($this->valor[0]) ? $this->valor[0] : 0);
		if(!$conv) $this->ir('');
		$tipo = isset($this->valor[1]) ? strtolower($this->valor[1]) : 'texto';
		if(!isset($this->tiposBloque[$tipo])) $tipo = 'texto';
		$sale = array('id' => 0, 'convocatoria_id' => (int)$conv['id'], 'tipo' => $tipo, 'titulo' => '', 'contenido' => '', 'archivo' => '', 'alt' => '', 'datos' => '', 'actualizacion' => 0, 'estado' => 1);
		$this->bloqueFormulario($conv, $sale);
	}

	public function bloque_editar(){
		$sale = $this->obj->bloque(isset($this->valor[0]) ? $this->valor[0] : 0);
		if(!$sale) $this->ir('');
		$conv = $this->obj->una($sale['convocatoria_id']);
		if(!$conv) $this->ir('');
		$this->bloqueFormulario($conv, $sale);
	}

	private function bloqueFormulario($conv, $sale){
		$tiposBloque = $this->tiposBloque;
		$tipo = trim($sale['tipo']);
		include("view/_header.php");
		include("view/convocatorias_bloque_form.php");
		include("view/_footer.php");
	}

	// valor[0] = id de la convocatoria; valor[1] = id del bloque (0 = nuevo)
	public function bloque_guardar(){
		$conv = $this->obj->una(isset($this->valor[0]) ? $this->valor[0] : 0);
		if(!$conv) $this->ir('');
		$cid = (int)$conv['id'];
		$bid = isset($this->valor[1]) ? (int)$this->valor[1] : 0;
		$actual = $bid ? $this->obj->bloque($bid) : null;
		if($bid && (!$actual || (int)$actual['convocatoria_id'] !== $cid)) $this->ir('bloques/'.$cid.'/');
		$tipo = $actual ? trim($actual['tipo']) : (isset($_POST['tipo']) ? strtolower($_POST['tipo']) : 'texto');
		if(!isset($this->tiposBloque[$tipo])) $tipo = 'texto';

		$entra = array(
			'tipo' => $tipo,
			'titulo' => $this->txt(isset($_POST['titulo']) ? $_POST['titulo'] : '', 300),
			'contenido' => in_array($tipo, array('texto', 'tabla', 'pdf', 'formularios')) ? $this->html(isset($_POST['contenido']) ? $_POST['contenido'] : '') : '',
			'alt' => $tipo === 'imagen' ? $this->txt(isset($_POST['alt']) ? $_POST['alt'] : '', 300) : '',
			'actualizacion' => ($tipo === 'pdf' && !empty($_POST['actualizacion'])) ? 1 : 0,
			'estado' => !empty($_POST['estado']) ? 1 : 0,
		);
		if($tipo === 'formularios'){
			$f = array();
			if(isset($_POST['form_nombre']) && is_array($_POST['form_nombre'])){
				foreach($_POST['form_nombre'] as $i => $n){
					$n = $this->plano($n, 200);
					$u = $this->url(isset($_POST['form_url'][$i]) ? $_POST['form_url'][$i] : '');
					$p = $this->plano(isset($_POST['form_plataforma'][$i]) ? $_POST['form_plataforma'][$i] : '', 80);
					if($n !== '' && $u !== '') $f[] = array('nombre' => $n, 'plataforma' => $p, 'url' => $u);
				}
			}
			$entra['datos'] = $f ? json_encode($f, JSON_UNESCAPED_UNICODE) : '';
		}

		$msg = '';
		$volver = $actual ? 'bloque_editar/'.$bid.'/' : 'bloque_agregar/'.$cid.'/'.$tipo.'/';
		if($tipo === 'imagen' || $tipo === 'pdf'){
			$exts = $tipo === 'pdf' ? array('pdf') : array('jpg', 'jpeg', 'png', 'webp', 'gif');
			$arch = $this->subir('archivo', 'convocatoria-' . $cid . '-' . $tipo, $exts);
			if($arch === false){ $_SESSION["alertas"] = ierror().($tipo === 'pdf' ? __("El archivo debe ser un PDF de máximo 30 MB") : __("La imagen debe ser JPG, PNG, WEBP o GIF de máximo 30 MB")); $this->ir($volver); }
			if($arch !== '') $entra['archivo'] = $arch;
			elseif(!$actual || trim((string)$actual['archivo']) === ''){
				$u = $this->url(isset($_POST['archivo_url']) ? $_POST['archivo_url'] : '');
				if($u === ''){ $_SESSION["alertas"] = ierror().__("Suba el archivo del bloque"); $this->ir($volver); }
				$entra['archivo'] = $u;
			}
			if($tipo === 'imagen' && $entra['alt'] === '') $msg = ' ' . __("(recuerde escribir el texto alternativo de la imagen)");
		}

		if($actual){
			$entra['editado'] = date("Y-m-d H:i:s");
			$ret = $this->obj->bloqueEditar($bid, $entra);
		}else{
			$entra['convocatoria_id'] = $cid;
			$entra['orden'] = $this->obj->siguienteOrden($cid);
			$entra['creado'] = date("Y-m-d H:i:s");
			$ret = $this->obj->bloqueAgregar($entra);
		}
		$_SESSION["alertas"] = ($ret ? iok().__("Se guardo el bloque") : ierror().__("Problema al guardar")) . $msg;
		$this->ir('bloques/'.$cid.'/');
	}

	public function bloque_eliminar(){
		$b = $this->obj->bloque(isset($this->valor[0]) ? $this->valor[0] : 0);
		$ret = $b ? $this->obj->bloqueEliminar((int)$b['id']) : false;
		$_SESSION["alertas"] = $ret ? iok().__("Se elimino correctamente") : ierror().__("Problema al eliminar");
		$this->ir($b ? 'bloques/'.(int)$b['convocatoria_id'].'/' : '');
	}

	public function bloque_subir(){ $this->moverBloque('subir'); }
	public function bloque_bajar(){ $this->moverBloque('bajar'); }
	private function moverBloque($dir){
		$b = $this->obj->bloque(isset($this->valor[0]) ? $this->valor[0] : 0);
		if($b) $this->obj->bloqueMover((int)$b['id'], $dir);
		$this->ir($b ? 'bloques/'.(int)$b['convocatoria_id'].'/#bloque-'.(int)$b['id'] : '');
	}

	// ------------------------------------------------------------ tipos
	public function tipos(){
		$lista = $this->obj->tipos(false);
		$usos = $this->obj->usosTipos();
		include("view/_header.php");
		include("view/convocatorias_tipos.php");
		include("view/_footer.php");
	}

	public function tipo_guardar(){
		$id = isset($this->valor[0]) ? (int)$this->valor[0] : 0;
		$nombre = $this->txt(isset($_POST['nombre']) ? $_POST['nombre'] : '', 100);
		if($nombre === ''){ $_SESSION["alertas"] = ierror().__("Escriba el nombre del tipo"); $this->ir('tipos/'); }
		$entra = array('nombre' => $nombre, 'orden' => isset($_POST['orden']) ? (int)$_POST['orden'] : 0, 'estado' => !empty($_POST['estado']) ? 1 : 0);
		$ret = $id ? $this->obj->tipoEditar($id, $entra) : $this->obj->tipoAgregar($entra);
		$_SESSION["alertas"] = $ret ? iok().__("Se guardo el tipo") : ierror().__("Problema al guardar");
		$this->ir('tipos/');
	}

	public function tipo_eliminar(){
		$id = isset($this->valor[0]) ? (int)$this->valor[0] : 0;
		$usos = $this->obj->usosTipos();
		if(!empty($usos[$id])){ $_SESSION["alertas"] = ierror().__("Hay convocatorias con este tipo: cámbielas o desactive el tipo"); $this->ir('tipos/'); }
		$ret = $id ? $this->obj->tipoEliminar($id) : false;
		$_SESSION["alertas"] = $ret ? iok().__("Se elimino correctamente") : ierror().__("Problema al eliminar");
		$this->ir('tipos/');
	}

	// ------------------------------------------------------------ textos de la página
	public function datos(){
		$datos = $this->obj->datos();
		include("view/_header.php");
		include("view/convocatorias_datos.php");
		include("view/_footer.php");
	}

	public function datos_guardar(){
		$ok = $this->obj->guardarDato('descripcion', $this->txt(isset($_POST['descripcion']) ? $_POST['descripcion'] : '', 1500, true));
		$ok = $this->obj->guardarDato('banner_alt', $this->txt(isset($_POST['banner_alt']) ? $_POST['banner_alt'] : '', 300)) && $ok;
		$msg = '';
		if(!empty($_POST['quitar_banner'])) $ok = $this->obj->guardarDato('banner', '') && $ok;
		$img = $this->subir('banner', 'convocatorias-banner', array('jpg', 'jpeg', 'png', 'webp'));
		if($img === false) $msg = ' ' . __("(el banner no se guardó: use JPG, PNG o WEBP de máximo 30 MB)");
		elseif($img !== '') $ok = $this->obj->guardarDato('banner', $img) && $ok;
		$_SESSION["alertas"] = ($ok ? iok().__("Se actualizo la informacion") : ierror().__("Problema al guardar")) . $msg;
		$this->ir('datos/');
	}
}

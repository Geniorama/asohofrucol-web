<?php
// ============================================================================
// A·AS-8 · G14 · Plantilla de Proyectos (CMS)
// - Páginas de proyecto: crear, editar, duplicar, publicar / despublicar.
//   Encabezado (título, descripción, ícono, colores), banner y menú interno.
// - Bloques reordenables por página: encabezado de sección, texto, imagen con
//   texto, imagen, frase destacada, gráfica, Power BI y módulo existente.
//   Ancho por bloque: completo, mitad o tercio (1, 2 o 3 columnas).
// Tablas: sql/2026-12-plantilla-proyectos.sql
// ============================================================================
include_once(__DIR__ . '/../../inc/as-plantilla.php');

class plantillaproyectosController extends baseControl {

	public $valor;
	public $obj;

	public function __construct(){
		veraut();
		include_once("model/plantillaproyectosModel.php");$this->obj = new plantillaproyectosModel();
	}

	// ------------------------------------------------------------ utilidades
	private function corta($v, $max){ return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max); }

	private function txt($v, $max = 200, $multilinea = false){
		$v = (string)$v;
		if($multilinea) $v = preg_replace('#</p>\s*<p[^>]*>|<br\s*/?>#i', "\n", $v);
		$v = html_entity_decode(strip_tags($v), ENT_QUOTES, 'UTF-8');
		$v = trim(str_replace("\xC2\xA0", ' ', $v));
		if($multilinea) $v = preg_replace("/[ \t]+/", ' ', preg_replace("/\r\n?/", "\n", $v)); else $v = preg_replace('/\s+/', ' ', $v);
		return htmlentities($this->corta($v, $max), ENT_QUOTES, 'UTF-8');
	}

	private function plano($v, $max = 300){
		$v = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string)$v), ENT_QUOTES, 'UTF-8')));
		return $this->corta($v, $max);
	}

	private function url($v){
		$v = trim(strip_tags((string)$v));
		if(preg_match('#^\s*(javascript|data|vbscript):#i', $v)) return '';
		$v = str_replace(array('"', "'", '<', '>', ' '), array('', '', '', '', '%20'), $v);
		return $this->corta($v, 1000);
	}

	private function subir($campo, $prefijo){
		if(!isset($_FILES[$campo]) || (isset($_FILES[$campo]['error']) && $_FILES[$campo]['error'] === UPLOAD_ERR_NO_FILE)) return '';
		$f = $_FILES[$campo];
		if($f['error'] !== UPLOAD_ERR_OK || empty($f['tmp_name'])){
			$this->msgImg = ' ' . __("(la imagen no se guardó: el servidor rechazó la subida, código") . ' ' . (int)$f['error'] . ')';
			return false;
		}
		$ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
		if(!in_array($ext, array('jpg', 'jpeg', 'png', 'webp', 'gif', 'svg')) || $f['size'] <= 0 || $f['size'] > 15 * 1024 * 1024) return false;
		if($ext === 'svg'){
			$svg = (string)@file_get_contents($f['tmp_name']);
			if(preg_match('#<script|on[a-z]+\s*=|javascript:|<foreignObject#i', $svg)) return false;
		}elseif(@getimagesize($f['tmp_name']) === false){ $this->msgImg = ' ' . __("(la imagen no se guardó: el archivo no es una imagen válida)"); return false; }
		$dir = dirname(__DIR__, 2) . '/img/plantilla/';
		if(!is_dir($dir)) @mkdir($dir, 0775, true);
		if(!is_dir($dir)){ $this->msgImg = ' ' . __("(la imagen no se guardó: PHP no encuentra la carpeta img/plantilla)"); return false; }
		$nombre = preg_replace('/[^a-z0-9\-]/', '', strtolower($prefijo)) . '-' . date('YmdHis') . '-' . substr(md5(uniqid('', true)), 0, 4) . '.' . $ext;
		if(!@move_uploaded_file($f['tmp_name'], $dir . $nombre)){
			$e = error_get_last();
			$det = $e ? preg_replace('/^.*\):\s*/', '', strip_tags($e['message'])) : '';
			$this->msgImg = ' ' . __("(la imagen no se guardó: no se pudo escribir en img/plantilla") . ($det !== '' ? ': ' . htmlspecialchars(substr(trim($det), 0, 160), ENT_QUOTES, 'UTF-8') : '') . ')';
			return false;
		}
		return PATU . 'img/plantilla/' . $nombre;
	}

	private function ir($ruta){ header("Location: ".PATO."plantillaproyectos/".$ruta); exit; }
	private $msgImg = ' (la imagen no se guardó: use JPG, PNG, WEBP, GIF o SVG de máximo 15 MB)';

	// ------------------------------------------------------------ páginas
	public function index(){
		$lista = $this->obj->paginas();
		include("view/_header.php");
		include("view/plantillaproyectos_index.php");
		include("view/_footer.php");
	}

	public function agregar(){
		$sale = array('id' => 0, 'slug' => '', 'titulo' => '', 'descripcion' => '', 'icono' => '', 'color' => '#00A0A6', 'color2' => '#FFE200', 'banner' => '', 'banner_alt' => '', 'menu' => 1, 'publicado' => 0);
		$this->formulario($sale, 'agregando');
	}

	public function editar(){
		$sale = $this->obj->pagina(isset($this->valor[0]) ? $this->valor[0] : 0);
		if(!$sale) $this->ir('');
		$this->formulario($sale, 'editando');
	}

	private function formulario($sale, $accion){
		include("view/_header.php");
		include("view/plantillaproyectos_form.php");
		include("view/_footer.php");
	}

	private function datosPagina($id){
		$titulo = $this->txt(isset($_POST['titulo']) ? $_POST['titulo'] : '', 200);
		$slug = as_pp_slug(isset($_POST['slug']) && trim($_POST['slug']) !== '' ? $_POST['slug'] : html_entity_decode($titulo, ENT_QUOTES, 'UTF-8'));
		if($slug === '') $slug = 'proyecto';
		$base = $slug; $n = 2;
		while($this->obj->slugUsado($slug, $id)) { $slug = $base . '-' . $n++; }
		return array(
			'titulo' => $titulo,
			'slug' => $slug,
			'descripcion' => $this->txt(isset($_POST['descripcion']) ? $_POST['descripcion'] : '', 1500, true),
			'color' => as_pp_color(isset($_POST['color']) ? $_POST['color'] : '', '#00A0A6'),
			'color2' => as_pp_color(isset($_POST['color2']) ? $_POST['color2'] : '', '#FFE200'),
			'banner_alt' => $this->txt(isset($_POST['banner_alt']) ? $_POST['banner_alt'] : '', 300),
			'menu' => !empty($_POST['menu']) ? 1 : 0,
			'publicado' => !empty($_POST['publicado']) ? 1 : 0,
		);
	}

	private function imagenesPagina($id, &$entra){
		$msg = '';
		if(!empty($_POST['quitar_icono'])) $entra['icono'] = '';
		if(!empty($_POST['quitar_banner'])) $entra['banner'] = '';
		foreach(array('icono', 'banner') as $c){
			$img = $this->subir($c, 'proyecto-' . $id . '-' . $c);
			if($img === false) $msg = $this->msgImg; elseif($img !== '') $entra[$c] = $img;
		}
		return $msg;
	}

	public function agregando(){
		$entra = $this->datosPagina(0);
		if($entra['titulo'] === ''){ $_SESSION["alertas"] = ierror().__("Escriba el título del proyecto"); $this->ir('agregar/'); }
		$entra['creado'] = date("Y-m-d H:i:s");
		$id = $this->obj->paginaAgregar($entra);
		$msg = '';
		if($id){ $extra = array(); $msg = $this->imagenesPagina($id, $extra); if($extra) $this->obj->paginaEditar($id, $extra); }
		$_SESSION["alertas"] = ($id ? iok().__("Se creó la página. Ahora agregue sus componentes.") : ierror().__("Problema al agregar")) . $msg;
		$this->ir($id ? 'bloques/'.$id.'/' : '');
	}

	public function editando(){
		$id = isset($this->valor[0]) ? (int)$this->valor[0] : 0;
		if(!$this->obj->pagina($id)) $this->ir('');
		$entra = $this->datosPagina($id);
		if($entra['titulo'] === ''){ $_SESSION["alertas"] = ierror().__("Escriba el título del proyecto"); $this->ir('editar/'.$id.'/'); }
		$entra['editado'] = date("Y-m-d H:i:s");
		$msg = $this->imagenesPagina($id, $entra);
		$ret = $this->obj->paginaEditar($id, $entra);
		$_SESSION["alertas"] = ($ret ? iok().__("Se actualizo la informacion") : ierror().__("Problema al editar")) . $msg;
		$this->ir('');
	}

	public function publicar(){ $this->cambiarPublicado(1); }
	public function despublicar(){ $this->cambiarPublicado(0); }
	private function cambiarPublicado($v){
		$id = isset($this->valor[0]) ? (int)$this->valor[0] : 0;
		if($this->obj->pagina($id)) $this->obj->paginaEditar($id, array('publicado' => $v, 'editado' => date("Y-m-d H:i:s")));
		$this->ir('');
	}

	public function duplicar(){
		$p = $this->obj->pagina(isset($this->valor[0]) ? $this->valor[0] : 0);
		if(!$p) $this->ir('');
		$nuevo = $p;
		unset($nuevo['id']);
		$nuevo['titulo'] = htmlentities(html_entity_decode($p['titulo'], ENT_QUOTES, 'UTF-8') . ' (copia)', ENT_QUOTES, 'UTF-8');
		$slug = trim($p['slug']) . '-copia'; $base = $slug; $n = 2;
		while($this->obj->slugUsado($slug, 0)) { $slug = $base . '-' . $n++; }
		$nuevo['slug'] = $slug;
		$nuevo['publicado'] = 0;
		$nuevo['creado'] = date("Y-m-d H:i:s");
		$nuevo['editado'] = null;
		$id = $this->obj->paginaAgregar($nuevo);
		if($id){
			foreach($this->obj->bloques((int)$p['id']) as $b){
				unset($b['id']);
				$b['pagina_id'] = $id;
				$b['creado'] = date("Y-m-d H:i:s");
				$b['editado'] = null;
				$this->obj->bloqueAgregar($b);
			}
		}
		$_SESSION["alertas"] = $id ? iok().__("Se duplicó la página (queda sin publicar)") : ierror().__("Problema al duplicar");
		$this->ir($id ? 'editar/'.$id.'/' : '');
	}

	public function eliminar(){
		$p = $this->obj->pagina(isset($this->valor[0]) ? $this->valor[0] : 0);
		$ret = $p ? $this->obj->paginaEliminar((int)$p['id']) : false;
		$_SESSION["alertas"] = $ret ? iok().__("Se elimino correctamente") : ierror().__("Problema al eliminar");
		$this->ir('');
	}

	// ------------------------------------------------------------ bloques
	public function bloques(){
		$pagina = $this->obj->pagina(isset($this->valor[0]) ? $this->valor[0] : 0);
		if(!$pagina) $this->ir('');
		$lista = $this->obj->bloques((int)$pagina['id']);
		$tipos = as_pp_tipos();
		include("view/_header.php");
		include("view/plantillaproyectos_bloques.php");
		include("view/_footer.php");
	}

	public function bloque_agregar(){
		$pagina = $this->obj->pagina(isset($this->valor[0]) ? $this->valor[0] : 0);
		if(!$pagina) $this->ir('');
		$tipo = isset($this->valor[1]) ? strtolower($this->valor[1]) : 'texto';
		$tipos = as_pp_tipos();
		if(!isset($tipos[$tipo])) $tipo = 'texto';
		$sale = array('id' => 0, 'pagina_id' => (int)$pagina['id'], 'tipo' => $tipo, 'ancho' => 'completo', 'titulo' => '', 'contenido' => '', 'imagen' => '', 'alt' => '', 'color' => '', 'datos' => '', 'en_menu' => $tipo === 'seccion' ? 1 : 0, 'menu_texto' => '', 'estado' => 1);
		$this->bloqueFormulario($pagina, $sale);
	}

	public function bloque_editar(){
		$sale = $this->obj->bloque(isset($this->valor[0]) ? $this->valor[0] : 0);
		if(!$sale) $this->ir('');
		$pagina = $this->obj->pagina($sale['pagina_id']);
		if(!$pagina) $this->ir('');
		$this->bloqueFormulario($pagina, $sale);
	}

	private function bloqueFormulario($pagina, $sale){
		$tipos = as_pp_tipos();
		$modulos = as_pp_modulos();
		$tipo = trim($sale['tipo']);
		$d = as_blq_json($sale['datos']);
		$departamentos = array();
		if ($tipo === 'mapa') {
			$rs = @$this->obj->db->Execute("SELECT codigo, departamento FROM departamentos WHERE estado=1 AND codigo IS NOT NULL AND LTRIM(RTRIM(codigo))<>'' ORDER BY departamento");
			while ($rs && !$rs->EOF) { $departamentos[] = $rs->fields; $rs->MoveNext(); }
		}
		include("view/_header.php");
		include("view/plantillaproyectos_bloque_form.php");
		include("view/_footer.php");
	}

	// valor[0] = id de la página; valor[1] = id del bloque (0 = nuevo)
	public function bloque_guardar(){
		$pagina = $this->obj->pagina(isset($this->valor[0]) ? $this->valor[0] : 0);
		if(!$pagina) $this->ir('');
		$pid = (int)$pagina['id'];
		$bid = isset($this->valor[1]) ? (int)$this->valor[1] : 0;
		$actual = $bid ? $this->obj->bloque($bid) : null;
		if($bid && (!$actual || (int)$actual['pagina_id'] !== $pid)) $this->ir('bloques/'.$pid.'/');
		$tipos = as_pp_tipos();
		$tipo = $actual ? trim($actual['tipo']) : (isset($_POST['tipo']) ? strtolower($_POST['tipo']) : 'texto');
		if(!isset($tipos[$tipo])) $tipo = 'texto';
		$dAnt = $actual ? as_blq_json($actual['datos']) : array();

		$ancho = isset($_POST['ancho']) && in_array($_POST['ancho'], array('completo', 'mitad', 'tercio'), true) ? $_POST['ancho'] : 'completo';
		$entra = array(
			'tipo' => $tipo,
			'ancho' => in_array($tipo, array('seccion', 'frase', 'modulo', 'mapa'), true) ? 'completo' : $ancho,
			'titulo' => $this->txt(isset($_POST['titulo']) ? $_POST['titulo'] : '', 300),
			'contenido' => in_array($tipo, array('seccion', 'texto', 'imagen_texto', 'grafica', 'powerbi'), true) ? trim(as_blq_html(isset($_POST['contenido']) ? $_POST['contenido'] : '')) : '',
			'alt' => $this->txt(isset($_POST['alt']) ? $_POST['alt'] : '', 300),
			'color' => as_pp_color(isset($_POST['usar_color']) && $_POST['usar_color'] ? (isset($_POST['color']) ? $_POST['color'] : '') : ''),
			'en_menu' => ($tipo === 'seccion' && !empty($_POST['en_menu'])) ? 1 : 0,
			'menu_texto' => $tipo === 'seccion' ? $this->txt(isset($_POST['menu_texto']) ? $_POST['menu_texto'] : '', 100) : '',
			'estado' => !empty($_POST['estado']) ? 1 : 0,
		);

		$d = array();
		$msg = '';
		switch($tipo){
			case 'seccion':
				$d['foto'] = isset($dAnt['foto']) && empty($_POST['quitar_foto']) ? $dAnt['foto'] : '';
				$f = $this->subir('foto', 'proyecto-' . $pid . '-seccion');
				if($f === false) $msg = $this->msgImg; elseif($f !== '') $d['foto'] = $f;
				$d['foto_alt'] = $this->plano(isset($_POST['foto_alt']) ? $_POST['foto_alt'] : '', 300);
				break;
			case 'imagen_texto':
				$d['posicion'] = isset($_POST['posicion']) && in_array($_POST['posicion'], array('arriba', 'icono', 'izquierda', 'derecha'), true) ? $_POST['posicion'] : 'arriba';
				break;
			case 'frase':
				$d['frase'] = $this->plano(isset($_POST['frase']) ? $_POST['frase'] : '', 600);
				$d['autor'] = $this->plano(isset($_POST['autor']) ? $_POST['autor'] : '', 150);
				$d['cargo'] = $this->plano(isset($_POST['cargo']) ? $_POST['cargo'] : '', 200);
				break;
			case 'grafica':
				$d['tipo'] = isset($_POST['g_tipo']) && in_array($_POST['g_tipo'], array('dona', 'barras', 'barras_h', 'linea', 'area', 'barras_apiladas', 'radar', 'polar', 'pastel'), true) ? $_POST['g_tipo'] : 'barras';
				$d['series'] = array();
				for($k = 0; $k < 3; $k++){
					$d['series'][] = array(
						'nombre' => $this->plano(isset($_POST['serie_nombre'][$k]) ? $_POST['serie_nombre'][$k] : '', 80),
						'color' => !empty($_POST['serie_usar_color'][$k]) ? as_pp_color(isset($_POST['serie_color'][$k]) ? $_POST['serie_color'][$k] : '') : '',
					);
				}
				$d['filas'] = array();
				$etq = isset($_POST['fila_etiqueta']) && is_array($_POST['fila_etiqueta']) ? $_POST['fila_etiqueta'] : array();
				foreach($etq as $i => $et){
					$vals = array();
					for($k = 0; $k < 3; $k++){
						$v = isset($_POST['fila_valor'][$k][$i]) ? trim((string)$_POST['fila_valor'][$k][$i]) : '';
						$vals[] = as_pp_num($v) === '' ? '' : $this->corta(preg_replace('/[^0-9.,\-]/', '', $v), 30);
					}
					$et = $this->plano($et, 80);
					if($et === '' && implode('', $vals) === '') continue;
					$d['filas'][] = array('etiqueta' => $et, 'valores' => $vals, 'color' => !empty($_POST['fila_usar_color'][$i]) ? as_pp_color(isset($_POST['fila_color'][$i]) ? $_POST['fila_color'][$i] : '') : '');
				}
				break;
			case 'powerbi':
				$d['enlaces'] = array();
				foreach((isset($_POST['pbi_url']) && is_array($_POST['pbi_url']) ? $_POST['pbi_url'] : array()) as $i => $u){
					$u = $this->url($u);
					if($u === '') continue;
					if(as_pp_powerbi_url($u) === ''){ $msg = ' ' . __("(se omitió un enlace que no es de Power BI: debe empezar por https://app.powerbi.com/)"); continue; }
					$d['enlaces'][] = array('titulo' => $this->plano(isset($_POST['pbi_titulo'][$i]) ? $_POST['pbi_titulo'][$i] : '', 150), 'url' => $u);
				}
				break;
			case 'mapa':
			$d['etiqueta'] = $this->plano(isset($_POST['mapa_etiqueta']) ? $_POST['mapa_etiqueta'] : '', 80);
			if ($d['etiqueta'] === '') $d['etiqueta'] = 'Dato';
			$d['color_default'] = as_pp_color(isset($_POST['mapa_color_default']) ? $_POST['mapa_color_default'] : '', '#00A0A6');
			$d['color_fondo'] = as_pp_color(isset($_POST['mapa_color_fondo']) ? $_POST['mapa_color_fondo'] : '', '#05C9CF');
			$d['color_tarjeta'] = as_pp_color(isset($_POST['mapa_color_tarjeta']) ? $_POST['mapa_color_tarjeta'] : '', '#8C6DFF');
			$d['departamentos'] = array();
			$codigos = isset($_POST['mapa_codigo']) && is_array($_POST['mapa_codigo']) ? $_POST['mapa_codigo'] : array();
			foreach ($codigos as $i => $cod) {
				$cod = preg_replace('/[^A-Za-z0-9\-]/', '', (string)$cod);
				if ($cod === '') continue;
				$val = $this->plano(isset($_POST['mapa_valor'][$i]) ? $_POST['mapa_valor'][$i] : '', 60);
				if ($val === '') continue;
				$col = !empty($_POST['mapa_usar_color'][$i]) ? as_pp_color(isset($_POST['mapa_color'][$i]) ? $_POST['mapa_color'][$i] : '') : '';
				$d['departamentos'][] = array('codigo' => $cod, 'valor' => $val, 'color' => $col);
			}
			break;
		case 'modulo':
				$mods = as_pp_modulos();
				$d['modulo'] = isset($_POST['modulo']) && isset($mods[$_POST['modulo']]) ? $_POST['modulo'] : '';
				break;
		}
		$entra['datos'] = $d ? json_encode($d, JSON_UNESCAPED_UNICODE) : '';

		// Imagen principal del bloque (ícono en secciones)
		if(in_array($tipo, array('seccion', 'imagen_texto', 'imagen', 'frase'), true)){
			if(!empty($_POST['quitar_imagen'])) $entra['imagen'] = '';
			$img = $this->subir('imagen', 'proyecto-' . $pid . '-' . $tipo);
			if($img === false) $msg = $this->msgImg; elseif($img !== '') $entra['imagen'] = $img;
			$tiene = isset($entra['imagen']) ? $entra['imagen'] !== '' : ($actual && trim((string)$actual['imagen']) !== '');
			if($tipo === 'imagen' && !$tiene){ $_SESSION["alertas"] = ierror().__("Suba la imagen del bloque") . $msg; $this->ir($actual ? 'bloque_editar/'.$bid.'/' : 'bloque_agregar/'.$pid.'/imagen/'); }
			if($tiene && $tipo !== 'seccion' && $entra['alt'] === '') $msg .= ' ' . __("(recuerde escribir el texto alternativo de la imagen)");
		}

		if($actual){
			$entra['editado'] = date("Y-m-d H:i:s");
			$ret = $this->obj->bloqueEditar($bid, $entra);
		}else{
			$entra['pagina_id'] = $pid;
			$entra['orden'] = $this->obj->siguienteOrden($pid);
			$entra['creado'] = date("Y-m-d H:i:s");
			$ret = $this->obj->bloqueAgregar($entra);
		}
		$_SESSION["alertas"] = ($ret ? iok().__("Se guardo el componente") : ierror().__("Problema al guardar")) . $msg;
		$this->ir('bloques/'.$pid.'/');
	}

	public function bloque_eliminar(){
		$b = $this->obj->bloque(isset($this->valor[0]) ? $this->valor[0] : 0);
		$ret = $b ? $this->obj->bloqueEliminar((int)$b['id']) : false;
		$_SESSION["alertas"] = $ret ? iok().__("Se elimino correctamente") : ierror().__("Problema al eliminar");
		$this->ir($b ? 'bloques/'.(int)$b['pagina_id'].'/' : '');
	}

	public function bloque_subir(){ $this->moverBloque('subir'); }
	public function bloque_bajar(){ $this->moverBloque('bajar'); }
	private function moverBloque($dir){
		$b = $this->obj->bloque(isset($this->valor[0]) ? $this->valor[0] : 0);
		if($b) $this->obj->bloqueMover((int)$b['id'], $dir);
		$this->ir($b ? 'bloques/'.(int)$b['pagina_id'].'/#bloque-'.(int)$b['id'] : '');
	}
}

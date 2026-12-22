<?php
// ============================================================================
// A·AS-8 · G14 · Plantilla administrable de Proyectos: render de bloques.
// Tipos: seccion | texto | imagen_texto | imagen | frase | grafica | powerbi | modulo | mapa
// Cada bloque tiene un ancho (completo, mitad, tercio): los bloques seguidos de
// mitad o tercio se acomodan en una misma fila (distribución de 1, 2 o 3 columnas).
// Un bloque sin contenido no se pinta (no deja espacios vacíos).
// Tablas: sql/2026-12-plantilla-proyectos.sql
// ============================================================================
include_once(__DIR__ . '/as-bloques.php');

if (!function_exists('as_pp_render')) {

function as_pp_tipos() {
	return array(
		'seccion' => 'Encabezado de sección',
		'texto' => 'Texto',
		'imagen_texto' => 'Imagen con título y texto',
		'imagen' => 'Imagen',
		'frase' => 'Frase destacada',
		'grafica' => 'Gráfica',
		'powerbi' => 'Tablero Power BI',
		'modulo' => 'Módulo existente',
		'mapa' => 'Mapa interactivo por departamento',
	);
}

// Módulos existentes del sitio que se pueden insertar tal cual
function as_pp_modulos() {
	return array(
		'mapa-mujeres' => 'Mapa de mujeres atendidas por departamento',
		'proyectos-estadisticas' => 'Proyectos: reporte con filtros, tabla y gráficas (beneficiarios, valor, aporte FNFH)',
		'proyectos-informes' => 'Proyectos: informes anuales y semestrales',
		'pnfh-caracterizacion' => 'PNFH: caracterización de productores con filtros y gráfica',
		'pnfh-directorio' => 'PNFH: mapa del directorio de oficinas',
		'pnfh-lineas' => 'PNFH: áreas por líneas productivas con filtros y gráfica',
		'somos-bioinsumos' => 'Somos Agricultura Tropical: fichas descargables de bioinsumos (carrusel)',
	);
}

// Incluye un módulo heredado en su propio ámbito (sus variables no chocan con las de la página)
function as_pp_incluir_modulo($archivo, $db) {
	static $usados = array();
	if (isset($usados[$archivo])) return; // cada módulo una sola vez por página (usa ids fijos)
	$usados[$archivo] = 1;
	include $archivo;
}

function as_pp_color($c, $defecto = '') {
	$c = trim((string)$c);
	return preg_match('/^#[0-9a-fA-F]{6}$/', $c) ? strtoupper($c) : $defecto;
}

function as_pp_e($t) { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }
function as_pp_txt($t) { return trim(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8')); }

function as_pp_slug($t) {
	$t = as_conv_norm_pp($t);
	$t = preg_replace('/[^a-z0-9]+/', '-', $t);
	return trim(substr($t, 0, 100), '-');
}
function as_pp_norm($t) { return as_conv_norm_pp($t); }
function as_conv_norm_pp($t) {
	$t = function_exists('mb_strtolower') ? mb_strtolower(as_pp_txt($t), 'UTF-8') : strtolower(as_pp_txt($t));
	return strtr($t, array('á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n'));
}

// Número tal como se escribió (coma o punto decimal) -> float; '' si no es número
function as_pp_num($v) {
	$v = trim((string)$v);
	if ($v === '') return '';
	$v = str_replace(' ', '', $v);
	// 1.234,56 -> 1234.56 ; 1234,56 -> 1234.56 ; 1,234.56 -> 1234.56
	if (strpos($v, ',') !== false && strpos($v, '.') !== false) {
		$v = strrpos($v, ',') > strrpos($v, '.') ? str_replace(array('.', ','), array('', '.'), $v) : str_replace(',', '', $v);
	} else {
		$v = str_replace(',', '.', $v);
	}
	return is_numeric($v) ? $v + 0 : '';
}

// Solo tableros de Power BI (evita incrustar sitios arbitrarios)
function as_pp_powerbi_url($u) {
	$u = as_blq_url($u);
	return preg_match('#^https://(app|msit)\.powerbi\.com/#i', $u) ? $u : '';
}

// Iniciales para el círculo de una sección sin ícono
function as_pp_iniciales($t) {
	$p = preg_split('/\s+/', as_pp_txt($t));
	$i = '';
	foreach ($p as $w) { if ($w !== '' && strlen($i) < 2 && preg_match('/^[\p{L}\p{N}]/u', $w)) $i .= function_exists('mb_substr') ? mb_strtoupper(mb_substr($w, 0, 1, 'UTF-8'), 'UTF-8') : strtoupper($w[0]); }
	return $i;
}

function as_pp_ancla($b) { return 'pp-' . (int)$b['id']; }

// Pinta un bloque (sin el contenedor de fila). '' si no tiene contenido.
function as_pp_bloque($b, $pagina, $db = null) {
	$tipo = trim((string)$b['tipo']);
	$titulo = as_pp_txt($b['titulo']);
	$cont = trim(as_blq_html($b['contenido']));
	$hayCont = trim(strip_tags($cont, '<img><table>')) !== '';
	$img = as_blq_url($b['imagen']);
	$alt = as_pp_txt($b['alt']);
	$color = as_pp_color($b['color']);
	$d = as_blq_json($b['datos']);
	$estilo = $color !== '' ? ' style="--pp-color:' . $color . '"' : '';
	$o = '';
	switch ($tipo) {
		case 'seccion':
			if ($titulo === '') return '';
			$ico = $img !== '' ? '<img src="' . as_pp_e($img) . '" alt="">' : '<span>' . as_pp_e(as_pp_iniciales($titulo)) . '</span>';
			$foto = !empty($d['foto']) ? as_blq_url($d['foto']) : '';
			$o = '<div class="pp-seccion' . ($foto !== '' ? ' pp-seccion--foto' : '') . '"' . $estilo . '>'
				. '<div class="pp-seccion__cab"><span class="pp-seccion__ico" aria-hidden="true">' . $ico . '</span>'
				. '<h2 class="pp-seccion__titulo">' . as_pp_e($titulo) . '</h2></div>'
				. ($hayCont ? '<div class="pp-texto pp-seccion__texto">' . $cont . '</div>' : '')
				. ($foto !== '' ? '<img class="pp-seccion__foto" src="' . as_pp_e($foto) . '" alt="' . as_pp_e(isset($d['foto_alt']) ? $d['foto_alt'] : '') . '" loading="lazy">' : '')
				. '</div>';
			break;
		case 'texto':
			if (!$hayCont && $titulo === '') return '';
			$o = ($titulo !== '' ? '<h3 class="pp-titulo">' . as_pp_e($titulo) . '</h3>' : '') . ($hayCont ? '<div class="pp-texto">' . $cont . '</div>' : '');
			break;
		case 'imagen_texto':
			if ($img === '' && $titulo === '' && !$hayCont) return '';
			$pos = isset($d['posicion']) && in_array($d['posicion'], array('izquierda', 'derecha', 'icono'), true) ? $d['posicion'] : 'arriba';
			$o = '<div class="pp-tarjeta pp-tarjeta--' . $pos . '">'
				. ($img !== '' ? '<img class="pp-tarjeta__img" src="' . as_pp_e($img) . '" alt="' . as_pp_e($alt) . '" loading="lazy">' : '')
				. '<div class="pp-tarjeta__cuerpo">' . ($titulo !== '' ? '<h3 class="pp-titulo">' . as_pp_e($titulo) . '</h3>' : '') . ($hayCont ? '<div class="pp-texto">' . $cont . '</div>' : '') . '</div></div>';
			break;
		case 'imagen':
			if ($img === '') return '';
			$o = '<figure class="pp-figura"><img src="' . as_pp_e($img) . '" alt="' . as_pp_e($alt) . '" loading="lazy">' . ($titulo !== '' ? '<figcaption>' . as_pp_e($titulo) . '</figcaption>' : '') . '</figure>';
			break;
		case 'frase':
			$frase = trim(isset($d['frase']) ? (string)$d['frase'] : '');
			if ($frase === '') return '';
			$autor = trim(isset($d['autor']) ? (string)$d['autor'] : '');
			$cargo = trim(isset($d['cargo']) ? (string)$d['cargo'] : '');
			$o = '<div class="pp-frase' . ($img !== '' ? ' pp-frase--img' : '') . '"' . $estilo . '>'
				. ($img !== '' ? '<img class="pp-frase__img" src="' . as_pp_e($img) . '" alt="' . as_pp_e($alt) . '" loading="lazy">' : '')
				. '<figure class="pp-frase__caja"><blockquote><p>“' . as_pp_e($frase) . '”</p></blockquote>'
				. ($autor !== '' || $cargo !== '' ? '<figcaption>' . ($autor !== '' ? '<strong>' . as_pp_e($autor) . '</strong>' : '') . ($cargo !== '' ? ($autor !== '' ? ', ' : '') . as_pp_e($cargo) : '') . '</figcaption>' : '')
				. '</figure></div>';
			break;
		case 'grafica':
			$g = as_pp_grafica_datos($d);
			if (!$g) return '';
			$o = ($titulo !== '' ? '<h3 class="pp-titulo pp-titulo--grafica">' . as_pp_e($titulo) . '</h3>' : '')
				. '<div class="pp-grafica pp-grafica--' . $g['tipo'] . '"><canvas id="pp-graf-' . (int)$b['id'] . '" role="img" aria-label="' . as_pp_e(($titulo !== '' ? $titulo . ': ' : '') . as_pp_grafica_resumen($g)) . '"></canvas></div>'
				. '<script type="application/json" class="pp-grafica-datos" data-canvas="pp-graf-' . (int)$b['id'] . '">' . json_encode($g, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) . '</script>'
				. ($hayCont ? '<div class="pp-texto pp-nota">' . $cont . '</div>' : '');
			break;
		case 'powerbi':
			$items = array();
			foreach ((isset($d['enlaces']) && is_array($d['enlaces']) ? $d['enlaces'] : array()) as $en) {
				$u = as_pp_powerbi_url(isset($en['url']) ? $en['url'] : '');
				if ($u === '') continue;
				$n = trim(isset($en['titulo']) ? (string)$en['titulo'] : '');
				$nombre = $n !== '' ? $n : ($titulo !== '' ? $titulo : 'Tablero Power BI');
				$items[] = '<div class="pp-pbi">' . ($n !== '' ? '<h4 class="pp-pbi__titulo">' . as_pp_e($n) . '</h4>' : '')
					. '<div class="pp-pbi__marco"><iframe src="' . as_pp_e($u) . '" title="' . as_pp_e($nombre) . '" loading="lazy" allowfullscreen></iframe></div>'
					. '<p class="pp-pbi__enlace"><a href="' . as_pp_e($u) . '" target="_blank" rel="noopener">Abrir tablero en pantalla completa<span class="as-sr"> (abre en una pestaña nueva)</span> ' . as_blq_ico('externo') . '</a></p></div>';
			}
			if (!$items) return '';
			$o = ($titulo !== '' ? '<h3 class="pp-titulo">' . as_pp_e($titulo) . '</h3>' : '') . ($hayCont ? '<div class="pp-texto">' . $cont . '</div>' : '') . implode('', $items);
			break;
		case 'mapa':
			include_once(__DIR__ . '/as-mapa-mujeres.php');
			ob_start();
			// Mapas guardados antes de tener color de fondo propio: usan el color del componente
			if (empty($d['color_fondo']) && $color !== '') $d['color_fondo'] = $color;
			as_mapa_proyecto('pp-mapa-' . (int)$b['id'], $titulo, $d);
			$o = trim(ob_get_clean());
			if ($o === '') return '';
			break;
		case 'modulo':
			$m = isset($d['modulo']) ? (string)$d['modulo'] : '';
			$mods = as_pp_modulos();
			if (!isset($mods[$m]) || !$db) return '';
			ob_start();
			if ($m === 'mapa-mujeres') { include_once(__DIR__ . '/as-mapa-mujeres.php'); as_mapa_mujeres($db, 'pp-mapa-' . (int)$b['id'], $titulo); }
			elseif (is_file(__DIR__ . '/modulos/' . $m . '.php')) {
				if ($titulo !== '') echo '<h3 class="pp-titulo">' . as_pp_e($titulo) . '</h3>';
				echo '<div class="pp-modulo-legado">';
				as_pp_incluir_modulo(__DIR__ . '/modulos/' . $m . '.php', $db);
				echo '</div>';
			}
			$o = trim(ob_get_clean());
			if ($o === '') return '';
			break;
		default:
			return '';
	}
	return $o;
}

// Normaliza los datos de una gráfica; false si no tiene valores
function as_pp_grafica_datos($d) {
	$tipo = isset($d['tipo']) && in_array($d['tipo'], array('dona', 'barras', 'barras_h', 'linea', 'area', 'barras_apiladas', 'radar', 'polar', 'pastel'), true) ? $d['tipo'] : 'barras';
	$etiquetas = array();
	$valores = array();
	$series = array();
	$colores = array();
	$nSeries = 0;
	foreach ((isset($d['series']) && is_array($d['series']) ? $d['series'] : array()) as $i => $s) {
		$n = trim((string)(isset($s['nombre']) ? $s['nombre'] : ''));
		if ($n === '' && $i > 0) continue;
		$series[] = array('nombre' => $n, 'color' => as_pp_color(isset($s['color']) ? $s['color'] : ''), 'i' => $i);
	}
	if (!$series) $series[] = array('nombre' => '', 'color' => '', 'i' => 0);
	if ($tipo === 'dona') $series = array($series[0]);
	$hay = false;
	foreach ((isset($d['filas']) && is_array($d['filas']) ? $d['filas'] : array()) as $f) {
		$et = trim((string)(isset($f['etiqueta']) ? $f['etiqueta'] : ''));
		$vs = isset($f['valores']) && is_array($f['valores']) ? $f['valores'] : array();
		$fila = array();
		$algo = false;
		foreach ($series as $s) { $v = as_pp_num(isset($vs[$s['i']]) ? $vs[$s['i']] : ''); $fila[] = $v === '' ? null : $v; if ($v !== '') $algo = true; }
		if ($et === '' && !$algo) continue;
		$etiquetas[] = $et;
		$valores[] = $fila;
		$colores[] = as_pp_color(isset($f['color']) ? $f['color'] : '');
		if ($algo) $hay = true;
	}
	if (!$hay) return false;
	$out = array('tipo' => $tipo, 'etiquetas' => $etiquetas, 'series' => array());
	foreach ($series as $k => $s) {
		$out['series'][] = array('nombre' => $s['nombre'], 'color' => $s['color'], 'datos' => array_map(function ($f) use ($k) { return $f[$k]; }, $valores));
	}
	$out['colores'] = $colores;
	return $out;
}

// Texto alternativo de la gráfica (lectores de pantalla)
function as_pp_grafica_resumen($g) {
	$p = array();
	foreach ($g['etiquetas'] as $i => $et) {
		$vals = array();
		foreach ($g['series'] as $s) if ($s['datos'][$i] !== null) $vals[] = ($s['nombre'] !== '' && count($g['series']) > 1 ? $s['nombre'] . ' ' : '') . str_replace('.', ',', (string)$s['datos'][$i]);
		$p[] = $et . ' ' . implode(', ', $vals);
	}
	return implode('; ', $p);
}

// Pinta todos los bloques agrupando en filas los de mitad / tercio
function as_pp_render($bloques, $pagina, $db = null) {
	$html = '';
	$fila = array();
	$cerrar = function () use (&$fila, &$html) {
		if (!$fila) return;
		$tipoFila = strpos($fila[0], 'pp-col--tercio') !== false ? 'tercio' : 'mitad';
		$html .= '<div class="pp-fila pp-fila--' . $tipoFila . '">' . implode('', $fila) . '</div>';
		$fila = array();
	};
	foreach ($bloques as $b) {
		$h = as_pp_bloque($b, $pagina, $db);
		if ($h === '') continue;
		$ancho = in_array(trim((string)$b['ancho']), array('mitad', 'tercio'), true) ? trim($b['ancho']) : 'completo';
		$tipo = trim((string)$b['tipo']);
		if ($tipo === 'seccion' || $tipo === 'frase' || $tipo === 'modulo' || $tipo === 'mapa') $ancho = 'completo';
		$ancla = (int)$b['en_menu'] === 1 ? ' id="' . as_pp_ancla($b) . '"' : '';
		$item = '<section class="pp-col pp-col--' . $ancho . ' pp-b pp-b--' . $tipo . '"' . $ancla . '>' . $h . '</section>';
		if ($ancho === 'completo') { $cerrar(); $html .= $item; continue; }
		// Una fila admite 2 mitades o 3 tercios
		$cap = $ancho === 'mitad' ? 2 : 3;
		if ($fila && (strpos($fila[0], 'pp-col--' . $ancho) === false || count($fila) >= $cap)) $cerrar();
		$fila[] = $item;
	}
	$cerrar();
	return $html;
}

}

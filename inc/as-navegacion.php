<?php
// ============================================================================
// A·AS-6 · Contexto institucional (ASOHOFRUCOL / FNFH) y datos del megamenú.
// Se incluye en index.php antes de imprimir HTML (puede redirigir y poner cookie).
//
// - Menú administrable en Admin > Menú del sitio (tablas menu_items y
//   menu_entidades, ver sql/2026-12-megamenu.sql). Si las tablas aún no
//   existen, se usa la estructura aprobada que está al final de este archivo.
// - Contexto activo:
//     1. ?entidad=fnfh | asohofrucol (selector "Estás en:") -> cookie + redirección limpia.
//     2. Página exclusiva de una entidad (solo está en el menú de esa entidad) -> esa entidad.
//     3. Cookie as_entidad (se mantiene al navegar por páginas compartidas).
//     4. Por defecto ASOHOFRUCOL.
// ============================================================================

$asNavClaves = array('fnfh', 'asohofrucol');

// 'leyes#manual' -> 'leyes'; '/fnfh/recaudo' -> 'recaudo'; URL externa -> ''
function as_nav_ruta($url) {
	$u = trim(html_entity_decode((string)$url, ENT_QUOTES, 'UTF-8'));
	if ($u === '' || preg_match('#^([a-z][a-z0-9+.-]*:|//)#i', $u)) return '';
	if ($u[0] === '#') return '';
	$u = preg_replace('/[#?].*$/', '', $u);
	$u = trim($u, '/');
	if ($u === '' || strtolower($u) === 'index') return 'home';
	$partes = explode('/', $u);
	return strtolower(end($partes));
}

// Valor guardado en el CMS -> href listo para imprimir (sin escapar)
function as_nav_href($url) {
	$u = trim(html_entity_decode((string)$url, ENT_QUOTES, 'UTF-8'));
	if ($u === '') return '#';
	if (preg_match('#^([a-z][a-z0-9+.-]*:|//|/|\#)#i', $u)) return $u;
	return '/' . $u;
}

// Texto guardado con entidades HTML -> texto seguro para imprimir
function as_nav_txt($t) {
	return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
}

function as_nav_predeterminado() {
	$h = function ($titulo, $url = '', $hijos = array(), $extra = array()) {
		return array_merge(array('id' => 0, 'titulo' => $titulo, 'url' => $url, 'gif' => '', 'gif_alt' => '', 'icono' => '', 'nueva_ventana' => 0, 'hijos' => $hijos), $extra);
	};
	$c = function ($titulo, $url, $gif = '') {
		// G12: GIF de lengua de señas que ya tenía el menú anterior al pasar el mouse
		return array('id' => 0, 'titulo' => $titulo, 'url' => $url, 'nueva_ventana' => 0, 'gif' => $gif, 'gif_alt' => $gif !== '' ? $titulo . ' en lengua de señas' : '');
	};
	$gifLey = array('gif' => '/Ley-de-transparencia.gif', 'gif_alt' => 'Ley de transparencia en lengua de señas');
	$comunidad = array($c('Mujeres', 'mujeres'), $c('Niños', 'ninos'), $c('Coma Sano Viva Sano', 'comasano'), $c('Amigos del Fondo', 'lamigos'));
	$recursos = array($c('Biblioteca', 'biblioteca'), $c('Estadísticas del sector', 'estadisticas-del-sector'));
	$atencion = array($c('Formulario de contacto', 'contacto#donde'), $c('Formulario PQRSD y Felicitaciones', 'contacto#PQRSD'));
	return array(
		'fnfh' => array(
			$h('Inicio', 'home', array(), array('icono' => 'inicio')),
			$h('Información del Fondo', '', array($c('Quiénes somos', 'fnfh', '/FNFH.gif'), $c('Recaudo', 'recaudo', '/Recaudo.gif'), $c('Noticias y eventos', 'noticiasyeventos'), $c('Convocatorias', 'noticiasyeventos#convocatorias'))),
			$h('Programas y proyectos', '', array($c('PNFH', 'pnfh', '/PNFH.gif'), $c('Proyectos', 'proyecto', '/Proyectos.gif'), $c('Somos Agricultura Tropical', 'somos-agricultura-tropical'))),
			$h('Comunidad', '', $comunidad),
			$h('Recursos', '', $recursos),
			$h('Ley de transparencia', '', array($c('Organigrama FNFH', 'leyes#reporte'), $c('Archivos leyes', 'leyes#informacion'), $c('Manual de funciones FNFH', 'leyes#manual')), $gifLey),
			$h('Atención al ciudadano', '', $atencion),
		),
		'asohofrucol' => array(
			$h('Inicio', 'home', array(), array('icono' => 'inicio')),
			$h('Información institucional', '', array($c('Administrador del Fondo', 'quienes-somos', '/Quienes-Somos.gif'), $c('Noticias y eventos', 'noticiasyeventos'), $c('Convocatorias', 'noticiasyeventos#convocatorias'))),
			$h('Comunidad', '', $comunidad),
			$h('Recursos', '', $recursos),
			$h('Ley de transparencia', '', array($c('Archivos leyes', 'leyes#informacion')), $gifLey),
			$h('Atención al ciudadano', '', $atencion),
		),
	);
}

function as_nav_cargar($db, $claves) {
	$menus = array();
	foreach ($claves as $k) $menus[$k] = array();
	$rs = @$db->Execute("SELECT id, entidad, padre_id, titulo, url, gif, gif_alt, icono, nueva_ventana, orden FROM menu_items WHERE estado=1 ORDER BY orden, id");
	if (!$rs) return as_nav_predeterminado();
	$padres = array();
	$hijos = array();
	while (!$rs->EOF) {
		$f = $rs->fields;
		$ent = strtolower(trim($f['entidad']));
		if (isset($menus[$ent])) {
			$item = array(
				'id' => (int)$f['id'], 'titulo' => $f['titulo'], 'url' => trim((string)$f['url']),
				'gif' => trim((string)$f['gif']), 'gif_alt' => (string)$f['gif_alt'], 'icono' => trim((string)$f['icono']),
				'nueva_ventana' => (int)$f['nueva_ventana'], 'hijos' => array(),
			);
			if ($f['padre_id'] === null || $f['padre_id'] === '' || (int)$f['padre_id'] === 0) {
				$padres[$ent][] = $item;
			} else {
				$hijos[(int)$f['padre_id']][] = $item;
			}
		}
		$rs->MoveNext();
	}
	$hay = false;
	foreach ($claves as $k) {
		if (empty($padres[$k])) continue;
		foreach ($padres[$k] as $p) {
			if (isset($hijos[$p['id']])) $p['hijos'] = $hijos[$p['id']];
			// Una categoría sin URL y sin opciones activas no se muestra (comportamiento dinámico)
			if ($p['url'] === '' && empty($p['hijos'])) continue;
			$menus[$k][] = $p;
			$hay = true;
		}
	}
	return $hay ? $menus : as_nav_predeterminado();
}

function as_nav_entidades($db) {
	$ent = array(
		'fnfh' => array('clave' => 'fnfh', 'nombre' => 'FNFH', 'logo1' => '', 'logo1_alt' => 'Fondo Nacional de Fomento Hortifrutícola', 'logo1_url' => '/home?entidad=fnfh', 'logo2' => '', 'logo2_alt' => 'Asohofrucol', 'logo2_url' => '/home?entidad=asohofrucol'),
		'asohofrucol' => array('clave' => 'asohofrucol', 'nombre' => 'ASOHOFRUCOL', 'logo1' => '', 'logo1_alt' => 'Asohofrucol', 'logo1_url' => '/home?entidad=asohofrucol', 'logo2' => '', 'logo2_alt' => 'Fondo Nacional de Fomento Hortifrutícola', 'logo2_url' => '/home?entidad=fnfh'),
	);
	$rs = @$db->Execute("SELECT clave, nombre, logo1, logo1_alt, logo1_url, logo2, logo2_alt, logo2_url FROM menu_entidades WHERE estado=1 ORDER BY orden, id");
	if ($rs) {
		while (!$rs->EOF) {
			$k = strtolower(trim($rs->fields['clave']));
			if (isset($ent[$k])) {
				foreach (array('nombre', 'logo1', 'logo1_alt', 'logo1_url', 'logo2', 'logo2_alt', 'logo2_url') as $campo) {
					$v = trim((string)$rs->fields[$campo]);
					if ($v !== '' || in_array($campo, array('logo1', 'logo2'))) $ent[$k][$campo] = $v;
				}
			}
			$rs->MoveNext();
		}
	}
	return $ent;
}

// ---------------------------------------------------------------- resolución
$asNavMenus = as_nav_cargar($db, $asNavClaves);

// Páginas que solo aparecen en el menú de una entidad -> activan esa entidad
$asNavRutas = array();
foreach ($asNavMenus as $asK => $asItems) {
	foreach ($asItems as $asP) {
		$asR = as_nav_ruta($asP['url']);
		if ($asR !== '') $asNavRutas[$asR][$asK] = 1;
		foreach ($asP['hijos'] as $asH) {
			$asR = as_nav_ruta($asH['url']);
			if ($asR !== '') $asNavRutas[$asR][$asK] = 1;
		}
	}
}
$asNavExclusivas = array();
foreach ($asNavRutas as $asR => $asEnts) {
	if (count($asEnts) === 1) $asNavExclusivas[$asR] = key($asEnts);
}

$asNavPagina = strtolower(CURRENT_PAGE);

// 0. Rutas con barra final o con más de un segmento (/fnfh/, /fnfh/recaudo).
//    (302 mientras se define la estructura final). El sitio enruta solo por el primer segmento y sus recursos usan rutas
//    relativas: sin esto la página carga sin estilos ni scripts.
//    /fnfh/<página> lleva a /<página> en contexto FNFH (interino mientras se
//    valida con Ekon 7 la estructura de URL /fnfh/); el resto, al primer segmento.
$asRuta = (string)strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
if ($asRuta !== '/' && preg_match('#^/([A-Za-z0-9_-]+)(/.*)$#', $asRuta, $asM) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
	$asSegs = array_values(array_filter(explode('/', $asM[2]), 'strlen'));
	$asDestino = '/' . $asM[1];
	if (strtolower($asM[1]) === 'fnfh' && isset($asSegs[0]) && preg_match('/^[A-Za-z0-9_-]+$/', $asSegs[0]) && is_file(dirname(__DIR__) . '/' . $asSegs[0] . '.php')) {
		$asDestino = '/' . $asSegs[0];
		setcookie('as_entidad', 'fnfh', time() + 60 * 60 * 24 * 180, '/');
	}
	$asQsTxt = (string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
	header('Location: ' . $asDestino . ($asQsTxt !== '' ? '?' . $asQsTxt : ''), true, 302);
	exit;
}

// 1. Selector "Estás en:" (?entidad=...)
if (isset($_GET['entidad']) && in_array(strtolower($_GET['entidad']), $asNavClaves, true) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
	$asNuevo = strtolower($_GET['entidad']);
	setcookie('as_entidad', $asNuevo, time() + 60 * 60 * 24 * 180, '/');
	$asQs = $_GET;
	unset($asQs['entidad']);
	$asDestino = strtok($_SERVER['REQUEST_URI'], '?') . (count($asQs) ? '?' . http_build_query($asQs) : '');
	header('Location: ' . $asDestino, true, 302);
	exit;
}

// 2-4. Página exclusiva, cookie o predeterminado
if (isset($asNavExclusivas[$asNavPagina])) {
	$asNavEntidad = $asNavExclusivas[$asNavPagina];
	if (($_COOKIE['as_entidad'] ?? '') !== $asNavEntidad) setcookie('as_entidad', $asNavEntidad, time() + 60 * 60 * 24 * 180, '/');
} elseif (isset($_COOKIE['as_entidad']) && in_array($_COOKIE['as_entidad'], $asNavClaves, true)) {
	$asNavEntidad = $_COOKIE['as_entidad'];
} else {
	$asNavEntidad = 'asohofrucol';
}

$asNavDatosEntidades = as_nav_entidades($db);

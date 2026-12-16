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

// Valor del CMS -> archivo de la página (sin .php). URL externa o ancla -> ''
//   Relativo = nombre de archivo (como está guardado el menú): 'leyes#manual' -> 'leyes', 'fnfh' -> 'fnfh'
//   Absoluto = URL pública: '/fnfh/quienes-somos' -> 'fnfh', '/administrador-fondo' -> 'quienes-somos'
function as_nav_ruta($url) {
	$u = trim(html_entity_decode((string)$url, ENT_QUOTES, 'UTF-8'));
	if ($u === '' || preg_match('#^([a-z][a-z0-9+.-]*:|//)#i', $u)) return '';
	if ($u[0] === '#') return '';
	$u = preg_replace('/[#?].*$/', '', $u);
	// Archivos (/img/x.pdf) y rutas con subcarpetas no son páginas: se dejan como están
	if (strpos($u, '.') !== false) return '';
	if ($u !== '' && $u[0] === '/') {
		$info = as_rutas_analizar($u);
		if ($info['segs'] > ($info['fnfh'] ? 2 : 1)) return '';
		return strtolower($info['pagina']);
	}
	$u = trim($u, '/');
	if ($u === '' || in_array(strtolower($u), array('index', 'home'), true)) return 'home';
	if (strpos($u, '/') !== false) return '';
	return strtolower($u);
}

// Archivo -> URL pública según el contexto (regla general del prefijo /fnfh/).
// Las páginas exclusivas de una entidad siempre usan la URL de esa entidad.
function as_nav_url($pagina, $entidad) {
	global $asNavExclusivas;
	$pagina = strtolower((string)$pagina);
	if (isset($asNavExclusivas[$pagina])) $entidad = $asNavExclusivas[$pagina];
	if ($pagina === 'home' || $pagina === '') return $entidad === 'fnfh' ? '/fnfh' : '/';
	$slug = array_search($pagina, as_rutas_alias($entidad), true);
	if ($slug === false) $slug = $pagina;
	return ($entidad === 'fnfh' ? '/fnfh/' : '/') . $slug;
}

// Valor guardado en el CMS -> href listo para imprimir (sin escapar), en el contexto activo
function as_nav_href($url, $entidad = null) {
	global $asNavEntidad;
	$u = trim(html_entity_decode((string)$url, ENT_QUOTES, 'UTF-8'));
	if ($u === '') return '#';
	if (preg_match('#^([a-z][a-z0-9+.-]*:|//|\#)#i', $u)) return $u;
	$pagina = as_nav_ruta($u);
	if ($pagina === '') return $u[0] === '/' ? $u : '/' . $u;
	$resto = preg_match('/[#?].*$/', $u, $m) ? $m[0] : '';
	return as_nav_url($pagina, $entidad !== null ? $entidad : (isset($asNavEntidad) ? $asNavEntidad : 'asohofrucol')) . $resto;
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
			$h('Información del Fondo', '', array($c('Quiénes somos', 'fnfh', '/FNFH.gif'), $c('Recaudo', 'recaudo', '/Recaudo.gif'), $c('Noticias y eventos', 'noticiasyeventos'), $c('Convocatorias', 'convocatorias'))),
			$h('Programas y proyectos', '', array($c('PNFH', 'pnfh', '/PNFH.gif'), $c('Proyectos', 'proyecto', '/Proyectos.gif'), $c('Somos Agricultura Tropical', 'somos-agricultura-tropical'))),
			$h('Comunidad', '', $comunidad),
			$h('Recursos', '', $recursos),
			$h('Ley de transparencia', '', array($c('Organigrama FNFH', 'leyes#reporte'), $c('Archivos leyes', 'leyes#informacion'), $c('Manual de funciones FNFH', 'leyes#manual')), $gifLey),
			$h('Atención al ciudadano', '', $atencion),
		),
		'asohofrucol' => array(
			$h('Inicio', 'home', array(), array('icono' => 'inicio')),
			$h('Información institucional', '', array($c('Administrador del Fondo', 'quienes-somos', '/Quienes-Somos.gif'), $c('Noticias y eventos', 'noticiasyeventos'), $c('Convocatorias', 'convocatorias'))),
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
		'fnfh' => array('clave' => 'fnfh', 'nombre' => 'FNFH', 'logo1' => '', 'logo1_alt' => 'Fondo Nacional de Fomento Hortifrutícola', 'logo1_url' => '/fnfh', 'logo2' => '', 'logo2_alt' => 'Asohofrucol', 'logo2_url' => '/?entidad=asohofrucol'),
		'asohofrucol' => array('clave' => 'asohofrucol', 'nombre' => 'ASOHOFRUCOL', 'logo1' => '', 'logo1_alt' => 'Asohofrucol', 'logo1_url' => '/?entidad=asohofrucol', 'logo2' => '', 'logo2_alt' => 'Fondo Nacional de Fomento Hortifrutícola', 'logo2_url' => '/fnfh'),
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

// Quiénes somos del Fondo y Administrador del Fondo tienen URL fija por entidad
$asNavExclusivas['fnfh'] = 'fnfh';
$asNavExclusivas['quienes-somos'] = 'asohofrucol';

$asNavPagina = strtolower(CURRENT_PAGE);

// ---------------------------------------------------------------- URLs /fnfh/ (aprobadas por Ekon 7, 14 dic)
// Ver inc/as-rutas.php. El contexto sale de la URL: /fnfh/... = FNFH; sin prefijo = ASOHOFRUCOL,
// salvo páginas compartidas visitadas con la cookie de FNFH (se mantiene el contexto al navegar).
$asRuta = (string)strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$asRutaInfo = as_rutas_analizar($asRuta);
$asQsTxt = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_QUERY);
$asEsGet = in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', array('GET', 'HEAD'), true);
$asExiste = $asNavPagina === 'home' || (preg_match('/^[a-z0-9_-]+$/i', $asNavPagina) && is_file(dirname(__DIR__) . '/' . $asNavPagina . '.php'));
$asCookie = (isset($_COOKIE['as_entidad']) && in_array($_COOKIE['as_entidad'], $asNavClaves, true)) ? $_COOKIE['as_entidad'] : '';

function as_nav_redirigir($destino, $qs, $codigo) {
	header('Location: ' . $destino . ($qs !== '' ? '?' . $qs : ''), true, $codigo);
	exit;
}

// 1. Selector "Estás en:" (?entidad=...): misma página en el otro contexto, o su inicio si es exclusiva
if (isset($_GET['entidad']) && in_array(strtolower($_GET['entidad']), $asNavClaves, true) && $asEsGet) {
	$asNuevo = strtolower($_GET['entidad']);
	setcookie('as_entidad', $asNuevo, time() + 60 * 60 * 24 * 180, '/');
	$asQs = $_GET;
	unset($asQs['entidad']);
	if (!$asExiste || (isset($asNavExclusivas[$asNavPagina]) && $asNavExclusivas[$asNavPagina] !== $asNuevo)) {
		$asDestino = as_nav_url('home', $asNuevo);
		$asQs = array();
	} else {
		$asDestino = as_nav_url($asNavPagina, $asNuevo);
	}
	as_nav_redirigir($asDestino, http_build_query($asQs), 302);
}

// 2. Contexto activo
if (isset($asNavExclusivas[$asNavPagina])) {
	$asNavEntidad = $asNavExclusivas[$asNavPagina];
} elseif ($asRutaInfo['fnfh']) {
	$asNavEntidad = 'fnfh';
} elseif ($asNavPagina === 'home' || $asCookie === '') {
	// asohofrucol.com.co/ es la entrada de ASOHOFRUCOL
	$asNavEntidad = 'asohofrucol';
} else {
	$asNavEntidad = $asCookie;
}

// 3. URL definitiva de la página. URL vieja (/recaudo, /quienes-somos, /fnfh/recaudo/) -> 301;
//    página compartida sin prefijo con la cookie de FNFH -> 302 a /fnfh/<página>.
if ($asEsGet && $asExiste) {
	$asCanonica = as_nav_url($asNavPagina, $asNavEntidad);
	if (strcasecmp($asRuta, $asCanonica) !== 0) {
		$asPorCookie = !isset($asNavExclusivas[$asNavPagina]) && !$asRutaInfo['fnfh'] && $asNavEntidad === 'fnfh';
		as_nav_redirigir($asCanonica, $asQsTxt, $asPorCookie ? 302 : 301);
	}
} elseif ($asEsGet && $asRutaInfo['segs'] > ($asRutaInfo['fnfh'] ? 2 : 1)) {
	// Página inexistente con subcarpetas: al primer segmento (los recursos usan rutas relativas)
	as_nav_redirigir($asRutaInfo['fnfh'] ? '/fnfh' : '/' . strtok(ltrim($asRuta, '/'), '/'), $asQsTxt, 302);
}
if ($asCookie !== $asNavEntidad) setcookie('as_entidad', $asNavEntidad, time() + 60 * 60 * 24 * 180, '/');

// Para <head>: <base href="/"> en URLs con subcarpeta y canonical (las compartidas apuntan a la URL sin prefijo)
$asNavBase = $asRutaInfo['segs'] > 1;
$asNavCanonica = $asExiste ? as_nav_url($asNavPagina, 'asohofrucol') : '';
if ($asNavPagina === 'home') $asNavCanonica = as_nav_url('home', $asNavEntidad);

$asNavDatosEntidades = as_nav_entidades($db);

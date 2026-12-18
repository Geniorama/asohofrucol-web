<?php
// ============================================================================
// A·AS-7 · Datos del footer administrable (G09, G10).
// Tablas footer_items y footer_datos (sql/2026-12-footer.sql), administradas en
// Admin > Footer del sitio. Si las tablas aún no existen se usa la carga inicial
// de este archivo (la misma del script SQL).
// Requiere inc/as-navegacion.php (as_nav_txt, as_nav_href).
// ============================================================================

$asFtrSecciones = array('info', 'transparencia', 'redes', 'plataformas', 'logos', 'legal');

function as_ftr_predeterminado() {
	$i = function ($entidad, $seccion, $titulo, $url, $nv = 0, $icono = '', $imagen = '') {
		return array('entidad' => $entidad, 'seccion' => $seccion, 'titulo' => $titulo, 'url' => $url, 'icono' => $icono, 'imagen' => $imagen, 'nueva_ventana' => $nv);
	};
	$items = array();
	foreach (array('fnfh', 'asohofrucol') as $e) {
		$items[] = $i($e, 'info', 'Trabaje con Nosotros', 'https://sigpropre.asohofrucol.com.co/login', 1);
		$items[] = $i($e, 'info', 'Convocatorias', 'convocatorias');
		$items[] = $i($e, 'info', 'Certificados', 'http://sigeca.asohofrucol.com.co:9020/Certificados/GenerarCertificados.aspx', 1);
		$items[] = $i($e, 'info', 'Contabilidad', 'contabilidad');
		$items[] = $i($e, 'transparencia', 'Ley de Transparencia', 'leyes');
		$items[] = $i($e, 'transparencia', 'Contáctenos', 'contacto#donde');
		$items[] = $i($e, 'transparencia', 'PQRSD y Felicitaciones', 'contacto#PQRSD');
	}
	$t = 'todas';
	$items[] = $i($t, 'redes', 'facebook.com/Asohofrucol/', 'https://www.facebook.com/Asohofrucol/', 1, 'facebook');
	$items[] = $i($t, 'redes', '@Asohofrucol', 'https://www.instagram.com/asohofrucol/', 1, 'instagram');
	$items[] = $i($t, 'redes', '@AsohofrucolFNFH', 'https://www.youtube.com/@asohofrucolfnfh', 1, 'youtube');
	$items[] = $i($t, 'redes', '@Asohofrucol', 'https://twitter.com/asohofrucol', 1, 'x');
	$items[] = $i($t, 'redes', '@asohofrucol', 'https://www.tiktok.com/@asohofrucol', 1, 'tiktok');
	$items[] = $i($t, 'redes', 'FNFH / Asohofrucol', 'https://whatsapp.com/channel/0029Vb2Y3Zq90x2wfYC7YQ1L', 1, 'whatsapp');
	$items[] = $i($t, 'plataformas', 'SIG', 'https://asohofrucol2.sharepoint.com/sites/SIG', 1);
	$items[] = $i($t, 'plataformas', 'SEVENET', 'http://sevenet.asohofrucol.com.co:81/docusevenet/inicio/index.php', 1);
	$items[] = $i($t, 'plataformas', 'SIGECA 2024', 'http://sigeca.asohofrucol.com.co:9091/', 1);
	$items[] = $i($t, 'plataformas', 'SIGPRO', 'https://sigpropre.asohofrucol.com.co/login', 1);
	$items[] = $i($t, 'plataformas', 'RECAUDONET', 'https://recaudonet.asohofrucol.com.co', 1);
	$items[] = $i($t, 'plataformas', 'RECAUDADORES WEB', 'https://recaudonet.asohofrucol.com.co:8181/Account/Logon.aspx', 1);
	$items[] = $i($t, 'logos', 'Coma sano, viva sano 7x7', 'comasano', 0, '', '/assets/img/logoF3.png');
	$items[] = $i($t, 'logos', 'Los Amigos', 'lamigos', 0, '', '/assets/img/logoF4.png');
	$items[] = $i($t, 'legal', 'Mapa del sitio', 'mapadelsitio');
	$items[] = $i($t, 'legal', 'Política de protección de datos', '/img/configuracionesFiles/8POLÍTICA_DE_PROTECCIÓN_DE_DATOS.pdf', 1);
	$items[] = $i($t, 'legal', 'Términos de uso del sitio web', '/img/configuracionesFiles/9TÉRMINOS DE USO DEL SITIO WEB.pdf', 1);
	$items[] = $i($t, 'legal', 'Condiciones de uso', '/Politicas', 1);
	$items[] = $i($t, 'legal', 'Política manejo de información confidencial', '/img/archivosGeneralesFiles/3288POLITICA MANEJO DE INFORMACION CONFIDENCIAL.pdf', 1);
	return $items;
}

function as_ftr_datos_predeterminados() {
	return array(
		'titulo_info' => 'Información Institucional',
		'titulo_transparencia' => 'Transparencia y Atención al ciudadano',
		'titulo_contacto' => 'Contacto',
		'titulo_redes' => 'Síganos en',
		'titulo_plataformas' => 'Plataformas:',
		'correo' => 'contactenos@asohofrucol.com.co',
		'telefono' => 'Conmutador: (+57) 601 745 62 28',
		'horario_titulo' => 'Horario de Atención:',
		'horario' => "Lunes a Viernes 8:00 am a 12:30 pm\ny de 1:30 pm a 4:00 pm",
		'direccion' => 'Cra 10 No. 19-45 Piso 9 Bogotá, Colombia',
		'notificaciones_titulo' => 'Notificaciones Judiciales:',
		'notificaciones_correo' => 'presidencia@asohofrucol.com.co',
		'copyright' => '© 2020 ASOHOFRUCOL, Todos los derechos reservados',
		'creditos_texto' => 'Diseño y programación Ekon7.com',
		'creditos_url' => 'http://www.ekon7.com/',
	);
}

// Devuelve array('items' => [seccion => [...]], 'datos' => [...]) para la entidad activa
function as_ftr_cargar($db, $entidad, $secciones) {
	$crudos = null;
	$rs = @$db->Execute("SELECT entidad, seccion, titulo, url, icono, imagen, nueva_ventana FROM footer_items WHERE estado=1 ORDER BY seccion, orden, id");
	if ($rs) {
		$crudos = array();
		while (!$rs->EOF) { $crudos[] = $rs->fields; $rs->MoveNext(); }
	}
	if ($crudos === null) $crudos = as_ftr_predeterminado();
	$items = array_fill_keys($secciones, array());
	foreach ($crudos as $f) {
		$sec = strtolower(trim((string)$f['seccion']));
		$ent = strtolower(trim((string)$f['entidad']));
		if (!isset($items[$sec]) || ($ent !== 'todas' && $ent !== $entidad)) continue;
		$items[$sec][] = array(
			'titulo' => (string)$f['titulo'], 'url' => trim((string)$f['url']),
			'icono' => strtolower(trim((string)$f['icono'])), 'imagen' => trim((string)$f['imagen']),
			'nueva_ventana' => (int)$f['nueva_ventana'],
		);
	}
	$datos = as_ftr_datos_predeterminados();
	$rs = @$db->Execute("SELECT clave, valor FROM footer_datos");
	if ($rs) {
		while (!$rs->EOF) {
			$k = trim((string)$rs->fields['clave']);
			if (array_key_exists($k, $datos)) $datos[$k] = html_entity_decode((string)$rs->fields['valor'], ENT_QUOTES, 'UTF-8');
			$rs->MoveNext();
		}
	}
	return array('items' => $items, 'datos' => $datos);
}

// Íconos de redes (SVG en línea, color actual)
function as_ftr_icono_red($clave) {
	$p = array(
		'facebook'  => '<path d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21z" fill="currentColor"/>',
		'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="17.3" cy="6.7" r="1.1" fill="currentColor"/>',
		'youtube'   => '<rect x="2.8" y="5.5" width="18.4" height="13" rx="3.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M10 9.2v5.6l4.8-2.8z" fill="currentColor"/>',
		'x'         => '<path d="M4 4h4.6l4 5.6L17.4 4H20l-6.2 7.3L20.5 20h-4.6l-4.3-6-5.1 6H4l6.4-7.4z" fill="currentColor"/>',
		'tiktok'    => '<path d="M14 3.5v10.8a3.4 3.4 0 1 1-3-3.4V8a6.2 6.2 0 1 0 5.8 6.2V8.7a7 7 0 0 0 3.7 1.1V7a4.2 4.2 0 0 1-3.7-3.5z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>',
		'whatsapp'  => '<path d="M12 3.2a8.8 8.8 0 0 0-7.6 13.2L3.3 20.7l4.4-1.1A8.8 8.8 0 1 0 12 3.2z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M9 8.3c.2-.4.4-.4.7-.4h.5c.2 0 .4 0 .5.4l.7 1.6c.1.2 0 .4-.1.6l-.5.6c-.1.1-.2.3 0 .5.7 1.2 1.7 2.1 2.9 2.7.2.1.4.1.5-.1l.6-.7c.2-.2.4-.2.6-.1l1.6.8c.2.1.3.2.3.4 0 .5-.2 1.2-.7 1.5-.6.4-1.6.6-3.3-.1a9.6 9.6 0 0 1-4.6-4.4c-.6-1.2-.4-2.3 0-2.9z" fill="currentColor"/>',
		'enlace'    => '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3A4 4 0 0 0 11 18.7l1-1" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>',
	);
	$k = isset($p[$clave]) ? $clave : 'enlace';
	return '<svg class="as-ftr__ico" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $p[$k] . '</svg>';
}

// Atributos de un enlace (href, pestaña nueva)
function as_ftr_attrs($it) {
	$href = as_nav_href($it['url']);
		// A·AS-7: encode path so IIS doesn't 403 on spaces/accents in PDF filenames
		if (strpos($href, ' ') !== false || preg_match('/[áéíóúÁÉÍÓÚñÑ]/', $href)) {
			$parts = parse_url($href);
			$path = isset($parts['path']) ? implode('/', array_map('rawurlencode', explode('/', $parts['path']))) : $href;
			$href = (isset($parts['scheme']) ? $parts['scheme'].'://'.$parts['host'] : '') . $path . (isset($parts['query']) ? '?'.$parts['query'] : '');
		}
		$a = ' href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '"';
	if (!empty($it['nueva_ventana'])) $a .= ' target="_blank" rel="noopener"';
	return $a;
}
function as_ftr_nueva($it) {
	return !empty($it['nueva_ventana']) ? '<span class="as-sr"> (abre en una pestaña nueva)</span>' : '';
}

$asFtr = as_ftr_cargar($db, isset($asNavEntidad) ? $asNavEntidad : 'asohofrucol', $asFtrSecciones);

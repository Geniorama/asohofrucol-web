<?php
// ============================================================================
// Bloques de contenido reutilizables (G13 Convocatorias; base para G14 Proyectos).
// Tipos: texto | imagen | pdf | formularios | tabla.
// Cada bloque es un arreglo con: tipo, titulo, contenido (HTML del editor),
// archivo, alt, datos (JSON) y actualizacion.
// ============================================================================

if (!function_exists('as_blq_txt')) {

// Texto plano guardado con entidades HTML -> texto escapado para imprimir
function as_blq_txt($t) {
	return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
}

// HTML del editor (CKEditor). Ya se limpia al guardar; aquí se vuelve a quitar
// lo peligroso por si hay datos viejos o cargados a mano.
function as_blq_html($html) {
	$html = (string)$html;
	$html = preg_replace('#<(script|style|iframe|object|embed|form|input|button|textarea|select)\b[^>]*>.*?</\1\s*>#is', '', $html);
	$html = preg_replace('#<(script|style|iframe|object|embed|form|input|button|textarea|select|link|meta|base)\b[^>]*/?>#is', '', $html);
	$html = preg_replace('#\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)#i', '', $html);
	$html = preg_replace('#(href|src)\s*=\s*(["\']?)\s*(javascript|vbscript|data):#i', '$1=$2#', $html);
	return $html;
}

function as_blq_url($u) {
	$u = trim(html_entity_decode((string)$u, ENT_QUOTES, 'UTF-8'));
	if ($u === '' || preg_match('#^\s*(javascript|vbscript|data):#i', $u)) return '';
	return $u;
}

function as_blq_json($v) {
	$v = html_entity_decode((string)$v, ENT_QUOTES, 'UTF-8');
	$d = json_decode($v, true);
	return is_array($d) ? $d : array();
}

function as_blq_es_externo($u) {
	return (bool)preg_match('#^(https?:)?//#i', $u);
}

// Íconos SVG simples (sin depender de Font Awesome)
function as_blq_ico($k) {
	$i = array(
		'flecha'  => '<svg class="as-blq-ico" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 10h13M11 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'externo' => '<svg class="as-blq-ico" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M6 14L14 6M7 6h7v7" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'pdf'     => '<svg viewBox="0 0 40 40" aria-hidden="true" focusable="false"><path d="M11 5h13l7 7v21a2 2 0 0 1-2 2H11a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/><path d="M24 5v7h7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/><path d="M15 27c3-1 7-6 6-9-.6-1.8-2.6-.8-2 1.5.8 3.2 4.4 6.6 6.5 6.3 1.6-.3 1-2-1.5-1.8-3 .2-6.5 2-9 3z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>',
		'doc'     => '<svg viewBox="0 0 40 40" aria-hidden="true" focusable="false"><path d="M11 5h13l7 7v21a2 2 0 0 1-2 2H11a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/><path d="M24 5v7h7M15 21h10M15 26h7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
	);
	return isset($i[$k]) ? $i[$k] : '';
}

// URL absoluta del sitio para visores externos (Google Docs Viewer en celular)
function as_blq_abs_url($u) {
	$u = as_blq_url($u);
	if ($u === '') return '';
	if (preg_match('#^https?://#i', $u)) return $u;
	$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
	if ($host === '') return $u;
	$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
	if ($u[0] !== '/') $u = '/' . $u;
	return $scheme . '://' . $host . $u;
}

// Pinta un bloque. Devuelve '' si el bloque no tiene contenido (no deja espacios vacíos).
function as_blq_render($b) {
	$tipo = isset($b['tipo']) ? trim($b['tipo']) : '';
	$titulo = trim(html_entity_decode((string)(isset($b['titulo']) ? $b['titulo'] : ''), ENT_QUOTES, 'UTF-8'));
	$h = $titulo !== '' ? '<h2 class="as-blq__titulo">' . htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') . '</h2>' : '';
	$cont = trim(as_blq_html(isset($b['contenido']) ? $b['contenido'] : ''));
	$hayCont = trim(strip_tags($cont, '<img><table>')) !== '';
	$archivo = as_blq_url(isset($b['archivo']) ? $b['archivo'] : '');
	$o = '';
	switch ($tipo) {
		case 'texto':
			if (!$hayCont && $titulo === '') return '';
			$o = $h . ($hayCont ? '<div class="as-blq__texto">' . $cont . '</div>' : '');
			break;
		case 'tabla':
			if (!$hayCont) return '';
			$o = $h . '<div class="as-blq__tabla" tabindex="0" role="region" aria-label="' . htmlspecialchars($titulo !== '' ? $titulo : 'Tabla', ENT_QUOTES, 'UTF-8') . ' (desplazable)">' . $cont . '</div>';
			break;
		case 'imagen':
			if ($archivo === '') return '';
			$alt = as_blq_txt(isset($b['alt']) ? $b['alt'] : '');
			$o = '<figure class="as-blq__figura"><img src="' . htmlspecialchars($archivo, ENT_QUOTES, 'UTF-8') . '" alt="' . $alt . '" loading="lazy">'
				. ($titulo !== '' ? '<figcaption>' . htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') . '</figcaption>' : '') . '</figure>';
			break;
		case 'pdf':
			if ($archivo === '') return '';
			$nombre = $titulo !== '' ? $titulo : 'Documento';
			$u = htmlspecialchars($archivo, ENT_QUOTES, 'UTF-8');
			$abs = as_blq_abs_url($archivo);
			// Escritorio: <object>. Celular: iframe con Google Docs Viewer (muchos móviles no renderizan object/pdf).
			$gview = $abs !== '' ? 'https://docs.google.com/gview?embedded=1&url=' . rawurlencode($abs) : '';
			$o = ($hayCont ? '<div class="as-blq__texto">' . $cont . '</div>' : '')
				. '<div class="as-blq__pdf">'
				. '<object class="as-blq__pdf-object" data="' . $u . '#view=FitH" type="application/pdf" aria-label="' . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') . '">'
				. ($gview !== '' ? '<iframe class="as-blq__pdf-iframe" src="' . htmlspecialchars($gview, ENT_QUOTES, 'UTF-8') . '" title="' . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') . '" loading="lazy"></iframe>' : '')
				. '<p class="as-blq__pdf-alt">Su navegador no puede mostrar el documento aquí.</p></object></div>'
				. '<p class="as-blq__pdf-enlace"><a href="' . $u . '" target="_blank" rel="noopener">' . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') . ' (PDF)<span class="as-sr"> (abre en una pestaña nueva)</span> ' . as_blq_ico('externo') . '</a></p>';
			break;
		case 'formularios':
			$f = array();
			foreach (as_blq_json(isset($b['datos']) ? $b['datos'] : '') as $it) {
				$n = trim((string)(isset($it['nombre']) ? $it['nombre'] : ''));
				$u = as_blq_url(isset($it['url']) ? $it['url'] : '');
				if ($n === '' || $u === '') continue;
				$f[] = '<li class="as-blq__form"><p class="as-blq__form-nombre">' . htmlspecialchars($n, ENT_QUOTES, 'UTF-8') . '</p>'
					. (!empty($it['plataforma']) ? '<p class="as-blq__form-plat">' . htmlspecialchars($it['plataforma'], ENT_QUOTES, 'UTF-8') . '</p>' : '')
					. '<a class="as-blq__btn" href="' . htmlspecialchars($u, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener">Diligenciar formulario<span class="as-sr">: ' . htmlspecialchars($n, ENT_QUOTES, 'UTF-8') . ' (abre en una pestaña nueva)</span> ' . as_blq_ico('externo') . '</a></li>';
			}
			if (!$f) return '';
			$o = $h . ($hayCont ? '<div class="as-blq__texto">' . $cont . '</div>' : '') . '<ul class="as-blq__forms">' . implode('', $f) . '</ul>';
			break;
		default:
			return '';
	}
	return '<section class="as-blq as-blq--' . $tipo . '">' . $o . '</section>';
}

}

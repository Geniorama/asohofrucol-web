<?php
// ============================================================================
// A·AS-8 · G13 · Convocatorias: carga de datos, estado y utilidades comunes
// para convocatorias.php (repositorio) y convocatoria.php (detalle).
// Tablas: sql/2026-12-convocatorias.sql. Si no existen, la página muestra solo
// las convocatorias históricas (noticias con tipo=2).
// ============================================================================
include_once(__DIR__ . '/as-bloques.php');

if (!function_exists('as_conv_estado')) {

function as_conv_fecha_larga($f) {
	static $asConvMeses = array(1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre');
	$t = strtotime((string)$f);
	if (!$t) return '';
	return (int)date('j', $t) . ' de ' . $asConvMeses[(int)date('n', $t)] . ' de ' . date('Y', $t);
}

// Vigente / Cerrada. Manual si se fijó en el CMS; si no, según la fecha de
// cierre (o la prórroga, que la reemplaza). Sin fecha de cierre = Vigente.
function as_conv_estado($c, $ahora = null) {
	$m = strtolower(trim((string)(isset($c['estado_manual']) ? $c['estado_manual'] : 'auto')));
	if ($m === 'vigente' || $m === 'cerrada') return $m;
	$cierre = trim((string)(isset($c['prorroga']) ? $c['prorroga'] : ''));
	if ($cierre === '') $cierre = trim((string)(isset($c['fecha_cierre']) ? $c['fecha_cierre'] : ''));
	if ($cierre === '') return 'vigente';
	$t = strtotime($cierre);
	if (!$t) return 'vigente';
	// Una fecha sin hora cierra al final del día
	if (preg_match('/^\d{4}-\d{2}-\d{2}( 00:00(:00(\.0+)?)?)?$/', $cierre)) $t += 86399;
	return ($ahora === null ? time() : $ahora) <= $t ? 'vigente' : 'cerrada';
}

// Noticia-convocatoria publicada en los últimos 30 días
function as_conv_noticia_reciente($fecha, $ahora = null) {
	$t = strtotime((string)$fecha);
	return $t && $t >= ($ahora === null ? time() : $ahora) - 30 * 86400;
}

// Fecha y hora legibles: "15 de diciembre de 2026, 5:00 p. m." (sin hora si es 00:00)
function as_conv_fecha_hora($f) {
	$t = strtotime((string)$f);
	if (!$t) return '';
	$s = as_conv_fecha_larga($f);
	if (date('H:i', $t) !== '00:00') $s .= ', ' . date('g:i', $t) . (date('G', $t) < 12 ? ' a. m.' : ' p. m.');
	return $s;
}

// Campos que se muestran: los del CMS + fecha de cierre / prórroga automáticas
// (salvo que el CMS ya tenga un campo de cierre escrito a mano).
function as_conv_campos($c) {
	$campos = array();
	$hayCierre = false;
	foreach (as_blq_json(isset($c['campos']) ? $c['campos'] : '') as $cp) {
		$et = trim((string)(isset($cp['etiqueta']) ? $cp['etiqueta'] : ''));
		$va = trim((string)(isset($cp['valor']) ? $cp['valor'] : ''));
		if ($et === '' || $va === '') continue;
		if (strpos(as_conv_norm($et), 'cierre') !== false) $hayCierre = true;
		$campos[] = array('etiqueta' => $et, 'valor' => $va);
	}
	if (!$hayCierre) {
		$cierre = as_conv_fecha_hora(isset($c['fecha_cierre']) ? $c['fecha_cierre'] : '');
		$pro = as_conv_fecha_hora(isset($c['prorroga']) ? $c['prorroga'] : '');
		if ($cierre !== '') $campos[] = array('etiqueta' => 'Fecha de cierre', 'valor' => $cierre);
		if ($pro !== '') $campos[] = array('etiqueta' => 'Prórroga hasta', 'valor' => $pro);
	}
	return $campos;
}

function as_conv_tipos($db) {
	$t = array();
	$rs = @$db->Execute("SELECT id, nombre FROM convocatoria_tipos WHERE estado=1 ORDER BY orden, nombre");
	while ($rs && !$rs->EOF) { $t[(int)$rs->fields['id']] = html_entity_decode((string)$rs->fields['nombre'], ENT_QUOTES, 'UTF-8'); $rs->MoveNext(); }
	return $t;
}

// Nombres de los PDF marcados como actualización, por convocatoria
function as_conv_actualizaciones($db, $ids) {
	$s = array();
	$ids = array_filter(array_map('intval', (array)$ids));
	if (!$ids) return $s;
	$rs = @$db->Execute("SELECT convocatoria_id, titulo FROM convocatoria_bloques WHERE estado=1 AND actualizacion=1 AND convocatoria_id IN (" . implode(',', $ids) . ") ORDER BY convocatoria_id, orden, id");
	while ($rs && !$rs->EOF) {
		$n = trim(html_entity_decode((string)$rs->fields['titulo'], ENT_QUOTES, 'UTF-8'));
		if ($n !== '') $s[(int)$rs->fields['convocatoria_id']][] = $n;
		$rs->MoveNext();
	}
	return $s;
}

// Todas las convocatorias publicadas + las históricas, ya normalizadas
function as_conv_todas($db) {
	$tipos = as_conv_tipos($db);
	$lista = array();
	$rs = @$db->Execute("SELECT * FROM convocatorias WHERE publicado=1");
	$ids = array();
	while ($rs && !$rs->EOF) {
		$c = $rs->fields;
		$id = (int)$c['id'];
		$ids[] = $id;
		$lista[] = array(
			'clave' => 'c' . $id,
			'id' => $id,
			'historica' => false,
			'numero' => trim(html_entity_decode((string)$c['numero'], ENT_QUOTES, 'UTF-8')),
			'titulo' => trim(html_entity_decode((string)$c['titulo'], ENT_QUOTES, 'UTF-8')),
			'descripcion' => trim(html_entity_decode((string)$c['descripcion'], ENT_QUOTES, 'UTF-8')),
			'tipo_id' => (int)$c['tipo_id'],
			'tipo' => isset($tipos[(int)$c['tipo_id']]) ? $tipos[(int)$c['tipo_id']] : '',
			'fecha' => (string)$c['fecha'],
			'estado' => as_conv_estado($c),
			'campos' => as_conv_campos($c),
			'destino' => trim((string)$c['destino']) === 'pdf' && as_blq_url($c['pdf_url']) !== '' ? 'pdf' : 'detalle',
			'pdf_url' => as_blq_url($c['pdf_url']),
			'url' => '/convocatoria?id=' . $id,
			'actualizaciones' => array(),
		);
		$rs->MoveNext();
	}
	$act = as_conv_actualizaciones($db, $ids);
	foreach ($lista as $k => $c) if (isset($act[$c['id']])) $lista[$k]['actualizaciones'] = $act[$c['id']];

	// Convocatorias publicadas como noticias (tipo=2). No tienen fecha de cierre:
	// las recientes van sin estado, porque pueden seguir abiertas; las demás, Cerradas.
	$rs = @$db->Execute("SELECT id, titulo, fecha FROM noticias WHERE estado=1 AND tipo=2");
	while ($rs && !$rs->EOF) {
		$reciente = as_conv_noticia_reciente($rs->fields['fecha']);
		$lista[] = array(
			'clave' => 'h' . (int)$rs->fields['id'],
			'id' => (int)$rs->fields['id'],
			'historica' => true,
			'numero' => '',
			'titulo' => trim(html_entity_decode(strip_tags((string)$rs->fields['titulo']), ENT_QUOTES, 'UTF-8')),
			'descripcion' => '',
			'tipo_id' => 0,
			'tipo' => $reciente ? '' : 'Histórica',
			'fecha' => (string)$rs->fields['fecha'],
			'estado' => $reciente ? '' : 'cerrada',
			'campos' => array(),
			'destino' => 'detalle',
			'pdf_url' => '',
			'url' => '/noticia?id=' . (int)$rs->fields['id'],
			'actualizaciones' => array(),
		);
		$rs->MoveNext();
	}
	usort($lista, function ($a, $b) {
		$x = strcmp(substr($b['fecha'], 0, 10), substr($a['fecha'], 0, 10));
		if ($x !== 0) return $x;
		if ($a['historica'] !== $b['historica']) return $a['historica'] ? 1 : -1;
		return $b['id'] - $a['id'];
	});
	return $lista;
}

function as_conv_titulo_completo($c) {
	return ($c['numero'] !== '' ? 'Convocatoria ' . $c['numero'] . ' – ' : '') . $c['titulo'];
}

function as_conv_datos($db) {
	$d = array('descripcion' => '', 'banner' => '', 'banner_alt' => '');
	$rs = @$db->Execute("SELECT clave, valor FROM convocatorias_datos");
	while ($rs && !$rs->EOF) { $d[trim($rs->fields['clave'])] = html_entity_decode((string)$rs->fields['valor'], ENT_QUOTES, 'UTF-8'); $rs->MoveNext(); }
	return $d;
}

// Minúsculas sin tildes, para el buscador
function as_conv_norm($t) {
	$t = function_exists('mb_strtolower') ? mb_strtolower((string)$t, 'UTF-8') : strtolower((string)$t);
	return strtr($t, array('á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n'));
}

}

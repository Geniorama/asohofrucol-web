<?php
// ============================================================================
// A·AS-13 · AD01 · Memorias de eventos: utilidades y componente de la Biblioteca.
// Tabla: sql/2026-12-memorias-eventos.sql. Si no existe, el componente no se
// muestra y la página sigue igual.
// ============================================================================

if (!function_exists('as_mem_youtube_id')) {

// Id de 11 caracteres de un enlace de YouTube (watch, youtu.be, embed, shorts, live) o ''
function as_mem_youtube_id($u) {
	$u = trim(html_entity_decode((string)$u, ENT_QUOTES, 'UTF-8'));
	if ($u === '') return '';
	if (preg_match('/^[A-Za-z0-9_-]{11}$/', $u)) return $u;
	if (preg_match('#(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})#i', $u, $m)) return $m[1];
	return '';
}

// Ids de YouTube de un campo con uno o varios enlaces (uno por línea)
function as_mem_videos($v) {
	$ids = array();
	foreach (preg_split('/[\r\n]+/', html_entity_decode((string)$v, ENT_QUOTES, 'UTF-8')) as $l) {
		$id = as_mem_youtube_id($l);
		if ($id !== '' && !in_array($id, $ids, true)) $ids[] = $id;
	}
	return $ids;
}

function as_mem_t($t) {
	return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
}

// Enlace seguro: http(s), mailto, tel o ruta del sitio; cualquier otro esquema devuelve ''
function as_mem_url($u) {
	$u = trim(preg_replace('/[\x00-\x1F\x7F]+/', '', html_entity_decode((string)$u, ENT_QUOTES, 'UTF-8')));
	if ($u === '') return '';
	if (preg_match('/^www\./i', $u)) return 'https://' . $u;
	if (preg_match('/^([^\/?#]*):/', $u, $m) && !in_array(strtolower($m[1]), array('http', 'https', 'mailto', 'tel'), true)) return '';
	return $u;
}

// Texto con formato mínimo: solo negrilla, cursiva, enlaces y saltos de línea.
// Reconstruye el HTML desde cero: el texto se escapa y ningún atributo pasa tal cual.
function as_mem_html($v) {
	$v = preg_replace('#<(script|style|title|head)\b[^>]*>.*?</\1\s*>#is', '', (string)$v);
	$v = preg_replace('/<!--.*?-->/s', '', $v);
	$v = preg_replace('/\s+/u', ' ', str_replace(array("\xC2\xA0", '&nbsp;'), ' ', $v));
	$sale = '';
	$abiertas = array();
	foreach (preg_split('#(</?[a-zA-Z][^>]*>)#', (string)$v, -1, PREG_SPLIT_DELIM_CAPTURE) as $parte) {
		if (!preg_match('#^<(/?)([a-zA-Z][a-zA-Z0-9]*)([^>]*)>$#', $parte, $m)) {
			$sale .= htmlspecialchars(html_entity_decode($parte, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
			continue;
		}
		$tag = strtolower($m[2]);
		if (in_array($tag, array('br', 'p', 'div', 'li', 'tr', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'), true)) { $sale .= "\n"; continue; }
		if ($tag === 'b') $tag = 'strong';
		if ($tag === 'i') $tag = 'em';
		if (!in_array($tag, array('strong', 'em', 'a'), true)) continue;
		if ($m[1] === '/') {
			if (!in_array($tag, $abiertas, true)) continue;
			do { $t = array_pop($abiertas); $sale .= '</' . $t . '>'; } while ($t !== $tag);
			continue;
		}
		if (in_array($tag, $abiertas, true)) continue;
		if ($tag === 'a') {
			$url = preg_match('/\bhref\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\'>]+))/i', $m[3], $h) ? as_mem_url(end($h)) : '';
			if ($url === '') continue;
			$sale .= '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener">';
		} else $sale .= '<' . $tag . '>';
		$abiertas[] = $tag;
	}
	while ($abiertas) $sale .= '</' . array_pop($abiertas) . '>';
	$sale = preg_replace('#<(strong|em)>\s*</\1>#', '', $sale);
	$sale = trim(preg_replace('/ *\n\s*/', "\n", $sale));
	return trim(strip_tags($sale)) === '' ? '' : str_replace("\n", '<br>', $sale);
}

// Contenido de un evento, siempre como
//   enlace, dias[] = nombre, conferencias[] (titulo, conferencistas en HTML seguro), videos (uno por línea)
// `conferencias` guarda {"v":2,"enlace":"","dias":[...]}. Los eventos anteriores guardan solo la lista
// de conferencias en texto plano y los videos en video_url: se leen como un bloque sin nombre.
function as_mem_contenido($e) {
	$v = isset($e['conferencias']) ? (string)$e['conferencias'] : '';
	$d = json_decode($v, true);
	if (!is_array($d)) $d = json_decode(html_entity_decode($v, ENT_QUOTES, 'UTF-8'), true);
	if (!is_array($d)) $d = array();
	$v2 = isset($d['v']);
	$bloques = $v2 ? (isset($d['dias']) && is_array($d['dias']) ? $d['dias'] : array())
		: array(array('nombre' => '', 'conferencias' => $d, 'videos' => isset($e['video_url']) ? html_entity_decode((string)$e['video_url'], ENT_QUOTES, 'UTF-8') : ''));
	$dias = array();
	foreach ($bloques as $b) {
		$conf = array();
		foreach (isset($b['conferencias']) && is_array($b['conferencias']) ? $b['conferencias'] : array() as $c) {
			$t = isset($c['titulo']) ? trim((string)$c['titulo']) : '';
			$p = isset($c['conferencistas']) ? (string)$c['conferencistas'] : '';
			$p = as_mem_html($v2 ? $p : nl2br(as_mem_t($p)));
			if ($t !== '' || $p !== '') $conf[] = array('titulo' => $t, 'conferencistas' => $p);
		}
		$videos = isset($b['videos']) ? trim((string)$b['videos']) : '';
		$nombre = isset($b['nombre']) ? trim((string)$b['nombre']) : '';
		if ($conf || $videos !== '') $dias[] = array('nombre' => $nombre, 'conferencias' => $conf, 'videos' => $videos);
	}
	return array('enlace' => $v2 && isset($d['enlace']) ? as_mem_url($d['enlace']) : '', 'dias' => $dias);
}

// Eventos visibles (año más reciente primero), o false si la tabla aún no existe
function as_mem_eventos($db) {
	$rs = @$db->Execute("SELECT id, anio, titulo, pdf_url, conferencias, video_url FROM memorias_eventos WHERE estado=1 ORDER BY anio DESC, orden, id DESC");
	if (!$rs) return false;
	$sale = array();
	while (!$rs->EOF) { $sale[] = $rs->fields; $rs->MoveNext(); }
	return $sale;
}

function as_mem_pintar_conferencias($conf) {
	foreach ($conf as $c) { ?>
						<div class="as-mem-conf">
							<?php if ($c['titulo'] !== '') { ?><p class="as-mem-conf-t"><?php echo as_mem_t($c['titulo']); ?></p><?php } ?>
							<?php if ($c['conferencistas'] !== '') { ?><p class="as-mem-conf-p"><?php echo $c['conferencistas']; ?></p><?php } ?>
						</div>
	<?php }
}

function as_mem_pintar_videos($vids, $titulo) {
	foreach ($vids as $k => $yt) { ?>
						<div class="as-mem-video">
							<iframe data-src="https://www.youtube-nocookie.com/embed/<?php echo $yt; ?>" title="Video<?php echo count($vids) > 1 ? ' ' . ($k + 1) : ''; ?>: <?php echo as_mem_t($titulo); ?>" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
						</div>
	<?php }
}

// Enlace de la tarjeta (PDF o página de memorias)
function as_mem_pintar_enlace($url, $texto) { ?>
			<a class="as-mem-pdf" href="<?php echo as_mem_t($url); ?>" target="_blank" rel="noopener">
				<svg class="as-mem-ico" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M8 10h8M8 14h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
				<span class="as-mem-pdf-txt"><?php echo $texto; ?></span>
				<svg class="as-mem-ext" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
				<span class="as-mem-sr">(se abre en una pestaña nueva)</span>
			</a>
<?php }

// Componente completo. $param: parámetro de página en la URL; $porPagina: eventos por página.
function as_mem_componente($db, $param = 'paginamem', $porPagina = 4) {
	$eventos = as_mem_eventos($db);
	if (!$eventos) return;
	$total = count($eventos);
	$paginas = (int)ceil($total / $porPagina);
	$actual = isset($_GET[$param]) ? max(1, min((int)$_GET[$param], $paginas)) : 1;
	$lista = array_slice($eventos, ($actual - 1) * $porPagina, $porPagina);
	?>
	<div class="row align-items-center as-mem-titulo" id="memorias">
		<div class="col-sm-8">
			<div class="intitulo middle">
				<span class="as-mem-icono" aria-hidden="true"><img src="assets/img/biblioteca/iconblio2.png" class="img-fluid" alt="" /><svg viewBox="0 0 81 109" focusable="false"><rect x="31" y="50" width="22" height="25" fill="#ff0000"/><text x="41" y="69.5" text-anchor="middle" font-family="Arial, Helvetica, sans-serif" font-weight="700" font-size="22" fill="#fff">M</text></svg></span><!-- ícono de la Biblioteca con la letra M del diseño -->
				<h2 class="rojo">Memorias de eventos</h2>
			</div>
		</div>
	</div>
	<div class="as-mem">
	<?php foreach ($lista as $e) {
		$id = (int)$e['id'];
		$pdf = as_mem_url($e['pdf_url']);
		$cont = as_mem_contenido($e);
		// Bloques que se pueden mostrar (un bloque con solo enlaces no reconocidos no pinta nada)
		$dias = array();
		foreach ($cont['dias'] as $d) {
			$d['yt'] = as_mem_videos($d['videos']);
			if ($d['conferencias'] || $d['yt']) $dias[] = $d;
		} ?>
		<article class="as-mem-card" aria-labelledby="as-mem-t<?php echo $id; ?>">
			<?php if ((int)$e['anio']) { ?><p class="as-mem-anio"><?php echo (int)$e['anio']; ?></p><?php } ?>
			<h3 class="as-mem-nombre" id="as-mem-t<?php echo $id; ?>"><?php echo as_mem_t($e['titulo']); ?></h3>
			<?php
			if ($pdf !== '') as_mem_pintar_enlace($pdf, 'Consultar memorias del evento (PDF)');
			if ($cont['enlace'] !== '') as_mem_pintar_enlace($cont['enlace'], 'Consultar memorias del evento en línea');
			?>
			<?php if ($dias) { ?>
			<div class="as-mem-acordeon">
				<?php foreach ($dias as $d) {
					$conf = $d['conferencias'];
					$vids = $d['yt'];
					if ($d['nombre'] !== '') { // Cada día es su propio acordeón, con conferencias y videos ?>
				<details class="as-mem-item<?php if ($vids) echo ' as-mem-item-video'; ?>">
					<summary><?php echo as_mem_t($d['nombre']); ?></summary>
					<div class="as-mem-cuerpo">
						<?php as_mem_pintar_conferencias($conf); ?>
						<?php as_mem_pintar_videos($vids, $d['nombre'] . ' · ' . $e['titulo']); ?>
					</div>
				</details>
				<?php continue; } ?>
				<?php if ($conf) { ?>
				<details class="as-mem-item">
					<summary>Conferencias y conferencistas</summary>
					<div class="as-mem-cuerpo">
						<?php as_mem_pintar_conferencias($conf); ?>
					</div>
				</details>
				<?php } ?>
				<?php if ($vids) { ?>
				<details class="as-mem-item as-mem-item-video">
					<summary><?php echo count($vids) > 1 ? 'Videos del evento' : 'Video del evento'; ?></summary>
					<div class="as-mem-cuerpo">
						<?php as_mem_pintar_videos($vids, $e['titulo']); ?>
					</div>
				</details>
				<?php } ?>
				<?php } ?>
			</div>
			<?php } ?>
		</article>
	<?php } ?>
	</div>
	<?php
	if ($paginas > 1 && function_exists('as_paginador')) {
		echo '<div class="as-mem-paginador">';
		as_paginador($paginas, $actual, $param, 'memorias');
		echo '</div>';
	}
	?>
	<script>
	// El iframe de YouTube se carga solo al abrir el acordeón del video
	document.querySelectorAll('.as-mem-item-video').forEach(function (d) {
		d.addEventListener('toggle', function () {
			if (!d.open) return;
			d.querySelectorAll('iframe[data-src]').forEach(function (f) { f.src = f.getAttribute('data-src'); f.removeAttribute('data-src'); });
		});
	});
	</script>
	<?php
}

}

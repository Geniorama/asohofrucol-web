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

function as_mem_conferencias($v) {
	$d = json_decode(html_entity_decode((string)$v, ENT_QUOTES, 'UTF-8'), true);
	return is_array($d) ? $d : array();
}

function as_mem_url($u) {
	$u = trim(html_entity_decode((string)$u, ENT_QUOTES, 'UTF-8'));
	if ($u === '' || preg_match('#^\s*(javascript|vbscript|data):#i', $u)) return '';
	return $u;
}

// Eventos visibles, o false si la tabla aún no existe
function as_mem_eventos($db) {
	$rs = @$db->Execute("SELECT id, anio, titulo, pdf_url, conferencias, video_url FROM memorias_eventos WHERE estado=1 ORDER BY orden, anio DESC, id DESC");
	if (!$rs) return false;
	$sale = array();
	while (!$rs->EOF) { $sale[] = $rs->fields; $rs->MoveNext(); }
	return $sale;
}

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
		$conf = as_mem_conferencias($e['conferencias']);
		$vids = as_mem_videos($e['video_url']); ?>
		<article class="as-mem-card" aria-labelledby="as-mem-t<?php echo $id; ?>">
			<?php if ((int)$e['anio']) { ?><p class="as-mem-anio"><?php echo (int)$e['anio']; ?></p><?php } ?>
			<h3 class="as-mem-nombre" id="as-mem-t<?php echo $id; ?>"><?php echo as_mem_t($e['titulo']); ?></h3>
			<?php if ($pdf !== '') { ?>
			<a class="as-mem-pdf" href="<?php echo as_mem_t($pdf); ?>" target="_blank" rel="noopener">
				<svg class="as-mem-ico" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M8 10h8M8 14h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
				<span class="as-mem-pdf-txt">Consultar memorias del evento (PDF)</span>
				<svg class="as-mem-ext" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
				<span class="as-mem-sr">(se abre en una pestaña nueva)</span>
			</a>
			<?php } ?>
			<?php if ($conf || $vids) { ?>
			<div class="as-mem-acordeon">
				<?php if ($conf) { ?>
				<details class="as-mem-item">
					<summary>Conferencias y conferencistas</summary>
					<div class="as-mem-cuerpo">
						<?php foreach ($conf as $c) {
							$t = isset($c['titulo']) ? trim((string)$c['titulo']) : '';
							$p = isset($c['conferencistas']) ? trim((string)$c['conferencistas']) : ''; ?>
						<div class="as-mem-conf">
							<?php if ($t !== '') { ?><p class="as-mem-conf-t"><?php echo as_mem_t($t); ?></p><?php } ?>
							<?php if ($p !== '') { ?><p class="as-mem-conf-p"><?php echo nl2br(as_mem_t($p)); ?></p><?php } ?>
						</div>
						<?php } ?>
					</div>
				</details>
				<?php } ?>
				<?php if ($vids) { ?>
				<details class="as-mem-item as-mem-item-video">
					<summary><?php echo count($vids) > 1 ? 'Videos del evento' : 'Video del evento'; ?></summary>
					<div class="as-mem-cuerpo">
						<?php foreach ($vids as $k => $yt) { ?>
						<div class="as-mem-video">
							<iframe data-src="https://www.youtube-nocookie.com/embed/<?php echo $yt; ?>" title="Video<?php echo count($vids) > 1 ? ' ' . ($k + 1) : ''; ?>: <?php echo as_mem_t($e['titulo']); ?>" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
						</div>
						<?php } ?>
					</div>
				</details>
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

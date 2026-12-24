<?php
// ============================================================================
// A·AS-8 · G13 · Repositorio de convocatorias (compartido ASOHOFRUCOL / FNFH)
// Filtros combinables por año, estado y tipo + buscador por número, título o
// palabras clave. Orden: más reciente primero. 10 por página.
// ============================================================================
include_once(__DIR__ . '/inc/as-convocatorias.php');

$asConvTodas = as_conv_todas($db);
$asConvTipos = as_conv_tipos($db);
$asConvDatos = as_conv_datos($db);

// Años disponibles
$asConvAnios = array();
foreach ($asConvTodas as $c) { $a = (int)substr($c['fecha'], 0, 4); if ($a > 1990) $asConvAnios[$a] = $a; }
krsort($asConvAnios);

// Filtros (solo valores válidos)
$fAnio = isset($_GET['anio']) ? (int)$_GET['anio'] : 0;
if (!isset($asConvAnios[$fAnio])) $fAnio = 0;
$fEstado = isset($_GET['estado']) ? strtolower(trim((string)$_GET['estado'])) : '';
if ($fEstado !== 'vigente' && $fEstado !== 'cerrada') $fEstado = '';
$fTipo = isset($_GET['tipo']) ? (int)$_GET['tipo'] : 0;
if (!isset($asConvTipos[$fTipo])) $fTipo = 0;
$fQ = isset($_GET['q']) ? trim(strip_tags((string)$_GET['q'])) : '';
$fQ = function_exists('mb_substr') ? mb_substr($fQ, 0, 100, 'UTF-8') : substr($fQ, 0, 100);
$hayFiltro = ($fAnio || $fEstado !== '' || $fTipo || $fQ !== '');

$qNorm = as_conv_norm($fQ);
$asConvLista = array();
foreach ($asConvTodas as $c) {
	if ($fAnio && (int)substr($c['fecha'], 0, 4) !== $fAnio) continue;
	// Sin estado = noticia reciente sin fecha de cierre: puede seguir abierta, sale con las vigentes
	if ($fEstado !== '' && ($c['estado'] === '' ? 'vigente' : $c['estado']) !== $fEstado) continue;
	if ($fTipo && $c['tipo_id'] !== $fTipo) continue;
	if ($qNorm !== '') {
		$heno = as_conv_norm($c['numero'] . ' ' . $c['titulo'] . ' ' . $c['descripcion'] . ' ' . $c['tipo'] . ' ' . implode(' ', $c['actualizaciones']));
		$ok = true;
		foreach (preg_split('/\s+/', $qNorm) as $palabra) { if ($palabra !== '' && strpos($heno, $palabra) === false) { $ok = false; break; } }
		if (!$ok) continue;
	}
	$asConvLista[] = $c;
}

$porPagina = 10;
$total = count($asConvLista);
$paginas = max(1, (int)ceil($total / $porPagina));
$pag = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pag < 1) $pag = 1;
if ($pag > $paginas) $pag = $paginas;
$asConvPagina = array_slice($asConvLista, ($pag - 1) * $porPagina, $porPagina);

function as_conv_qs($cambios) {
	global $fAnio, $fEstado, $fTipo, $fQ;
	$p = array_filter(array('anio' => $fAnio ?: '', 'estado' => $fEstado, 'tipo' => $fTipo ?: '', 'q' => $fQ), 'strlen');
	foreach ($cambios as $k => $v) { if ($v === '' || $v === null) unset($p[$k]); else $p[$k] = $v; }
	return '/convocatorias' . ($p ? '?' . http_build_query($p) : '') . '#resultados';
}
$e = function ($t) { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); };
?>
<link href="/assets/css/convocatorias.css?v=2" rel="stylesheet">
<main class="as-conv" id="contenido">
	<header class="as-conv__cab">
		<div class="as-conv__cab-in">
			<div class="as-conv__marca">
				<span class="as-conv__circulo" aria-hidden="true"></span>
				<h1 class="as-conv__h1">Convocatorias</h1>
			</div>
			<?php if (trim($asConvDatos['descripcion']) !== '') { ?><p class="as-conv__intro"><?php echo $e($asConvDatos['descripcion']); ?></p><?php } ?>
		</div>
	</header>
	<?php if (trim($asConvDatos['banner']) !== '') { ?>
	<div class="as-conv__banner"><img src="<?php echo $e(as_blq_url($asConvDatos['banner'])); ?>" alt="<?php echo $e($asConvDatos['banner_alt']); ?>"></div>
	<?php } ?>

	<div class="as-conv__cuerpo">
		<form class="as-conv__filtros" method="get" action="/convocatorias#resultados" role="search" aria-label="Filtrar convocatorias">
			<div class="as-conv__campo">
				<label for="f-anio" class="as-sr">Año</label>
				<select id="f-anio" name="anio">
					<option value="">Año</option>
					<?php foreach ($asConvAnios as $a) { ?><option value="<?php echo $a; ?>"<?php if ($a === $fAnio) echo ' selected'; ?>><?php echo $a; ?></option><?php } ?>
				</select>
			</div>
			<div class="as-conv__campo">
				<label for="f-estado" class="as-sr">Estado</label>
				<select id="f-estado" name="estado">
					<option value="">Estado</option>
					<option value="vigente"<?php if ($fEstado === 'vigente') echo ' selected'; ?>>Vigente</option>
					<option value="cerrada"<?php if ($fEstado === 'cerrada') echo ' selected'; ?>>Cerrada</option>
				</select>
			</div>
			<div class="as-conv__campo">
				<label for="f-tipo" class="as-sr">Tipo de convocatoria</label>
				<select id="f-tipo" name="tipo">
					<option value="">Tipo de convocatoria</option>
					<?php foreach ($asConvTipos as $tid => $tn) { ?><option value="<?php echo $tid; ?>"<?php if ($tid === $fTipo) echo ' selected'; ?>><?php echo $e($tn); ?></option><?php } ?>
				</select>
			</div>
			<div class="as-conv__campo as-conv__campo--q">
				<label for="f-q" class="as-sr">Buscar por número, título o palabra clave</label>
				<input id="f-q" name="q" type="search" value="<?php echo $e($fQ); ?>" placeholder="Número, título o palabra clave" maxlength="100">
			</div>
			<button type="submit" class="as-conv__buscar">Buscar</button>
		</form>

		<div class="as-conv__resumen" id="resultados">
			<p role="status"><?php echo $total === 1 ? '1 convocatoria encontrada' : $total . ' convocatorias encontradas'; ?></p>
			<?php if ($hayFiltro) { ?><a class="as-conv__limpiar" href="/convocatorias#resultados"><span aria-hidden="true">×</span> Limpiar filtros</a><?php } ?>
		</div>

		<?php if (!$asConvPagina) { ?>
			<p class="as-conv__vacio">No hay convocatorias que coincidan con la búsqueda. Pruebe con otros filtros o palabras.</p>
		<?php } else { ?>
		<ul class="as-conv__lista">
		<?php foreach ($asConvPagina as $c) {
			$esPdf = ($c['destino'] === 'pdf');
			$href = $esPdf ? $c['pdf_url'] : $c['url'];
			$meta = array();
			$meta[] = as_conv_fecha_larga($c['fecha']);
			if ($c['tipo'] !== '') $meta[] = $c['tipo'];
		?>
			<li class="as-conv__item">
				<span class="as-conv__ico" aria-hidden="true"><?php echo as_blq_ico($esPdf ? 'pdf' : 'doc'); ?></span>
				<div class="as-conv__info">
					<div class="as-conv__meta-fila">
						<p class="as-conv__meta"><?php echo $e(implode(' · ', array_filter($meta))); ?></p>
						<?php if ($c['estado'] !== '') { ?><span class="as-conv__estado as-conv__estado--<?php echo $c['estado']; ?>"><?php echo $c['estado'] === 'vigente' ? 'Vigente' : 'Cerrada'; ?></span><?php } ?>
					</div>
					<h2 class="as-conv__titulo"><a href="<?php echo $e($href); ?>"<?php if ($esPdf) echo ' target="_blank" rel="noopener"'; ?>><?php echo $e(as_conv_titulo_completo($c)); ?></a></h2>
					<?php if ($c['descripcion'] !== '') { ?><p class="as-conv__desc"><?php echo $e($c['descripcion']); ?></p><?php } ?>
					<?php
					$campos = $c['campos'];
					if ($campos) { ?>
					<dl class="as-conv__campos">
						<?php foreach ($campos as $cp) { ?><div><dt><?php echo $e($cp['etiqueta']); ?>:</dt> <dd><?php echo $e($cp['valor']); ?></dd></div><?php } ?>
					</dl>
					<?php } ?>
					<?php if ($c['actualizaciones']) { ?>
					<p class="as-conv__act-t">Actualizaciones publicadas:</p>
					<p class="as-conv__act"><?php echo $e(implode(' · ', $c['actualizaciones'])); ?>.</p>
					<?php } ?>
					<a class="as-conv__ver" href="<?php echo $e($href); ?>"<?php if ($esPdf) echo ' target="_blank" rel="noopener"'; ?> aria-hidden="true" tabindex="-1">
						<?php echo $esPdf ? 'Consultar convocatoria (PDF) ' . as_blq_ico('externo') : 'Consultar convocatoria ' . as_blq_ico('flecha'); ?>
					</a>
				</div>
			</li>
		<?php } ?>
		</ul>
		<?php } ?>

		<?php if ($paginas > 1) {
			$ver = array_unique(array_filter(array(1, $pag - 1, $pag, $pag + 1, $paginas), function ($n) use ($paginas) { return $n >= 1 && $n <= $paginas; }));
			sort($ver);
		?>
		<nav class="as-conv__pag" aria-label="Páginas de convocatorias">
			<?php if ($pag > 1) { ?><a class="as-conv__pag-f" href="<?php echo $e(as_conv_qs(array('pagina' => $pag - 1))); ?>" aria-label="Página anterior">‹</a><?php } ?>
			<?php $prev = 0; foreach ($ver as $n) { if ($prev && $n > $prev + 1) echo '<span class="as-conv__pag-gap" aria-hidden="true">…</span>'; $prev = $n; ?>
				<?php if ($n === $pag) { ?><span class="as-conv__pag-n is-actual" aria-current="page"><span class="as-sr">Página </span><?php echo $n; ?></span>
				<?php } else { ?><a class="as-conv__pag-n" href="<?php echo $e(as_conv_qs(array('pagina' => $n > 1 ? $n : ''))); ?>"><span class="as-sr">Página </span><?php echo $n; ?></a><?php } ?>
			<?php } ?>
			<?php if ($pag < $paginas) { ?><a class="as-conv__pag-f" href="<?php echo $e(as_conv_qs(array('pagina' => $pag + 1))); ?>" aria-label="Página siguiente">›</a><?php } ?>
		</nav>
		<?php } ?>
	</div>
</main>

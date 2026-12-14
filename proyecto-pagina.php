<?php
// ============================================================================
// A·AS-8 · G14 · Página de proyecto hecha con la plantilla administrable.
// URL: /proyecto-pagina?p=<slug>  (Admin > Plantilla de proyectos)
// Encabezado (título, descripción, ícono, colores) + banner + menú interno
// automático (encabezados de sección marcados) + bloques reordenables.
// ============================================================================
include_once(__DIR__ . '/inc/as-plantilla.php');

$ppSlug = isset($_GET['p']) ? strtolower(trim((string)$_GET['p'])) : '';
$ppPag = null;
if (preg_match('/^[a-z0-9\-]{1,120}$/', $ppSlug)) {
	$rs = @$db->Execute("SELECT * FROM plantilla_paginas WHERE publicado=1 AND slug=" . $db->qstr($ppSlug));
	$ppPag = ($rs && !$rs->EOF) ? $rs->fields : null;
}
?>
<link href="/assets/css/plantilla-proyectos.css?v=2" rel="stylesheet">
<?php if (!$ppPag) { ?>
<main class="pp" id="contenido">
	<div class="pp-contenedor pp-noexiste">
		<h1 class="pp-cab__titulo">La página no está disponible</h1>
		<p>Puede que se haya retirado o que el enlace esté incompleto.</p>
		<p><a href="/home">Ir al inicio</a></p>
	</div>
</main>
<?php } else {
	$color = as_pp_color($ppPag['color'], '#00A0A6');
	$color2 = as_pp_color($ppPag['color2'], '#FFE200');
	$titulo = as_pp_txt($ppPag['titulo']);
	$desc = as_pp_txt($ppPag['descripcion']);
	$icono = as_blq_url($ppPag['icono']);
	$banner = as_blq_url($ppPag['banner']);
	$bloques = array();
	$rs = @$db->Execute("SELECT * FROM plantilla_bloques WHERE estado=1 AND pagina_id=" . (int)$ppPag['id'] . " ORDER BY orden, id");
	while ($rs && !$rs->EOF) { $bloques[] = $rs->fields; $rs->MoveNext(); }
	$cuerpo = as_pp_render($bloques, $ppPag, $db);
	// Menú interno: encabezados de sección marcados (solo los que se pintaron)
	$menu = array();
	if ((int)$ppPag['menu'] === 1) {
		foreach ($bloques as $b) {
			if ((int)$b['en_menu'] !== 1 || strpos($cuerpo, 'id="' . as_pp_ancla($b) . '"') === false) continue;
			$t = as_pp_txt($b['menu_texto']);
			if ($t === '') $t = as_pp_txt($b['titulo']);
			if ($t !== '') $menu[] = array('ancla' => as_pp_ancla($b), 'texto' => $t);
		}
	}
	$hayGraficas = strpos($cuerpo, 'pp-grafica-datos') !== false;
?>
<main class="pp" id="contenido" style="--pp-color:<?php echo $color; ?>;--pp-color2:<?php echo $color2; ?>">
	<header class="pp-cab">
		<div class="pp-contenedor pp-cab__in">
			<div class="pp-cab__marca">
				<span class="pp-cab__circulo" aria-hidden="true"><?php if ($icono !== '') { ?><img src="<?php echo as_pp_e($icono); ?>" alt=""><?php } ?></span>
				<h1 class="pp-cab__titulo"><?php echo as_pp_e($titulo); ?></h1>
			</div>
			<?php if ($desc !== '') { ?><p class="pp-cab__desc"><?php echo nl2br(as_pp_e($desc)); ?></p><?php } ?>
		</div>
	</header>
	<?php if ($banner !== '') { ?>
	<div class="pp-banner"><img src="<?php echo as_pp_e($banner); ?>" alt="<?php echo as_pp_e(as_pp_txt($ppPag['banner_alt'])); ?>"></div>
	<?php } ?>
	<?php if (count($menu) > 1) { ?>
	<nav class="pp-menu" aria-label="Secciones de la página">
		<ul class="pp-menu__lista">
			<?php foreach ($menu as $i => $m) { ?><li><a href="#<?php echo $m['ancla']; ?>"<?php if ($i === 0) echo ' class="is-activo"'; ?>><?php echo as_pp_e($m['texto']); ?></a></li><?php } ?>
		</ul>
	</nav>
	<?php } ?>
	<div class="pp-contenedor pp-cuerpo">
		<?php echo $cuerpo; ?>
	</div>
</main>
<?php if ($hayGraficas) { ?>
<script>window.__asChart1 = window.Chart;</script>
<script src="/assets/js/chart4/chart.umd.min.js"></script>
<script>window.Chart4 = window.Chart; window.Chart = window.__asChart1;</script>
<script src="/assets/js/ajustes-graficas.js?v=3"></script>
<script src="/assets/js/plantilla-proyectos.js?v=1"></script>
<?php } ?>
<script>
/* Menú interno: resalta la sección visible */
(function () {
	var links = document.querySelectorAll('.pp-menu a');
	if (!links.length || !('IntersectionObserver' in window)) return;
	var porId = {};
	Array.prototype.forEach.call(links, function (a) { porId[a.getAttribute('href').slice(1)] = a; });
	var io = new IntersectionObserver(function (ents) {
		ents.forEach(function (e) {
			if (!e.isIntersecting) return;
			Array.prototype.forEach.call(links, function (a) { a.classList.remove('is-activo'); });
			var a = porId[e.target.id]; if (a) a.classList.add('is-activo');
		});
	}, { rootMargin: '-30% 0px -60% 0px' });
	Object.keys(porId).forEach(function (id) { var s = document.getElementById(id); if (s) io.observe(s); });
})();
</script>
<?php } ?>

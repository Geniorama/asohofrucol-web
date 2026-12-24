<?php
// ============================================================================
// A·AS-8 · G13 · Detalle de una convocatoria
// Encabezado con la información general + bloques de contenido reordenables
// (texto, imagen, PDF con visor, formularios externos, tablas) + compartir.
// ============================================================================
include_once(__DIR__ . '/inc/as-convocatorias.php');

$asConvId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$asConvRs = $asConvId ? @$db->Execute("SELECT * FROM convocatorias WHERE publicado=1 AND id=" . $asConvId) : false;
$asConv = ($asConvRs && !$asConvRs->EOF) ? $asConvRs->fields : null;
$e = function ($t) { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); };
?>
<link href="/assets/css/convocatorias.css?v=2" rel="stylesheet">
<main class="as-conv as-conv--detalle" id="contenido">
<?php if (!$asConv) { ?>
	<div class="as-conv__cuerpo as-conv__noexiste">
		<h1 class="as-conv__titulo">La convocatoria no está disponible</h1>
		<p>Puede que se haya retirado o que el enlace esté incompleto.</p>
		<p><a class="as-conv__volver" href="/convocatorias"><span class="as-conv__volver-ico" aria-hidden="true"><?php echo as_blq_ico('flecha'); ?></span> Regresar a convocatorias</a></p>
	</div>
<?php } else {
	$tipos = as_conv_tipos($db);
	$numero = trim(html_entity_decode((string)$asConv['numero'], ENT_QUOTES, 'UTF-8'));
	$titulo = trim(html_entity_decode((string)$asConv['titulo'], ENT_QUOTES, 'UTF-8'));
	$desc = trim(html_entity_decode((string)$asConv['descripcion'], ENT_QUOTES, 'UTF-8'));
	$estado = as_conv_estado($asConv);
	$tipo = isset($tipos[(int)$asConv['tipo_id']]) ? $tipos[(int)$asConv['tipo_id']] : '';
	$campos = as_conv_campos($asConv);
	$pdfPrincipal = trim((string)$asConv['destino']) === 'pdf' ? as_blq_url($asConv['pdf_url']) : '';

	$bloques = array();
	$act = array();
	$rs = @$db->Execute("SELECT * FROM convocatoria_bloques WHERE estado=1 AND convocatoria_id=" . (int)$asConv['id'] . " ORDER BY orden, id");
	while ($rs && !$rs->EOF) {
		$bloques[] = $rs->fields;
		if ((int)$rs->fields['actualizacion'] === 1) { $n = trim(html_entity_decode((string)$rs->fields['titulo'], ENT_QUOTES, 'UTF-8')); if ($n !== '') $act[] = $n; }
		$rs->MoveNext();
	}
	$tituloCompleto = ($numero !== '' ? 'Convocatoria ' . $numero . ' – ' : '') . $titulo;
	$urlCompartir = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . '/convocatoria?id=' . (int)$asConv['id'];
?>
	<header class="as-conv__dcab">
		<div class="as-conv__dcab-in">
			<a class="as-conv__volver" href="/convocatorias"><span class="as-conv__volver-ico" aria-hidden="true"><?php echo as_blq_ico('flecha'); ?></span> Regresar a convocatorias</a>
			<div class="as-conv__dcab-fila">
				<span class="as-conv__ico" aria-hidden="true"><?php echo as_blq_ico($pdfPrincipal !== '' ? 'pdf' : 'doc'); ?></span>
				<div>
					<p class="as-conv__meta"><?php echo $e(implode(' · ', array_filter(array(date('Y', strtotime((string)$asConv['fecha'])) ?: '', $tipo)))); ?>
						<span class="as-conv__estado as-conv__estado--<?php echo $estado; ?>"><?php echo $estado === 'vigente' ? 'Vigente' : 'Cerrada'; ?></span></p>
					<h1 class="as-conv__dtitulo"><?php echo $e($tituloCompleto); ?></h1>
				</div>
			</div>
		</div>
	</header>

	<div class="as-conv__cuerpo as-conv__dcuerpo">
		<?php if ($desc !== '') { ?><p class="as-conv__desc"><?php echo nl2br($e($desc)); ?></p><?php } ?>
		<?php if ($campos) { ?>
		<dl class="as-conv__campos">
			<?php foreach ($campos as $cp) { ?><div><dt><?php echo $e($cp['etiqueta']); ?>:</dt> <dd><?php echo $e($cp['valor']); ?></dd></div><?php } ?>
		</dl>
		<?php } ?>
		<?php if ($act) { ?>
		<p class="as-conv__act-t">Actualizaciones publicadas:</p>
		<p class="as-conv__act"><?php echo $e(implode(' · ', $act)); ?>.</p>
		<?php } ?>
		<?php if ($pdfPrincipal !== '') { ?>
		<p><a class="as-conv__ver" href="<?php echo $e($pdfPrincipal); ?>" target="_blank" rel="noopener">Consultar convocatoria (PDF)<span class="as-sr"> (abre en una pestaña nueva)</span> <?php echo as_blq_ico('externo'); ?></a></p>
		<?php } ?>

		<div class="as-conv__bloques">
			<?php foreach ($bloques as $b) echo as_blq_render($b); ?>
		</div>

		<div class="as-conv__pie">
			<a class="as-conv__volver" href="/convocatorias"><span class="as-conv__volver-ico" aria-hidden="true"><?php echo as_blq_ico('flecha'); ?></span> Regresar a convocatorias</a>
			<a href="<?php echo $e($urlCompartir); ?>" class="as-compartir as-conv__compartir" data-titulo="<?php echo $e($tituloCompleto); ?>">
				<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="currentColor" d="M18 16.1c-.8 0-1.5.3-2 .8l-7.1-4.1c.1-.3.1-.5.1-.8s0-.5-.1-.8L16 7.1c.5.5 1.2.8 2 .8 1.7 0 3-1.3 3-3s-1.3-3-3-3-3 1.3-3 3c0 .3 0 .5.1.8L8 9.8C7.5 9.3 6.8 9 6 9c-1.7 0-3 1.3-3 3s1.3 3 3 3c.8 0 1.5-.3 2-.8l7.1 4.2c-.1.2-.1.5-.1.7 0 1.6 1.3 2.9 2.9 2.9s2.9-1.3 2.9-2.9-1.2-3-2.8-3z"/></svg>
				Compartir convocatoria
			</a>
		</div>
	</div>
<?php } ?>
</main>
<script src="/assets/js/visor-pdf.js?v=1" defer></script>

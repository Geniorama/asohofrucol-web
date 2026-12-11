<?php
// A·AS-8 · G13: bloques de contenido del detalle de una convocatoria
if(!function_exists("cnv_b")){ function cnv_b($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); } }
$cnvIco = array('texto' => 'fa-align-left', 'imagen' => 'fa-image', 'pdf' => 'fa-file-pdf', 'formularios' => 'fa-clipboard-list', 'tabla' => 'fa-table');
?>
<h4><?php echo __("Contenido del detalle"); ?></h4>
<p class="mb-1"><strong><?php echo cnv_b((trim((string)$conv['numero']) !== '' ? 'Convocatoria '.$conv['numero'].' – ' : '').$conv['titulo']); ?></strong>
	<?php echo $conv['publicado'] ? '<span class="badge badge-success">'.__("Publicada").'</span>' : '<span class="badge badge-warning">'.__("Borrador").'</span>'; ?></p>
<p class="text-muted"><?php echo __("Los bloques se muestran en este orden debajo del encabezado. Un bloque sin contenido no se muestra."); ?>
<?php if(trim($conv['destino']) === 'pdf') echo ' <strong>'.__("Esta convocatoria abre directamente su PDF desde el listado; el detalle sigue disponible por enlace directo.").'</strong>'; ?></p>

<div class="mb-3">
	<a class="btn btn-secondary" href="<?php echo PATO; ?>convocatorias/"><i class="fas fa-chevron-left"></i>&nbsp; <?php echo __("Volver al listado"); ?></a>
	<a class="btn btn-outline-secondary" href="<?php echo PATO; ?>convocatorias/editar/<?php echo (int)$conv['id']; ?>/"><i class="fas fa-edit"></i>&nbsp; <?php echo __("Datos generales"); ?></a>
	<?php if($conv['publicado']){ ?><a class="btn btn-outline-secondary" target="_blank" href="/convocatoria?id=<?php echo (int)$conv['id']; ?>"><i class="fas fa-external-link-alt"></i>&nbsp; <?php echo __("Ver en el sitio"); ?></a><?php } ?>
</div>

<div class="mb-3">
	<span class="mr-2"><?php echo __("Agregar bloque:"); ?></span>
	<?php foreach($tiposBloque as $k => $n){ ?>
	<a class="btn btn-primary btn-sm mb-1" href="<?php echo PATO; ?>convocatorias/bloque_agregar/<?php echo (int)$conv['id']; ?>/<?php echo $k; ?>/"><i class="fas <?php echo $cnvIco[$k]; ?>"></i>&nbsp; <?php echo __($n); ?></a>
	<?php } ?>
</div>

<?php if(empty($lista)){ ?>
	<div class="alert alert-info"><?php echo __("Esta convocatoria aún no tiene bloques. El detalle mostrará solo el encabezado."); ?></div>
<?php }else{ ?>
<style>
.cnv-fila{display:grid;grid-template-columns:170px minmax(220px,3fr) minmax(140px,2fr) 90px 190px;align-items:center;gap:8px;padding:6px 10px;border-bottom:1px solid #e3e3e3;}
.cnv-fila.cnv-cab{background:#343a40;color:#fff;font-weight:600;}
.cnv-fila .cnv-acc{text-align:center;white-space:nowrap;}
.cnv-min{height:40px;max-width:80px;object-fit:cover;border-radius:4px;}
</style>
<div class="border mb-4">
	<div class="cnv-fila cnv-cab"><div><?php echo __("Tipo"); ?></div><div><?php echo __("Título / resumen"); ?></div><div><?php echo __("Archivo"); ?></div><div><?php echo __("Estado"); ?></div><div class="cnv-acc"><?php echo __("Acciones"); ?></div></div>
<?php $n = count($lista); foreach($lista as $i => $b){ $t = trim($b['tipo']);
	$resumen = trim(html_entity_decode(strip_tags((string)$b['contenido']), ENT_QUOTES, 'UTF-8'));
	if($t === 'formularios'){ $resumen = count(as_blq_json($b['datos'])) . ' ' . __("formulario(s)"); }
?>
	<div id="bloque-<?php echo (int)$b['id']; ?>" class="cnv-fila">
		<div><i class="fas <?php echo isset($cnvIco[$t]) ? $cnvIco[$t] : 'fa-square'; ?>"></i> <?php echo isset($tiposBloque[$t]) ? __($tiposBloque[$t]) : cnv_b($t); ?><?php if($t === 'pdf' && $b['actualizacion']) echo '<br><span class="badge badge-info">'.__("Actualización").'</span>'; ?></div>
		<div><?php if(trim((string)$b['titulo']) !== '') echo '<strong>'.cnv_b($b['titulo']).'</strong><br>'; ?><small class="text-muted"><?php echo htmlspecialchars(function_exists('mb_substr') ? mb_substr($resumen, 0, 120, 'UTF-8') : substr($resumen, 0, 120), ENT_QUOTES, 'UTF-8'); ?></small></div>
		<div><?php if(trim((string)$b['archivo']) !== ''){ if($t === 'imagen'){ ?><img class="cnv-min" src="<?php echo cnv_b($b['archivo']); ?>" alt=""><?php }else{ ?><a target="_blank" href="<?php echo cnv_b($b['archivo']); ?>"><?php echo cnv_b(basename($b['archivo'])); ?></a><?php } } ?></div>
		<div><?php echo $b['estado'] ? __("Visible") : '<span class="text-danger">'.__("Oculto").'</span>'; ?></div>
		<div class="cnv-acc">
			<a class="btn btn-default btn-sm<?php if($i == 0) echo ' disabled'; ?>" title="<?php echo __("Subir"); ?>" href="<?php echo PATO; ?>convocatorias/bloque_subir/<?php echo (int)$b['id']; ?>/"><i class="fas fa-arrow-up"></i></a>
			<a class="btn btn-default btn-sm<?php if($i == $n - 1) echo ' disabled'; ?>" title="<?php echo __("Bajar"); ?>" href="<?php echo PATO; ?>convocatorias/bloque_bajar/<?php echo (int)$b['id']; ?>/"><i class="fas fa-arrow-down"></i></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Editar"); ?>" href="<?php echo PATO; ?>convocatorias/bloque_editar/<?php echo (int)$b['id']; ?>/"><i class="fas fa-edit"></i></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Eliminar"); ?>" href="<?php echo PATO; ?>convocatorias/bloque_eliminar/<?php echo (int)$b['id']; ?>/" onclick="return confirm('<?php echo __("¿Eliminar este bloque?"); ?>');"><i class="fas fa-trash"></i></a>
		</div>
	</div>
<?php } ?>
</div>
<?php } ?>

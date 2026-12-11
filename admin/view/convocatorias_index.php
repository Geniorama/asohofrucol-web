<?php
// A·AS-8 · G13: listado de convocatorias
include_once(__DIR__ . '/../../inc/as-convocatorias.php');
if(!function_exists("cnv_t")){ function cnv_t($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); } }
$cnvTipos = array();
foreach($tipos as $t) $cnvTipos[(int)$t['id']] = $t['nombre'];
?>
<div>
<h4><?php echo __("Convocatorias"); ?></h4>
<p class="text-muted mb-3"><?php echo __("Repositorio único para ASOHOFRUCOL y el FNFH. El estado Vigente / Cerrada se calcula solo con la fecha de cierre (o la prórroga), salvo que se fije a mano. Solo se ven en el sitio las convocatorias publicadas."); ?></p>

<?php if($lista === false){ ?>
	<div class="alert alert-warning"><?php echo __("Las tablas de convocatorias aún no existen. Ejecute el script sql/2026-12-convocatorias.sql. Mientras tanto la página muestra solo las convocatorias históricas."); ?></div>
<?php }else{ ?>

<div class="mb-3">
	<a class="btn btn-primary" href="<?php echo PATO; ?>convocatorias/agregar/"><i class="fas fa-plus"></i>&nbsp; <?php echo __("Agregar convocatoria"); ?></a>
	<a class="btn btn-secondary" href="<?php echo PATO; ?>convocatorias/tipos/"><i class="fas fa-tags"></i>&nbsp; <?php echo __("Tipos de convocatoria"); ?></a>
	<a class="btn btn-secondary" href="<?php echo PATO; ?>convocatorias/datos/"><i class="fas fa-image"></i>&nbsp; <?php echo __("Texto y banner de la página"); ?></a>
	<a class="btn btn-outline-secondary" target="_blank" href="/convocatorias"><i class="fas fa-external-link-alt"></i>&nbsp; <?php echo __("Ver en el sitio"); ?></a>
</div>

<?php if($historicas){ ?>
	<p class="small text-muted"><?php echo sprintf(__("Además, la página lista %d convocatorias antiguas publicadas como noticias (tipo «Convocatoria» en Noticias). Se muestran como Cerradas y se editan en Noticias."), (int)$historicas); ?></p>
<?php } ?>

<?php if(empty($lista)){ ?>
	<div class="alert alert-info"><?php echo __("Aún no hay convocatorias en este módulo."); ?></div>
<?php }else{ ?>
<style>
.cnv-fila{display:grid;grid-template-columns:minmax(240px,3fr) 120px 110px 110px 100px 70px 220px;align-items:center;gap:8px;padding:6px 10px;border-bottom:1px solid #e3e3e3;}
.cnv-fila.cnv-cab{background:#343a40;color:#fff;font-weight:600;}
.cnv-fila .cnv-acc{text-align:center;white-space:nowrap;}
</style>
<!-- Cuadrícula y no <table>: el admin aplica DataTables a toda tabla -->
<div class="border mb-4">
	<div class="cnv-fila cnv-cab">
		<div><?php echo __("Convocatoria"); ?></div><div><?php echo __("Tipo"); ?></div><div><?php echo __("Publicación"); ?></div><div><?php echo __("Estado"); ?></div><div><?php echo __("En el sitio"); ?></div><div><?php echo __("Bloques"); ?></div><div class="cnv-acc"><?php echo __("Acciones"); ?></div>
	</div>
<?php foreach($lista as $c){ $est = as_conv_estado($c); ?>
	<div class="cnv-fila">
		<div><?php if(trim((string)$c['numero']) !== '') echo '<small class="text-muted d-block">'.cnv_t($c['numero']).'</small>'; ?><?php echo cnv_t($c['titulo']); ?><?php if(trim($c['destino']) === 'pdf') echo ' <span class="badge badge-light">PDF</span>'; ?></div>
		<div><?php echo isset($cnvTipos[(int)$c['tipo_id']]) ? cnv_t($cnvTipos[(int)$c['tipo_id']]) : '—'; ?></div>
		<div><?php echo cnv_t(substr((string)$c['fecha'], 0, 10)); ?></div>
		<div><span class="badge <?php echo $est === 'vigente' ? 'badge-success' : 'badge-secondary'; ?>"><?php echo $est === 'vigente' ? __("Vigente") : __("Cerrada"); ?></span><?php if(trim($c['estado_manual']) !== 'auto') echo ' <small class="text-muted">('.__("manual").')</small>'; ?></div>
		<div><?php echo $c['publicado'] ? __("Publicada") : '<span class="text-danger">'.__("Borrador").'</span>'; ?></div>
		<div><?php echo (int)$c['bloques']; ?></div>
		<div class="cnv-acc">
			<a class="btn btn-default btn-sm" title="<?php echo __("Editar datos"); ?>" href="<?php echo PATO; ?>convocatorias/editar/<?php echo (int)$c['id']; ?>/"><i class="fas fa-edit"></i></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Contenido del detalle"); ?>" href="<?php echo PATO; ?>convocatorias/bloques/<?php echo (int)$c['id']; ?>/"><i class="fas fa-th-list"></i> <?php echo __("Contenido"); ?></a>
			<?php if($c['publicado']){ ?><a class="btn btn-default btn-sm" title="<?php echo __("Ver"); ?>" target="_blank" href="/convocatoria?id=<?php echo (int)$c['id']; ?>"><i class="fas fa-eye"></i></a><?php } ?>
			<a class="btn btn-default btn-sm" title="<?php echo __("Eliminar"); ?>" href="<?php echo PATO; ?>convocatorias/eliminar/<?php echo (int)$c['id']; ?>/" onclick="return confirm('<?php echo __("¿Eliminar la convocatoria y todo su contenido?"); ?>');"><i class="fas fa-trash"></i></a>
		</div>
	</div>
<?php } ?>
</div>
<?php } ?>
<?php } ?>
</div>

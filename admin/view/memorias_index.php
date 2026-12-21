<?php
// A·AS-13 · AD01: listado de Memorias de eventos
$memN = is_array($lista) ? count($lista) : 0;
?>
<div>
<h4><?php echo __("Memorias de eventos"); ?></h4>
<p class="text-muted mb-3"><?php echo __("Se muestran al final de la página Biblioteca, por año, del más reciente al más antiguo (4 por página). Las flechas cambian el orden entre eventos del mismo año. Los eventos ocultos no se ven en el sitio."); ?></p>

<?php if($lista === false){ ?>
	<div class="alert alert-warning"><?php echo __("La tabla de memorias aún no existe. Ejecute el script sql/2026-12-memorias-eventos.sql."); ?></div>
<?php }else{ ?>

<div class="mb-3">
	<a class="btn btn-primary" href="<?php echo PATO; ?>memorias/agregar/"><i class="fas fa-plus"></i>&nbsp; <?php echo __("Agregar evento"); ?></a>
	<a class="btn btn-outline-secondary" target="_blank" href="/biblioteca#memorias"><i class="fas fa-external-link-alt"></i>&nbsp; <?php echo __("Ver en el sitio"); ?></a>
</div>

<?php if(!$memN){ ?>
	<div class="alert alert-info"><?php echo __("Aún no hay eventos. Mientras no haya ninguno visible, la sección no aparece en la Biblioteca."); ?></div>
<?php }else{ ?>
<style>
.mem-fila{display:grid;grid-template-columns:90px 70px minmax(240px,3fr) 60px 60px 60px 60px 100px 230px;align-items:center;gap:8px;padding:6px 10px;border-bottom:1px solid #e3e3e3;}
.mem-fila.mem-cab{background:#343a40;color:#fff;font-weight:600;}
.mem-fila.mem-oculto{background:#f7f7f7;color:#888;}
.mem-fila .mem-acc{text-align:center;white-space:nowrap;}
</style>
<!-- Cuadrícula y no <table>: el admin aplica DataTables a toda tabla -->
<div class="border mb-4">
	<div class="mem-fila mem-cab">
		<div><?php echo __("Orden"); ?></div><div><?php echo __("Año"); ?></div><div><?php echo __("Evento"); ?></div><div><?php echo __("PDF"); ?></div><div><?php echo __("Enlace"); ?></div><div><?php echo __("Conf."); ?></div><div><?php echo __("Video"); ?></div><div><?php echo __("En el sitio"); ?></div><div class="mem-acc"><?php echo __("Acciones"); ?></div>
	</div>
<?php foreach($lista as $n => $e){ $id = (int)$e['id']; $vis = (int)$e['estado'] === 1;
	$cont = as_mem_contenido($e); $nc = 0; $nv = 0; $hayVideo = false;
	foreach($cont['dias'] as $d){ $nc += count($d['conferencias']); $nv += count(as_mem_videos($d['videos'])); if($d['videos'] !== '') $hayVideo = true; } ?>
	<div class="mem-fila<?php if(!$vis) echo ' mem-oculto'; ?>">
		<div>
			<?php if($n > 0 && (int)$lista[$n - 1]['anio'] === (int)$e['anio']){ ?><a class="btn btn-default btn-sm" title="<?php echo __("Subir"); ?>" href="<?php echo PATO; ?>memorias/subir/<?php echo $id; ?>/"><i class="fas fa-arrow-up"></i></a><?php } ?>
			<?php if($n < $memN - 1 && (int)$lista[$n + 1]['anio'] === (int)$e['anio']){ ?><a class="btn btn-default btn-sm" title="<?php echo __("Bajar"); ?>" href="<?php echo PATO; ?>memorias/bajar/<?php echo $id; ?>/"><i class="fas fa-arrow-down"></i></a><?php } ?>
		</div>
		<div><?php echo (int)$e['anio'] ? (int)$e['anio'] : '—'; ?></div>
		<div><?php echo as_mem_t($e['titulo']); ?></div>
		<div><?php echo trim((string)$e['pdf_url']) !== '' ? '<i class="fas fa-check text-success" title="'.__("Sí").'"></i>' : '—'; ?></div>
		<div><?php echo $cont['enlace'] !== '' ? '<i class="fas fa-check text-success" title="'.__("Sí").'"></i>' : '—'; ?></div>
		<div><?php echo $nc; ?></div>
		<div><?php echo $nv ? $nv : ($hayVideo ? '<span class="text-danger" title="'.__("Enlace no reconocido").'">!</span>' : '—'); ?></div>
		<div><?php echo $vis ? __("Visible") : '<span class="text-danger">'.__("Oculto").'</span>'; ?></div>
		<div class="mem-acc">
			<a class="btn btn-default btn-sm" title="<?php echo __("Editar"); ?>" href="<?php echo PATO; ?>memorias/editar/<?php echo $id; ?>/"><i class="fas fa-edit"></i> <?php echo __("Editar"); ?></a>
			<a class="btn btn-default btn-sm" title="<?php echo $vis ? __("Ocultar") : __("Mostrar"); ?>" href="<?php echo PATO; ?>memorias/visible/<?php echo $id; ?>/"><i class="fas <?php echo $vis ? 'fa-eye-slash' : 'fa-eye'; ?>"></i> <?php echo $vis ? __("Ocultar") : __("Mostrar"); ?></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Eliminar"); ?>" href="<?php echo PATO; ?>memorias/eliminar/<?php echo $id; ?>/" onclick="return confirm('<?php echo __("¿Eliminar este evento? No se puede deshacer."); ?>');"><i class="fas fa-trash"></i></a>
		</div>
	</div>
<?php } ?>
</div>
<?php } ?>
<?php } ?>
</div>

<?php
// A·AS-8 · G13: tipos de convocatoria (filtro "Tipo" de la página)
if(!function_exists("cnv_tv")){ function cnv_tv($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); } }
?>
<h4><?php echo __("Tipos de convocatoria"); ?></h4>
<p class="text-muted"><?php echo __("Aparecen en el filtro «Tipo» de la página y en cada convocatoria. Un tipo inactivo no se ofrece en el filtro."); ?></p>
<p><a class="btn btn-secondary" href="<?php echo PATO; ?>convocatorias/"><i class="fas fa-chevron-left"></i>&nbsp; <?php echo __("Volver al listado"); ?></a></p>
<style>
.cnv-fila{display:grid;grid-template-columns:minmax(200px,3fr) 90px 130px 110px 200px;align-items:center;gap:8px;padding:6px 10px;border-bottom:1px solid #e3e3e3;}
.cnv-fila.cnv-cab{background:#343a40;color:#fff;font-weight:600;}
</style>
<div class="border mb-4">
	<div class="cnv-fila cnv-cab"><div><?php echo __("Nombre"); ?></div><div><?php echo __("Orden"); ?></div><div><?php echo __("Estado"); ?></div><div><?php echo __("Convocatorias"); ?></div><div><?php echo __("Acciones"); ?></div></div>
<?php foreach($lista as $t){ $id = (int)$t['id']; ?>
	<form class="cnv-fila" method="post" action="<?php echo PATO; ?>convocatorias/tipo_guardar/<?php echo $id; ?>/">
		<div><input name="nombre" type="text" maxlength="100" value="<?php echo cnv_tv($t['nombre']); ?>" class="form-control form-control-sm" aria-label="<?php echo __("Nombre"); ?>" required></div>
		<div><input name="orden" type="number" value="<?php echo (int)$t['orden']; ?>" class="form-control form-control-sm" aria-label="<?php echo __("Orden"); ?>"></div>
		<div><div class="custom-control custom-checkbox"><input type="checkbox" class="custom-control-input" id="estado-<?php echo $id; ?>" name="estado" value="1"<?php if($t['estado']) echo ' checked'; ?>><label class="custom-control-label" for="estado-<?php echo $id; ?>"><?php echo __("Activo"); ?></label></div></div>
		<div><?php echo isset($usos[$id]) ? (int)$usos[$id] : 0; ?></div>
		<div>
			<button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> <?php echo __("Guardar"); ?></button>
			<?php if(empty($usos[$id])){ ?><a class="btn btn-default btn-sm" title="<?php echo __("Eliminar"); ?>" href="<?php echo PATO; ?>convocatorias/tipo_eliminar/<?php echo $id; ?>/" onclick="return confirm('<?php echo __("¿Eliminar este tipo?"); ?>');"><i class="fas fa-trash"></i></a><?php } ?>
		</div>
	</form>
<?php } ?>
	<form class="cnv-fila" method="post" action="<?php echo PATO; ?>convocatorias/tipo_guardar/0/" style="background:#f6f9f6;">
		<div><input name="nombre" type="text" maxlength="100" class="form-control form-control-sm" placeholder="<?php echo __("Nuevo tipo"); ?>" aria-label="<?php echo __("Nuevo tipo"); ?>" required></div>
		<div><input name="orden" type="number" value="<?php echo count($lista) + 1; ?>" class="form-control form-control-sm" aria-label="<?php echo __("Orden"); ?>"></div>
		<div><input type="hidden" name="estado" value="1"></div>
		<div></div>
		<div><button type="submit" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> <?php echo __("Agregar"); ?></button></div>
	</form>
</div>

<?php
// A·AS-6: listado del menú por entidad
function mnu_t($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); }
?>
<div>
<h4><?php echo __("Menú del sitio"); ?></h4>
<p class="text-muted mb-3"><?php echo __("Opciones del menú principal de cada entidad. Una categoría con opciones se muestra como desplegable; si no tiene opciones y tiene URL, es un acceso directo. Máximo dos niveles. Los cambios se ven de inmediato en el sitio."); ?></p>

<?php if($arbol === false){ ?>
	<div class="alert alert-warning"><?php echo __("Las tablas del menú aún no existen. Ejecute el script sql/2026-12-megamenu.sql. Mientras tanto el sitio muestra la estructura aprobada por defecto."); ?></div>
<?php }else{ ?>

<ul class="nav nav-tabs mb-3">
<?php foreach($entidades as $k => $n){ ?>
	<li class="nav-item"><a class="nav-link<?php if($tab === $k) echo ' active'; ?>" href="<?php echo PATO; ?>menu/?entidad=<?php echo $k; ?>"><?php echo __("Menú") . ' ' . $n; ?></a></li>
<?php } ?>
</ul>

<div class="mb-3">
	<a class="btn btn-primary" href="<?php echo PATO; ?>menu/agregar/<?php echo $tab; ?>/"><i class="fas fa-plus"></i>&nbsp; <?php echo __("Agregar categoría u opción"); ?></a>
	<a class="btn btn-secondary" href="<?php echo PATO; ?>menu/entidad/<?php echo $tab; ?>/"><i class="fas fa-image"></i>&nbsp; <?php echo __("Logos y nombre de"); ?> <?php echo $entidades[$tab]; ?></a>
	<a class="btn btn-outline-secondary" href="<?php echo PATO; ?>colores/"><i class="fas fa-palette"></i>&nbsp; <?php echo __("Color institucional"); ?></a>
	<a class="btn btn-outline-secondary" target="_blank" href="/home?entidad=<?php echo $tab; ?>"><i class="fas fa-external-link-alt"></i>&nbsp; <?php echo __("Ver en el sitio"); ?></a>
</div>

<?php if(empty($arbol[$tab])){ ?>
	<div class="alert alert-info"><?php echo __("Este menú no tiene opciones todavía."); ?></div>
<?php }else{ ?>
<div class="table-responsive"><table class="table table-bordered table-hover table-sm">
<thead>
	<tr>
		<th><?php echo __("Opción"); ?></th>
		<th width="150"><?php echo __("Tipo"); ?></th>
		<th><?php echo __("URL / ancla"); ?></th>
		<th width="80"><?php echo __("GIF"); ?></th>
		<th width="90"><?php echo __("Estado"); ?></th>
		<th width="230" class="text-center"><?php echo __("Acciones"); ?></th>
	</tr>
</thead>
<tbody>
<?php $np = count($arbol[$tab]); foreach($arbol[$tab] as $ip => $p){ $nh = count($p['hijos']); ?>
	<tr id="item-<?php echo (int)$p['id']; ?>" class="table-light">
		<td><strong><?php echo mnu_t($p['titulo']); ?></strong></td>
		<td><?php echo $nh ? '<span class="badge badge-success">'.__("Desplegable").' ('.$nh.')</span>' : ($p['url'] !== '' ? '<span class="badge badge-info">'.__("Acceso directo").'</span>' : '<span class="badge badge-warning">'.__("Sin opciones (no se muestra)").'</span>'); ?></td>
		<td><code><?php echo mnu_t($nh ? '' : $p['url']); ?></code></td>
		<td><?php if(trim((string)$p['gif']) !== ''){ ?><img src="<?php echo mnu_t($p['gif']); ?>" alt="" style="width:44px;height:44px;border-radius:50%;object-fit:cover;"><?php } ?></td>
		<td><?php echo $p['estado'] ? __("Activo") : '<span class="text-danger">'.__("Inactivo").'</span>'; ?></td>
		<td class="text-center text-nowrap">
			<a class="btn btn-default btn-sm<?php if($ip == 0) echo ' disabled'; ?>" title="<?php echo __("Subir"); ?>" href="<?php echo PATO; ?>menu/subir_orden/<?php echo (int)$p['id']; ?>/"><i class="fas fa-arrow-up"></i></a>
			<a class="btn btn-default btn-sm<?php if($ip == $np - 1) echo ' disabled'; ?>" title="<?php echo __("Bajar"); ?>" href="<?php echo PATO; ?>menu/bajar_orden/<?php echo (int)$p['id']; ?>/"><i class="fas fa-arrow-down"></i></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Editar"); ?>" href="<?php echo PATO; ?>menu/editar/<?php echo (int)$p['id']; ?>/"><i class="fas fa-edit"></i></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Agregar opción a esta categoría"); ?>" href="<?php echo PATO; ?>menu/agregar/<?php echo $tab; ?>/<?php echo (int)$p['id']; ?>/"><i class="fas fa-plus"></i></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Eliminar"); ?>" href="<?php echo PATO; ?>menu/eliminar/<?php echo (int)$p['id']; ?>/" onclick="return confirm('<?php echo $nh ? __("Se eliminará la categoría y sus opciones. ¿Continuar?") : __("¿Eliminar esta opción?"); ?>');"><i class="fas fa-trash"></i></a>
		</td>
	</tr>
	<?php foreach($p['hijos'] as $ih => $h){ ?>
	<tr id="item-<?php echo (int)$h['id']; ?>">
		<td style="padding-left:2.2rem;">&#8627; <?php echo mnu_t($h['titulo']); ?></td>
		<td><span class="badge badge-light"><?php echo __("Opción"); ?></span></td>
		<td><code><?php echo mnu_t($h['url']); ?></code><?php if($h['nueva_ventana']) echo ' <small class="text-muted">('.__("pestaña nueva").')</small>'; ?></td>
		<td></td>
		<td><?php echo $h['estado'] ? __("Activo") : '<span class="text-danger">'.__("Inactivo").'</span>'; ?></td>
		<td class="text-center text-nowrap">
			<a class="btn btn-default btn-sm<?php if($ih == 0) echo ' disabled'; ?>" title="<?php echo __("Subir"); ?>" href="<?php echo PATO; ?>menu/subir_orden/<?php echo (int)$h['id']; ?>/"><i class="fas fa-arrow-up"></i></a>
			<a class="btn btn-default btn-sm<?php if($ih == $nh - 1) echo ' disabled'; ?>" title="<?php echo __("Bajar"); ?>" href="<?php echo PATO; ?>menu/bajar_orden/<?php echo (int)$h['id']; ?>/"><i class="fas fa-arrow-down"></i></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Editar"); ?>" href="<?php echo PATO; ?>menu/editar/<?php echo (int)$h['id']; ?>/"><i class="fas fa-edit"></i></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Eliminar"); ?>" href="<?php echo PATO; ?>menu/eliminar/<?php echo (int)$h['id']; ?>/" onclick="return confirm('<?php echo __("¿Eliminar esta opción?"); ?>');"><i class="fas fa-trash"></i></a>
		</td>
	</tr>
	<?php } ?>
<?php } ?>
</tbody>
</table></div>
<?php } ?>
<?php } ?>
</div>

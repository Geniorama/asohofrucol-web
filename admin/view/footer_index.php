<?php
// A·AS-7: listado del footer por sección
function ftr_t($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); }
$ftrBadge = array('todas' => 'badge-secondary', 'fnfh' => 'badge-success', 'asohofrucol' => 'badge-primary');
?>
<div>
<h4><?php echo __("Footer del sitio"); ?></h4>
<p class="text-muted mb-3"><?php echo __("Enlaces, redes sociales, plataformas y logos del pie de página. Cada elemento puede mostrarse en ambas entidades o solo en una. Los logos institucionales se editan en Menú del sitio y el color de fondo en Colores. Los cambios se ven de inmediato."); ?></p>

<?php if($lista === false){ ?>
	<div class="alert alert-warning"><?php echo __("Las tablas del footer aún no existen. Ejecute el script sql/2026-12-footer.sql. Mientras tanto el sitio muestra el contenido inicial por defecto."); ?></div>
<?php }else{ ?>

<ul class="nav nav-tabs mb-3">
<?php foreach($secciones as $k => $n){ ?>
	<li class="nav-item"><a class="nav-link<?php if($tab === $k) echo ' active'; ?>" href="<?php echo PATO; ?>footer/?seccion=<?php echo $k; ?>"><?php echo __($n); ?></a></li>
<?php } ?>
</ul>

<div class="mb-3">
	<a class="btn btn-primary" href="<?php echo PATO; ?>footer/agregar/<?php echo $tab; ?>/"><i class="fas fa-plus"></i>&nbsp; <?php echo __("Agregar a"); ?> <?php echo __($secciones[$tab]); ?></a>
	<a class="btn btn-secondary" href="<?php echo PATO; ?>footer/datos/"><i class="fas fa-address-card"></i>&nbsp; <?php echo __("Datos de contacto y títulos"); ?></a>
	<a class="btn btn-outline-secondary" href="<?php echo PATO; ?>menu/entidad/fnfh/"><i class="fas fa-image"></i>&nbsp; <?php echo __("Logos institucionales"); ?></a>
	<a class="btn btn-outline-secondary" href="<?php echo PATO; ?>colores/"><i class="fas fa-palette"></i>&nbsp; <?php echo __("Color institucional"); ?></a>
	<a class="btn btn-outline-secondary" target="_blank" href="/home#as-ftr"><i class="fas fa-external-link-alt"></i>&nbsp; <?php echo __("Ver en el sitio"); ?></a>
</div>

<?php if(empty($lista)){ ?>
	<div class="alert alert-info"><?php echo __("Esta sección no tiene elementos. Si queda vacía, no se muestra en el sitio."); ?></div>
<?php }else{ ?>
<style>
.ftr-fila{display:grid;grid-template-columns:minmax(200px,2fr) 150px minmax(160px,2fr) 70px 90px 190px;align-items:center;gap:8px;padding:6px 10px;border-bottom:1px solid #e3e3e3;}
.ftr-fila.ftr-cab{background:#343a40;color:#fff;font-weight:600;}
.ftr-fila .ftr-acc{text-align:center;white-space:nowrap;}
.ftr-img{height:36px;max-width:64px;object-fit:contain;background:#008A00;border-radius:4px;padding:2px;}
</style>
<!-- Cuadrícula y no <table>: el admin aplica DataTables a toda tabla y alteraría el orden -->
<div class="ftr-tabla border mb-4">
	<div class="ftr-fila ftr-cab">
		<div><?php echo __("Texto"); ?></div><div><?php echo __("Se muestra en"); ?></div><div><?php echo __("URL"); ?></div><div><?php echo __("Imagen"); ?></div><div><?php echo __("Estado"); ?></div><div class="ftr-acc"><?php echo __("Acciones"); ?></div>
	</div>
<?php $n = count($lista); foreach($lista as $i => $f){ $ent = strtolower(trim($f['entidad'])); ?>
	<div id="item-<?php echo (int)$f['id']; ?>" class="ftr-fila">
		<div><?php if($tab === 'redes'){ ?><small class="text-muted d-block"><?php echo isset($redes[$f['icono']]) ? __($redes[$f['icono']]) : ''; ?></small><?php } ?><?php echo ftr_t($f['titulo']); ?></div>
		<div><span class="badge <?php echo isset($ftrBadge[$ent]) ? $ftrBadge[$ent] : 'badge-light'; ?>"><?php echo isset($entidades[$ent]) ? __($entidades[$ent]) : ftr_t($ent); ?></span></div>
		<div><code style="word-break:break-all;"><?php echo ftr_t($f['url']); ?></code><?php if($f['nueva_ventana']) echo ' <small class="text-muted">('.__("pestaña nueva").')</small>'; ?></div>
		<div><?php if(trim((string)$f['imagen']) !== ''){ ?><img class="ftr-img" src="<?php echo ftr_t($f['imagen']); ?>" alt=""<?php if($f['icono'] === 'blanco') echo ' style="filter:brightness(0) invert(1);"'; ?>><?php } ?></div>
		<div><?php echo $f['estado'] ? __("Activo") : '<span class="text-danger">'.__("Inactivo").'</span>'; ?></div>
		<div class="ftr-acc">
			<a class="btn btn-default btn-sm<?php if($i == 0) echo ' disabled'; ?>" title="<?php echo __("Subir"); ?>" href="<?php echo PATO; ?>footer/subir_orden/<?php echo (int)$f['id']; ?>/"><i class="fas fa-arrow-up"></i></a>
			<a class="btn btn-default btn-sm<?php if($i == $n - 1) echo ' disabled'; ?>" title="<?php echo __("Bajar"); ?>" href="<?php echo PATO; ?>footer/bajar_orden/<?php echo (int)$f['id']; ?>/"><i class="fas fa-arrow-down"></i></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Editar"); ?>" href="<?php echo PATO; ?>footer/editar/<?php echo (int)$f['id']; ?>/"><i class="fas fa-edit"></i></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Eliminar"); ?>" href="<?php echo PATO; ?>footer/eliminar/<?php echo (int)$f['id']; ?>/" onclick="return confirm('<?php echo __("¿Eliminar este elemento del footer?"); ?>');"><i class="fas fa-trash"></i></a>
		</div>
	</div>
<?php } ?>
</div>
<?php } ?>
<?php } ?>
</div>

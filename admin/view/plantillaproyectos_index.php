<?php
// A·AS-8 · G14: listado de páginas de proyecto
if(!function_exists("pp_t")){ function pp_t($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); } }
?>
<div>
<h4><?php echo __("Plantilla de proyectos"); ?></h4>
<p class="text-muted mb-3"><?php echo __("Cada proyecto tiene su propia página con la misma plantilla: encabezado, banner, menú interno y los componentes que elija, en el orden que quiera. Las páginas sin publicar no se ven en el sitio."); ?></p>

<?php if($lista === false){ ?>
	<div class="alert alert-warning"><?php echo __("Las tablas de la plantilla aún no existen. Ejecute el script sql/2026-12-plantilla-proyectos.sql."); ?></div>
<?php }else{ ?>
<div class="mb-3">
	<a class="btn btn-primary" href="<?php echo PATO; ?>plantillaproyectos/agregar/"><i class="fas fa-plus"></i>&nbsp; <?php echo __("Nueva página de proyecto"); ?></a>
</div>
<?php if(empty($lista)){ ?>
	<div class="alert alert-info"><?php echo __("Aún no hay páginas de proyecto."); ?></div>
<?php }else{ ?>
<style>
.pp-fila-a{display:grid;grid-template-columns:40px minmax(220px,3fr) minmax(200px,2fr) 110px 90px 280px;align-items:center;gap:8px;padding:6px 10px;border-bottom:1px solid #e3e3e3;}
.pp-fila-a.pp-cab-a{background:#343a40;color:#fff;font-weight:600;}
.pp-fila-a .pp-acc{text-align:center;white-space:nowrap;}
.pp-pinta{width:28px;height:28px;border-radius:50%;display:inline-block;}
</style>
<div class="border mb-4">
	<div class="pp-fila-a pp-cab-a"><div></div><div><?php echo __("Proyecto"); ?></div><div><?php echo __("Dirección"); ?></div><div><?php echo __("Estado"); ?></div><div><?php echo __("Componentes"); ?></div><div class="pp-acc"><?php echo __("Acciones"); ?></div></div>
<?php foreach($lista as $p){ $url = '/proyecto-pagina?p=' . trim($p['slug']); ?>
	<div class="pp-fila-a">
		<div><span class="pp-pinta" style="background:<?php echo pp_t(as_pp_color($p['color'], '#00A0A6')); ?>"></span></div>
		<div><strong><?php echo pp_t($p['titulo']); ?></strong></div>
		<div><code style="word-break:break-all;"><?php echo pp_t($url); ?></code></div>
		<div><?php echo $p['publicado'] ? '<span class="badge badge-success">'.__("Publicada").'</span>' : '<span class="badge badge-warning">'.__("Sin publicar").'</span>'; ?></div>
		<div><?php echo (int)$p['bloques']; ?></div>
		<div class="pp-acc">
			<a class="btn btn-default btn-sm" title="<?php echo __("Componentes"); ?>" href="<?php echo PATO; ?>plantillaproyectos/bloques/<?php echo (int)$p['id']; ?>/"><i class="fas fa-th-list"></i> <?php echo __("Componentes"); ?></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Editar encabezado"); ?>" href="<?php echo PATO; ?>plantillaproyectos/editar/<?php echo (int)$p['id']; ?>/"><i class="fas fa-edit"></i></a>
			<?php if($p['publicado']){ ?>
			<a class="btn btn-default btn-sm" title="<?php echo __("Despublicar"); ?>" href="<?php echo PATO; ?>plantillaproyectos/despublicar/<?php echo (int)$p['id']; ?>/"><i class="fas fa-eye-slash"></i></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Ver"); ?>" target="_blank" href="<?php echo pp_t($url); ?>"><i class="fas fa-external-link-alt"></i></a>
			<?php }else{ ?>
			<a class="btn btn-default btn-sm" title="<?php echo __("Publicar"); ?>" href="<?php echo PATO; ?>plantillaproyectos/publicar/<?php echo (int)$p['id']; ?>/"><i class="fas fa-eye"></i></a>
			<?php } ?>
			<a class="btn btn-default btn-sm" title="<?php echo __("Duplicar"); ?>" href="<?php echo PATO; ?>plantillaproyectos/duplicar/<?php echo (int)$p['id']; ?>/"><i class="fas fa-copy"></i></a>
			<a class="btn btn-default btn-sm" title="<?php echo __("Eliminar"); ?>" href="<?php echo PATO; ?>plantillaproyectos/eliminar/<?php echo (int)$p['id']; ?>/" onclick="return confirm('<?php echo __("¿Eliminar la página y todos sus componentes?"); ?>');"><i class="fas fa-trash"></i></a>
		</div>
	</div>
<?php } ?>
</div>
<?php } ?>
<?php } ?>
</div>

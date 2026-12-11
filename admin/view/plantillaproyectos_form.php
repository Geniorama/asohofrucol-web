<?php
// A·AS-8 · G14: encabezado, banner y configuración de una página de proyecto
if(!function_exists("pp_v")){ function pp_v($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); } }
$esNuevo = empty($sale['id']);
?>
<h4><?php echo $esNuevo ? __("Nueva página de proyecto") : __("Editar página de proyecto"); ?></h4>
<?php if(!$esNuevo){ ?><p><a href="<?php echo PATO; ?>plantillaproyectos/bloques/<?php echo (int)$sale['id']; ?>/"><i class="fas fa-th-list"></i> <?php echo __("Ir a los componentes de la página"); ?></a></p><?php } ?>

<form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo PATO; ?>plantillaproyectos/<?php echo $accion; ?>/<?php echo $esNuevo ? '' : (int)$sale['id'].'/'; ?>">
<div class="row"><div class="col-12">&nbsp;</div></div>

<div class="form-group row">
	<label for="titulo" class="col-3"><?php echo __("Título del proyecto"); ?></label>
	<div class="col-7"><input id="titulo" name="titulo" type="text" maxlength="200" value="<?php echo pp_v($sale['titulo']); ?>" class="form-control" required></div>
</div>

<div class="form-group row">
	<label for="slug" class="col-3"><?php echo __("Dirección (URL)"); ?></label>
	<div class="col-7">
		<div class="input-group"><div class="input-group-prepend"><span class="input-group-text">/proyecto-pagina?p=</span></div>
		<input id="slug" name="slug" type="text" maxlength="100" value="<?php echo pp_v($sale['slug']); ?>" class="form-control" pattern="[a-z0-9\-]*" placeholder="<?php echo __("se crea con el título"); ?>"></div>
		<small class="form-text text-muted"><?php echo __("Minúsculas, números y guiones. Si la cambia, los enlaces anteriores dejan de funcionar."); ?></small>
	</div>
</div>

<div class="form-group row">
	<label for="descripcion" class="col-3"><?php echo __("Descripción"); ?></label>
	<div class="col-7"><textarea id="descripcion" name="descripcion" rows="3" class="form-control"><?php echo pp_v($sale['descripcion']); ?></textarea>
	<small class="form-text text-muted"><?php echo __("Va al lado del título. Se guarda como texto simple."); ?></small></div>
</div>

<div class="form-group row">
	<label for="icono" class="col-3"><?php echo __("Ícono o imagen del círculo"); ?></label>
	<div class="col-5">
		<input type="file" id="icono" name="icono" accept=".png,.svg,.jpg,.jpeg,.webp,.gif">
		<small class="form-text text-muted"><?php echo __("Opcional. Ícono claro sobre el color principal (PNG o SVG con fondo transparente)."); ?></small>
		<?php if(trim((string)$sale['icono']) !== ''){ ?><div class="custom-control custom-checkbox mt-2"><input type="checkbox" class="custom-control-input" id="quitar_icono" name="quitar_icono" value="1"><label class="custom-control-label" for="quitar_icono"><?php echo __("Quitar el ícono actual"); ?></label></div><?php } ?>
	</div>
	<div class="col-2"><?php if(trim((string)$sale['icono']) !== ''){ ?><span style="display:inline-flex;width:64px;height:64px;border-radius:50%;align-items:center;justify-content:center;background:<?php echo pp_v(as_pp_color($sale['color'], '#00A0A6')); ?>"><img src="<?php echo pp_v($sale['icono']); ?>" alt="" style="max-width:70%;max-height:70%;"></span><?php } ?></div>
</div>

<div class="form-group row">
	<label for="color" class="col-3"><?php echo __("Colores"); ?></label>
	<div class="col-7">
		<div class="form-row">
			<div class="col-6"><label class="small mb-0" for="color"><?php echo __("Principal (círculo, títulos, menú, secciones)"); ?></label><input id="color" name="color" type="color" value="<?php echo pp_v(as_pp_color($sale['color'], '#00A0A6')); ?>" class="form-control" style="height:40px"></div>
			<div class="col-6"><label class="small mb-0" for="color2"><?php echo __("Acento"); ?></label><input id="color2" name="color2" type="color" value="<?php echo pp_v(as_pp_color($sale['color2'], '#FFE200')); ?>" class="form-control" style="height:40px"></div>
		</div>
		<small class="form-text text-muted"><?php echo __("Use colores con buen contraste con el texto blanco del menú."); ?></small>
	</div>
</div>

<div class="form-group row">
	<label for="banner" class="col-3"><?php echo __("Banner"); ?></label>
	<div class="col-5">
		<input type="file" id="banner" name="banner" accept=".jpg,.jpeg,.png,.webp">
		<small class="form-text text-muted"><?php echo __("Opcional. Imagen horizontal (sugerido 1920 x 700 px). Sin banner no se muestra el espacio."); ?></small>
		<?php if(trim((string)$sale['banner']) !== ''){ ?><div class="custom-control custom-checkbox mt-2"><input type="checkbox" class="custom-control-input" id="quitar_banner" name="quitar_banner" value="1"><label class="custom-control-label" for="quitar_banner"><?php echo __("Quitar el banner actual"); ?></label></div><?php } ?>
	</div>
	<div class="col-2"><?php if(trim((string)$sale['banner']) !== ''){ ?><img src="<?php echo pp_v($sale['banner']); ?>" alt="" style="max-height:70px;max-width:100%;"><?php } ?></div>
</div>

<div class="form-group row">
	<label for="banner_alt" class="col-3"><?php echo __("Texto alternativo del banner"); ?></label>
	<div class="col-7"><input id="banner_alt" name="banner_alt" type="text" maxlength="300" value="<?php echo pp_v($sale['banner_alt']); ?>" class="form-control"></div>
</div>

<div class="form-group row">
	<label class="col-3"><?php echo __("Opciones"); ?></label>
	<div class="col-7">
		<div class="custom-control custom-checkbox"><input type="checkbox" class="custom-control-input" id="menu" name="menu" value="1"<?php if(!empty($sale['menu'])) echo ' checked'; ?>><label class="custom-control-label" for="menu"><?php echo __("Mostrar menú interno (con los encabezados de sección marcados; necesita al menos 2)"); ?></label></div>
		<div class="custom-control custom-checkbox mt-1"><input type="checkbox" class="custom-control-input" id="publicado" name="publicado" value="1"<?php if(!empty($sale['publicado'])) echo ' checked'; ?>><label class="custom-control-label" for="publicado"><?php echo __("Publicada (visible en el sitio)"); ?></label></div>
	</div>
</div>

<div class="form-group row">
	<div class="col-3"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO; ?>plantillaproyectos/"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
	<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
</div>
</form>

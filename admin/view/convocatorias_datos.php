<?php
// A·AS-8 · G13: texto de introducción y banner de la página de convocatorias
if(!function_exists("cnv_dv")){ function cnv_dv($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); } }
?>
<h4><?php echo __("Convocatorias: texto y banner de la página"); ?></h4>
<?php if($datos === false){ ?>
	<div class="alert alert-warning"><?php echo __("Las tablas de convocatorias aún no existen. Ejecute el script sql/2026-12-convocatorias.sql."); ?></div>
<?php }else{ $banner = isset($datos['banner']) ? trim((string)$datos['banner']) : ''; ?>
<form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo PATO; ?>convocatorias/datos_guardar/">
<div class="row"><div class="col-12">&nbsp;</div></div>
<div class="form-group row">
	<label for="descripcion" class="col-3"><?php echo __("Texto de introducción"); ?></label>
	<div class="col-7"><textarea id="descripcion" name="descripcion" rows="3" class="form-control"><?php echo cnv_dv(isset($datos['descripcion']) ? $datos['descripcion'] : ''); ?></textarea>
	<small class="form-text text-muted"><?php echo __("Va debajo del título «Convocatorias». Se guarda como texto simple."); ?></small></div>
</div>
<div class="form-group row">
	<label for="banner" class="col-3"><?php echo __("Banner"); ?></label>
	<div class="col-5">
		<input type="file" id="banner" name="banner" accept=".jpg,.jpeg,.png,.webp">
		<small class="form-text text-muted"><?php echo __("Opcional. Imagen horizontal (sugerido 1680 x 480 px). Si no hay banner, no se muestra."); ?></small>
		<?php if($banner !== ''){ ?>
		<div class="custom-control custom-checkbox mt-2"><input type="checkbox" class="custom-control-input" id="quitar_banner" name="quitar_banner" value="1"><label class="custom-control-label" for="quitar_banner"><?php echo __("Quitar el banner actual"); ?></label></div>
		<?php } ?>
	</div>
	<div class="col-4"><?php if($banner !== ''){ ?><img src="<?php echo cnv_dv($banner); ?>" alt="" style="max-height:90px;max-width:100%;border-radius:4px;"><?php } ?></div>
</div>
<div class="form-group row">
	<label for="banner_alt" class="col-3"><?php echo __("Texto alternativo del banner"); ?></label>
	<div class="col-7"><input id="banner_alt" name="banner_alt" type="text" maxlength="300" value="<?php echo cnv_dv(isset($datos['banner_alt']) ? $datos['banner_alt'] : ''); ?>" class="form-control">
	<small class="form-text text-muted"><?php echo __("Describe la imagen para lectores de pantalla. Déjelo vacío si es solo decorativa."); ?></small></div>
</div>
<div class="form-group row">
	<div class="col-3"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO; ?>convocatorias/"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
	<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
</div>
</form>
<?php } ?>

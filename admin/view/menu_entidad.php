<?php
// A·AS-6: logos y nombre de cada entidad en el encabezado
function mnu_e($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); }
$clave = strtolower(trim($sale['clave']));
?>
<h4><?php echo __("Encabezado") . ' ' . $entidades[$clave]; ?></h4>
<p class="text-muted"><?php echo __("Se usa cuando el visitante está en el contexto"); ?> <?php echo $entidades[$clave]; ?>. <?php echo __("Logo 1 es el de la entidad activa (va primero); logo 2, el de la otra entidad. Use imágenes blancas con fondo transparente (PNG o SVG), de unos 60 px de alto o más."); ?></p>

<form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo PATO; ?>menu/entidad_guardar/<?php echo $clave; ?>/">
<div class="row"><div class="col-12">&nbsp;</div></div>

<div class="form-group row">
	<label for="nombre" class="col-3"><?php echo __("Texto en el selector «Estás en:»"); ?></label>
	<div class="col-7"><input id="nombre" name="nombre" type="text" maxlength="60" value="<?php echo mnu_e($sale['nombre']); ?>" class="form-control" required></div>
</div>

<?php foreach(array('logo1' => __("Logo 1 (entidad activa)"), 'logo2' => __("Logo 2 (otra entidad)")) as $campo => $etq){ $img = trim((string)$sale[$campo]); ?>
<hr>
<div class="form-group row">
	<label for="<?php echo $campo; ?>" class="col-3"><?php echo $etq; ?></label>
	<div class="col-5">
		<input type="file" id="<?php echo $campo; ?>" name="<?php echo $campo; ?>" accept=".png,.svg,.jpg,.jpeg,.webp,.gif">
		<?php if($img !== ''){ ?>
		<div class="custom-control custom-checkbox mt-2">
			<input type="checkbox" class="custom-control-input" id="quitar_<?php echo $campo; ?>" name="quitar_<?php echo $campo; ?>" value="1">
			<label class="custom-control-label" for="quitar_<?php echo $campo; ?>"><?php echo __("Quitar (vuelve al logo institucional por defecto)"); ?></label>
		</div>
		<?php }else{ ?><small class="form-text text-muted"><?php echo __("Sin imagen: se usa el logo institucional por defecto (SVG de Ekon 7)."); ?></small><?php } ?>
	</div>
	<div class="col-4"><?php if($img !== ''){ ?><div style="background:#006C00;padding:10px;border-radius:6px;display:inline-block;"><img src="<?php echo mnu_e($img); ?>" alt="" style="height:48px;max-width:260px;"></div><?php } ?></div>
</div>
<div class="form-group row">
	<label for="<?php echo $campo; ?>_alt" class="col-3"><?php echo __("Texto alternativo"); ?></label>
	<div class="col-7"><input id="<?php echo $campo; ?>_alt" name="<?php echo $campo; ?>_alt" type="text" maxlength="250" value="<?php echo mnu_e($sale[$campo.'_alt']); ?>" class="form-control"></div>
</div>
<div class="form-group row">
	<label for="<?php echo $campo; ?>_url" class="col-3"><?php echo __("Vínculo del logo"); ?></label>
	<div class="col-7"><input id="<?php echo $campo; ?>_url" name="<?php echo $campo; ?>_url" type="text" maxlength="500" value="<?php echo mnu_e($sale[$campo.'_url']); ?>" class="form-control">
	<small class="form-text text-muted"><?php echo __("Ej.: /home?entidad=fnfh lleva al inicio con el contexto FNFH."); ?></small></div>
</div>
<?php } ?>

<div class="form-group row">
	<div class="col-3"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO; ?>menu/?entidad=<?php echo $clave; ?>"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
	<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
</div>
</form>

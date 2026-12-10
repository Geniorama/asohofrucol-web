<?php
// A·AS-7: datos de contacto y títulos del footer
function ftr_d($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); }
?>
<h4><?php echo __("Footer: datos de contacto y títulos"); ?></h4>
<?php if($datos === false){ ?>
	<div class="alert alert-warning"><?php echo __("Las tablas del footer aún no existen. Ejecute el script sql/2026-12-footer.sql."); ?></div>
<?php }else{ ?>
<p class="text-muted"><?php echo __("Un campo vacío no se muestra en el sitio (ni su título). Son comunes a ambas entidades."); ?></p>
<form class="form-horizontal" method="post" action="<?php echo PATO; ?>footer/datos_guardar/">
<?php foreach($campos as $k => $c){ $v = isset($datos[$k]) ? $datos[$k] : ''; ?>
<div class="form-group row">
	<label for="<?php echo $k; ?>" class="col-3"><?php echo __($c[0]); ?></label>
	<div class="col-7">
	<?php if($k === 'horario' || $k === 'direccion'){ ?>
		<textarea id="<?php echo $k; ?>" name="<?php echo $k; ?>" rows="3" maxlength="<?php echo (int)$c[1]; ?>" class="form-control"><?php echo ftr_d($v); ?></textarea>
	<?php }else{ ?>
		<input id="<?php echo $k; ?>" name="<?php echo $k; ?>" type="text" maxlength="<?php echo (int)$c[1]; ?>" value="<?php echo ftr_d($v); ?>" class="form-control">
	<?php } ?>
	</div>
</div>
<?php } ?>
<div class="form-group row">
	<div class="col-3"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO; ?>footer/"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
	<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
</div>
</form>
<?php } ?>

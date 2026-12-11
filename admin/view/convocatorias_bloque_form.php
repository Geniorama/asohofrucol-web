<?php
// A·AS-8 · G13: agregar / editar un bloque del detalle
if(!function_exists("cnv_bv")){ function cnv_bv($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); } }
$esNuevo = empty($sale['id']);
$forms = as_blq_json($sale['datos']);
while(count($forms) < 6) $forms[] = array('nombre' => '', 'plataforma' => '', 'url' => '');
$ayudaTitulo = array(
	'texto' => __("Título de la sección (ej. «1. Objeto de la convocatoria»). Opcional."),
	'tabla' => __("Título de la tabla. Opcional."),
	'imagen' => __("Pie de foto. Opcional."),
	'pdf' => __("Nombre del documento (ej. «Términos de referencia», «Adenda 1»). Se usa en el enlace de descarga."),
	'formularios' => __("Título de la sección (ej. «Formularios de inscripción»). Opcional."),
);
?>
<h4><?php echo $esNuevo ? __("Agregar bloque") : __("Editar bloque"); ?>: <?php echo __($tiposBloque[$tipo]); ?></h4>
<p class="text-muted"><?php echo cnv_bv((trim((string)$conv['numero']) !== '' ? 'Convocatoria '.$conv['numero'].' – ' : '').$conv['titulo']); ?></p>

<form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo PATO; ?>convocatorias/bloque_guardar/<?php echo (int)$conv['id']; ?>/<?php echo (int)$sale['id']; ?>/">
<input type="hidden" name="tipo" value="<?php echo cnv_bv($tipo); ?>">
<div class="row"><div class="col-12">&nbsp;</div></div>

<div class="form-group row">
	<label for="titulo" class="col-3"><?php echo $tipo === 'imagen' ? __("Pie de foto") : ($tipo === 'pdf' ? __("Nombre del documento") : __("Título")); ?></label>
	<div class="col-7"><input id="titulo" name="titulo" type="text" maxlength="300" value="<?php echo cnv_bv($sale['titulo']); ?>" class="form-control"<?php if($tipo === 'pdf') echo ' required'; ?>>
	<small class="form-text text-muted"><?php echo $ayudaTitulo[$tipo]; ?></small></div>
</div>

<?php if($tipo === 'imagen' || $tipo === 'pdf'){ ?>
<div class="form-group row">
	<label for="archivo" class="col-3"><?php echo $tipo === 'pdf' ? __("Archivo PDF") : __("Imagen"); ?></label>
	<div class="col-6">
		<input type="file" id="archivo" name="archivo" accept="<?php echo $tipo === 'pdf' ? '.pdf,application/pdf' : '.jpg,.jpeg,.png,.webp,.gif'; ?>">
		<?php if(trim((string)$sale['archivo']) === ''){ ?>
		<input name="archivo_url" type="text" maxlength="500" class="form-control mt-2" placeholder="<?php echo __("o pegue la dirección del archivo"); ?>">
		<?php } ?>
		<small class="form-text text-muted"><?php echo $tipo === 'pdf' ? __("PDF de máximo 30 MB. Se muestra con visor y enlace de descarga.") : __("JPG, PNG, WEBP o GIF de máximo 30 MB."); ?><?php if(trim((string)$sale['archivo']) !== '') echo ' '.__("Suba otro archivo solo si quiere reemplazar el actual."); ?></small>
	</div>
	<div class="col-3"><?php if(trim((string)$sale['archivo']) !== ''){ if($tipo === 'imagen'){ ?><img src="<?php echo cnv_bv($sale['archivo']); ?>" alt="" style="max-height:90px;max-width:100%;border-radius:4px;"><?php }else{ ?><a target="_blank" href="<?php echo cnv_bv($sale['archivo']); ?>"><i class="fas fa-file-pdf"></i> <?php echo cnv_bv(basename($sale['archivo'])); ?></a><?php } } ?></div>
</div>
<?php } ?>

<?php if($tipo === 'imagen'){ ?>
<div class="form-group row">
	<label for="alt" class="col-3"><?php echo __("Texto alternativo"); ?></label>
	<div class="col-7"><input id="alt" name="alt" type="text" maxlength="300" value="<?php echo cnv_bv($sale['alt']); ?>" class="form-control">
	<small class="form-text text-muted"><?php echo __("Describe la imagen para personas que usan lector de pantalla (accesibilidad). Ej.: «Mapa de los municipios beneficiados»."); ?></small></div>
</div>
<?php } ?>

<?php if($tipo === 'pdf'){ ?>
<div class="form-group row">
	<label class="col-3"><?php echo __("Actualización"); ?></label>
	<div class="col-7"><div class="custom-control custom-checkbox mt-1">
		<input type="checkbox" class="custom-control-input" id="actualizacion" name="actualizacion" value="1"<?php if(!empty($sale['actualizacion'])) echo ' checked'; ?>>
		<label class="custom-control-label" for="actualizacion"><?php echo __("Es una actualización (adenda, aclaración, resultados…): su nombre se lista en «Actualizaciones publicadas»"); ?></label>
	</div></div>
</div>
<?php } ?>

<?php if($tipo !== 'imagen'){ ?>
<div class="form-group row">
	<label for="contenido" class="col-3"><?php echo $tipo === 'texto' ? __("Contenido") : ($tipo === 'tabla' ? __("Tabla") : __("Texto introductorio")); ?></label>
	<div class="col-9"><textarea id="contenido" name="contenido" rows="8" class="form-control"><?php echo htmlspecialchars((string)$sale['contenido'], ENT_QUOTES, 'UTF-8'); ?></textarea>
	<small class="form-text text-muted"><?php
		if($tipo === 'tabla') echo __("Use el botón Tabla del editor. Marque la primera fila como encabezado (Propiedades de tabla > Encabezados). En celular la tabla se desplaza de lado.");
		elseif($tipo === 'texto') echo __("Puede usar negritas, listas numeradas o con viñetas, enlaces y subtítulos.");
		else echo __("Opcional.");
	?></small></div>
</div>
<?php } ?>

<?php if($tipo === 'formularios'){ ?>
<div class="form-group row">
	<label class="col-3"><?php echo __("Formularios"); ?></label>
	<div class="col-9">
		<small class="form-text text-muted mb-2"><?php echo __("Cada formulario se muestra como una tarjeta con el botón «Diligenciar formulario», que abre el enlace en una pestaña nueva. Las filas sin nombre o enlace no se muestran."); ?></small>
		<?php foreach($forms as $i => $f){ ?>
		<div class="form-row mb-1">
			<div class="col-4"><input name="form_nombre[]" type="text" maxlength="200" value="<?php echo cnv_bv(isset($f['nombre']) ? $f['nombre'] : ''); ?>" class="form-control form-control-sm" placeholder="<?php echo __("Nombre del formulario"); ?>" aria-label="<?php echo __("Nombre del formulario"); ?> <?php echo $i + 1; ?>"></div>
			<div class="col-3"><input name="form_plataforma[]" type="text" maxlength="80" list="cnv-plataformas" value="<?php echo cnv_bv(isset($f['plataforma']) ? $f['plataforma'] : ''); ?>" class="form-control form-control-sm" placeholder="<?php echo __("Plataforma"); ?>" aria-label="<?php echo __("Plataforma"); ?> <?php echo $i + 1; ?>"></div>
			<div class="col-5"><input name="form_url[]" type="url" maxlength="500" value="<?php echo cnv_bv(isset($f['url']) ? $f['url'] : ''); ?>" class="form-control form-control-sm" placeholder="https://forms.office.com/..." aria-label="<?php echo __("Enlace"); ?> <?php echo $i + 1; ?>"></div>
		</div>
		<?php } ?>
		<datalist id="cnv-plataformas"><option value="Microsoft Forms"><option value="Google Forms"><option value="Formulario web"></datalist>
	</div>
</div>
<?php } ?>

<div class="form-group row">
	<label for="estado" class="col-3"><?php echo __("Estado"); ?></label>
	<div class="col-4"><select name="estado" id="estado" class="custom-select">
		<option value="1"<?php if($sale['estado']) echo ' selected'; ?>><?php echo __("Visible"); ?></option>
		<option value="0"<?php if(!$sale['estado']) echo ' selected'; ?>><?php echo __("Oculto"); ?></option>
	</select></div>
</div>

<div class="form-group row">
	<div class="col-3"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO; ?>convocatorias/bloques/<?php echo (int)$conv['id']; ?>/"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
	<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
</div>
</form>

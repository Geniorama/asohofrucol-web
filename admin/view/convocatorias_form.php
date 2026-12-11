<?php
// A·AS-8 · G13: agregar / editar los datos generales de una convocatoria
if(!function_exists("cnv_v")){ function cnv_v($t){ return htmlspecialchars(html_entity_decode((string)$t, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); } }
function cnv_fh($f){ $f = trim((string)$f); $t = $f !== '' ? strtotime($f) : false; return $t ? array(date('Y-m-d', $t), date('H:i', $t) === '00:00' ? '' : date('H:i', $t)) : array('', ''); }
$esNuevo = empty($sale['id']);
$cierre = cnv_fh($sale['fecha_cierre']);
$prorroga = cnv_fh($sale['prorroga']);
$campos = as_blq_json($sale['campos']);
while(count($campos) < 8) $campos[] = array('etiqueta' => '', 'valor' => '');
$destino = trim((string)$sale['destino']) === 'pdf' ? 'pdf' : 'detalle';
$estMan = trim((string)$sale['estado_manual']);
?>
<h4><?php echo $esNuevo ? __("Agregar convocatoria") : __("Editar convocatoria"); ?></h4>
<?php if(!$esNuevo){ ?><p><a href="<?php echo PATO; ?>convocatorias/bloques/<?php echo (int)$sale['id']; ?>/"><i class="fas fa-th-list"></i> <?php echo __("Ir al contenido del detalle (bloques)"); ?></a></p><?php } ?>

<form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo PATO; ?>convocatorias/<?php echo $accion; ?>/<?php echo $esNuevo ? '' : (int)$sale['id'].'/'; ?>">
<div class="row"><div class="col-12">&nbsp;</div></div>

<div class="form-group row">
	<label for="numero" class="col-3"><?php echo __("Número"); ?></label>
	<div class="col-3"><input id="numero" name="numero" type="text" maxlength="40" value="<?php echo cnv_v($sale['numero']); ?>" class="form-control" placeholder="047-2026"></div>
	<div class="col-4"><small class="form-text text-muted"><?php echo __("Opcional. Se muestra como «Convocatoria 047-2026 – Título»."); ?></small></div>
</div>

<div class="form-group row">
	<label for="titulo" class="col-3"><?php echo __("Título"); ?></label>
	<div class="col-7"><input id="titulo" name="titulo" type="text" maxlength="400" value="<?php echo cnv_v($sale['titulo']); ?>" class="form-control" required></div>
</div>

<div class="form-group row">
	<label for="descripcion" class="col-3"><?php echo __("Descripción corta"); ?></label>
	<div class="col-7"><textarea id="descripcion" name="descripcion" rows="3" class="form-control"><?php echo cnv_v($sale['descripcion']); ?></textarea>
	<small class="form-text text-muted"><?php echo __("Se guarda como texto simple (sin formato). Aparece en el listado y en el encabezado del detalle."); ?></small></div>
</div>

<div class="form-group row">
	<label for="tipo_id" class="col-3"><?php echo __("Tipo"); ?></label>
	<div class="col-4"><select id="tipo_id" name="tipo_id" class="custom-select">
		<option value="0"><?php echo __("Sin tipo"); ?></option>
		<?php foreach($tipos as $t){ ?><option value="<?php echo (int)$t['id']; ?>"<?php if((int)$sale['tipo_id'] === (int)$t['id']) echo ' selected'; ?>><?php echo cnv_v($t['nombre']); ?><?php if(!$t['estado']) echo ' ('.__("inactivo").')'; ?></option><?php } ?>
	</select></div>
	<div class="col-3"><a class="btn btn-link" href="<?php echo PATO; ?>convocatorias/tipos/"><?php echo __("Administrar tipos"); ?></a></div>
</div>

<div class="form-group row">
	<label for="fecha" class="col-3"><?php echo __("Fecha de publicación"); ?></label>
	<div class="col-3"><input id="fecha" name="fecha" type="date" value="<?php echo cnv_v(substr((string)$sale['fecha'], 0, 10)); ?>" class="form-control" required></div>
	<div class="col-4"><small class="form-text text-muted"><?php echo __("Ordena el listado y define el año del filtro."); ?></small></div>
</div>

<div class="form-group row">
	<label for="cierre_fecha" class="col-3"><?php echo __("Fecha de cierre"); ?></label>
	<div class="col-3"><input id="cierre_fecha" name="cierre_fecha" type="date" value="<?php echo $cierre[0]; ?>" class="form-control"></div>
	<div class="col-2"><input id="cierre_hora" name="cierre_hora" type="time" value="<?php echo $cierre[1]; ?>" class="form-control" aria-label="<?php echo __("Hora de cierre"); ?>"></div>
	<div class="col-3"><small class="form-text text-muted"><?php echo __("Sin hora, cierra al final del día. Vacía = sin cierre (Vigente)."); ?></small></div>
</div>

<div class="form-group row">
	<label for="prorroga_fecha" class="col-3"><?php echo __("Prórroga"); ?></label>
	<div class="col-3"><input id="prorroga_fecha" name="prorroga_fecha" type="date" value="<?php echo $prorroga[0]; ?>" class="form-control"></div>
	<div class="col-2"><input id="prorroga_hora" name="prorroga_hora" type="time" value="<?php echo $prorroga[1]; ?>" class="form-control" aria-label="<?php echo __("Hora de la prórroga"); ?>"></div>
	<div class="col-3"><small class="form-text text-muted"><?php echo __("Si se llena, reemplaza la fecha de cierre."); ?></small></div>
</div>

<div class="form-group row">
	<label for="estado_manual" class="col-3"><?php echo __("Estado"); ?></label>
	<div class="col-4"><select id="estado_manual" name="estado_manual" class="custom-select">
		<option value="auto"<?php if($estMan === 'auto' || $estMan === '') echo ' selected'; ?>><?php echo __("Automático según la fecha de cierre"); ?></option>
		<option value="vigente"<?php if($estMan === 'vigente') echo ' selected'; ?>><?php echo __("Vigente (fijo)"); ?></option>
		<option value="cerrada"<?php if($estMan === 'cerrada') echo ' selected'; ?>><?php echo __("Cerrada (fijo)"); ?></option>
	</select></div>
</div>

<div class="form-group row">
	<label class="col-3"><?php echo __("Información adicional"); ?></label>
	<div class="col-7">
		<small class="form-text text-muted mb-2"><?php echo __("Opcional: dirigido a, ubicación, vacantes, contrato, remuneración… Las filas vacías no se muestran. La fecha de cierre y la prórroga se agregan solas."); ?></small>
		<datalist id="cnv-sugerencias"><?php foreach($sugerencias as $s){ ?><option value="<?php echo cnv_v($s); ?>"><?php } ?></datalist>
		<?php foreach($campos as $i => $cp){ ?>
		<div class="form-row mb-1">
			<div class="col-4"><input name="campo_etiqueta[]" type="text" maxlength="80" list="cnv-sugerencias" value="<?php echo cnv_v(isset($cp['etiqueta']) ? $cp['etiqueta'] : ''); ?>" class="form-control form-control-sm" placeholder="<?php echo __("Etiqueta"); ?>" aria-label="<?php echo __("Etiqueta"); ?> <?php echo $i + 1; ?>"></div>
			<div class="col-8"><input name="campo_valor[]" type="text" maxlength="300" value="<?php echo cnv_v(isset($cp['valor']) ? $cp['valor'] : ''); ?>" class="form-control form-control-sm" placeholder="<?php echo __("Valor"); ?>" aria-label="<?php echo __("Valor"); ?> <?php echo $i + 1; ?>"></div>
		</div>
		<?php } ?>
	</div>
</div>

<div class="form-group row">
	<label class="col-3"><?php echo __("Al hacer clic en el listado"); ?></label>
	<div class="col-7">
		<div class="custom-control custom-radio"><input type="radio" class="custom-control-input" id="destino_detalle" name="destino" value="detalle"<?php if($destino === 'detalle') echo ' checked'; ?>><label class="custom-control-label" for="destino_detalle"><?php echo __("Abrir la página de detalle (con los bloques de contenido)"); ?></label></div>
		<div class="custom-control custom-radio"><input type="radio" class="custom-control-input" id="destino_pdf" name="destino" value="pdf"<?php if($destino === 'pdf') echo ' checked'; ?>><label class="custom-control-label" for="destino_pdf"><?php echo __("Abrir directamente un PDF"); ?></label></div>
	</div>
</div>

<div class="form-group row cnv-solo-pdf">
	<label for="pdf_archivo" class="col-3"><?php echo __("PDF de la convocatoria"); ?></label>
	<div class="col-7">
		<input type="file" id="pdf_archivo" name="pdf_archivo" accept=".pdf,application/pdf">
		<input id="pdf_url" name="pdf_url" type="text" maxlength="500" value="<?php echo cnv_v($sale['pdf_url']); ?>" class="form-control mt-2" placeholder="<?php echo __("o pegue la dirección del PDF"); ?>">
		<small class="form-text text-muted"><?php echo __("Si sube un archivo, reemplaza la dirección. Máximo 30 MB."); ?></small>
	</div>
</div>

<div class="form-group row">
	<label class="col-3"><?php echo __("Publicación"); ?></label>
	<div class="col-7"><div class="custom-control custom-checkbox mt-1">
		<input type="checkbox" class="custom-control-input" id="publicado" name="publicado" value="1"<?php if(!empty($sale['publicado'])) echo ' checked'; ?>>
		<label class="custom-control-label" for="publicado"><?php echo __("Publicada (visible en el sitio)"); ?></label>
	</div></div>
</div>

<div class="form-group row">
	<div class="col-3"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO; ?>convocatorias/"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
	<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
</div>
</form>

<script type="application/javascript">
$(function(){
	function dst(){ $(".cnv-solo-pdf").toggle($("#destino_pdf").is(":checked")); }
	$("input[name=destino]").on("change", dst); dst();
});
</script>

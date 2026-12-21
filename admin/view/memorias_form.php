<?php
// A·AS-13 · AD01: agregar / editar un evento de Memorias de eventos
$esNuevo = empty($sale['id']);
$conf = as_mem_conferencias($sale['conferencias']);
if(!$conf) $conf[] = array('titulo' => '', 'conferencistas' => '');
?>
<h4><?php echo $esNuevo ? __("Agregar evento") : __("Editar evento"); ?></h4>

<form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo PATO; ?>memorias/<?php echo $accion; ?>/<?php echo $esNuevo ? '' : (int)$sale['id'].'/'; ?>">
<div class="row"><div class="col-12">&nbsp;</div></div>

<div class="form-group row">
	<label for="anio" class="col-3"><?php echo __("Año"); ?></label>
	<div class="col-2"><input id="anio" name="anio" type="number" min="1900" max="2100" value="<?php echo (int)$sale['anio'] ? (int)$sale['anio'] : ''; ?>" class="form-control"></div>
</div>

<div class="form-group row">
	<label for="titulo" class="col-3"><?php echo __("Título del evento"); ?></label>
	<div class="col-7"><input id="titulo" name="titulo" type="text" maxlength="300" value="<?php echo as_mem_t($sale['titulo']); ?>" class="form-control" placeholder="II Seminario de Plátano" required></div>
</div>

<div class="form-group row">
	<label for="pdf_archivo" class="col-3"><?php echo __("PDF de memorias"); ?></label>
	<div class="col-7">
		<input type="file" id="pdf_archivo" name="pdf_archivo" accept=".pdf,application/pdf">
		<input id="pdf_url" name="pdf_url" type="text" maxlength="500" value="<?php echo as_mem_t($sale['pdf_url']); ?>" class="form-control mt-2" placeholder="<?php echo __("o pegue el enlace del PDF"); ?>">
		<small class="form-text text-muted"><?php echo __("Si sube un archivo, reemplaza el enlace. Máximo 30 MB. Vacío = no se muestra el enlace."); ?></small>
		<?php if(trim((string)$sale['pdf_url']) !== ''){ ?><small class="form-text"><a target="_blank" href="<?php echo as_mem_t($sale['pdf_url']); ?>"><?php echo __("Ver el PDF actual"); ?></a></small><?php } ?>
	</div>
</div>

<div class="form-group row">
	<label class="col-3"><?php echo __("Conferencias y conferencistas"); ?></label>
	<div class="col-7">
		<small class="form-text text-muted mb-2"><?php echo __("Un conferencista por línea, por ejemplo «Carolina Vela – Coordinadora Comercial PNFH». Las conferencias vacías no se guardan. Sin conferencias, no se muestra el acordeón."); ?></small>
		<div id="mem-confs">
		<?php foreach($conf as $i => $c){ ?>
			<div class="card card-body p-2 mb-2 mem-conf">
				<div class="d-flex mb-1">
					<input name="conf_titulo[]" type="text" maxlength="400" value="<?php echo as_mem_t(isset($c['titulo']) ? $c['titulo'] : ''); ?>" class="form-control form-control-sm" placeholder="<?php echo __("Conferencia 1: Título de la conferencia"); ?>" aria-label="<?php echo __("Título de la conferencia"); ?>">
					<button type="button" class="btn btn-default btn-sm ml-1 mem-quitar" title="<?php echo __("Quitar conferencia"); ?>"><i class="fas fa-times"></i></button>
				</div>
				<textarea name="conf_personas[]" rows="3" class="form-control form-control-sm sin-editor" placeholder="<?php echo __("Nombre – Cargo (uno por línea)"); ?>" aria-label="<?php echo __("Conferencistas"); ?>"><?php echo as_mem_t(isset($c['conferencistas']) ? $c['conferencistas'] : ''); ?></textarea>
			</div>
		<?php } ?>
		</div>
		<button type="button" class="btn btn-secondary btn-sm" id="mem-agregar"><i class="fas fa-plus"></i> <?php echo __("Agregar conferencia"); ?></button>
	</div>
</div>

<div class="form-group row">
	<label for="video_url" class="col-3"><?php echo __("Video(s) de YouTube"); ?></label>
	<div class="col-7">
		<textarea id="video_url" name="video_url" rows="3" maxlength="500" class="form-control sin-editor" placeholder="https://www.youtube.com/watch?v=..."><?php echo as_mem_t($sale['video_url']); ?></textarea>
		<small class="form-text text-muted"><?php echo __("Pegue el enlace del video (youtube.com o youtu.be). Si el evento tiene varios (por ejemplo, uno por día), uno por línea. Vacío = no se muestra el acordeón del video."); ?></small>
	</div>
</div>

<div class="form-group row">
	<label class="col-3"><?php echo __("En el sitio"); ?></label>
	<div class="col-7"><div class="custom-control custom-checkbox mt-1">
		<input type="checkbox" class="custom-control-input" id="estado" name="estado" value="1"<?php if(!empty($sale['estado'])) echo ' checked'; ?>>
		<label class="custom-control-label" for="estado"><?php echo __("Visible en la Biblioteca"); ?></label>
	</div></div>
</div>

<div class="form-group row">
	<div class="col-3"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO; ?>memorias/"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
	<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
</div>
</form>

<script type="application/javascript">
$(function(){
	$("#mem-agregar").on("click", function(){
		var n = $("#mem-confs .mem-conf").first().clone();
		n.find("input, textarea").val("");
		$("#mem-confs").append(n);
		n.find("input").trigger("focus");
	});
	$("#mem-confs").on("click", ".mem-quitar", function(){
		var c = $(this).closest(".mem-conf");
		if($("#mem-confs .mem-conf").length > 1) c.remove(); else c.find("input, textarea").val("");
	});
});
</script>

<?php
// A·AS-13 · AD01: agregar / editar un evento de Memorias de eventos
$esNuevo = empty($sale['id']);
$cont = as_mem_contenido($sale);
$confVacia = array('titulo' => '', 'conferencistas' => '');
$diaVacio = array('nombre' => '', 'conferencias' => array($confVacia), 'videos' => '');
$dias = $cont['dias'] ? $cont['dias'] : array($diaVacio);

// $i y $j son índices del formulario; en las plantillas de JS van como __I__ y __J__
$pintarConf = function($i, $j, $c){ $n = 'dia['.$i.'][conf]['.$j.']'; ?>
			<div class="card card-body p-2 mb-2 mem-conf">
				<div class="d-flex mb-1">
					<input name="<?php echo $n; ?>[titulo]" type="text" maxlength="400" value="<?php echo as_mem_t($c['titulo']); ?>" class="form-control form-control-sm" placeholder="<?php echo __("Conferencia 1: Título de la conferencia"); ?>" aria-label="<?php echo __("Título de la conferencia"); ?>">
					<button type="button" class="btn btn-default btn-sm ml-1 mem-quitar" title="<?php echo __("Quitar conferencia"); ?>"><i class="fas fa-times"></i></button>
				</div>
				<textarea name="<?php echo $n; ?>[personas]" rows="3" class="form-control form-control-sm sin-editor mem-rico" aria-label="<?php echo __("Conferencistas"); ?>"><?php echo htmlspecialchars($c['conferencistas'], ENT_QUOTES, 'UTF-8'); ?></textarea>
			</div>
<?php };
$pintarDia = function($i, $d) use ($pintarConf, $confVacia){ ?>
		<div class="card mb-3 mem-dia" data-i="<?php echo $i; ?>">
			<div class="card-header d-flex p-2">
				<input name="dia[<?php echo $i; ?>][nombre]" type="text" maxlength="150" value="<?php echo as_mem_t($d['nombre']); ?>" class="form-control mem-dia-nombre" placeholder="<?php echo __("Nombre del día, por ejemplo «Día 1» (opcional si el evento es de un solo día)"); ?>" aria-label="<?php echo __("Nombre del día"); ?>">
				<button type="button" class="btn btn-default btn-sm ml-1 mem-mover-dia" data-dir="subir" title="<?php echo __("Subir día"); ?>" aria-label="<?php echo __("Subir día"); ?>"><i class="fas fa-arrow-up"></i></button>
				<button type="button" class="btn btn-default btn-sm ml-1 mem-mover-dia" data-dir="bajar" title="<?php echo __("Bajar día"); ?>" aria-label="<?php echo __("Bajar día"); ?>"><i class="fas fa-arrow-down"></i></button>
				<button type="button" class="btn btn-default btn-sm ml-1 mem-quitar-dia" title="<?php echo __("Quitar día"); ?>"><i class="fas fa-trash"></i></button>
			</div>
			<div class="card-body p-2">
				<div class="mem-confs"><?php foreach($d['conferencias'] ? $d['conferencias'] : array($confVacia) as $j => $c) $pintarConf($i, $j, $c); ?></div>
				<button type="button" class="btn btn-secondary btn-sm mem-agregar"><i class="fas fa-plus"></i> <?php echo __("Agregar conferencia"); ?></button>
				<div class="mt-3">
					<label class="mb-1" for="mem-videos-<?php echo $i; ?>"><?php echo __("Video(s) de YouTube"); ?></label>
					<textarea id="mem-videos-<?php echo $i; ?>" name="dia[<?php echo $i; ?>][videos]" rows="2" class="form-control form-control-sm sin-editor" placeholder="https://www.youtube.com/watch?v=..."><?php echo as_mem_t($d['videos']); ?></textarea>
					<small class="form-text text-muted"><?php echo __("Un enlace por línea. Vacío = no se muestra video."); ?></small>
				</div>
			</div>
		</div>
<?php };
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
	<label for="pdf_archivo" class="col-3"><?php echo __("PDF de memorias (opcional)"); ?></label>
	<div class="col-7">
		<input type="file" id="pdf_archivo" name="pdf_archivo" accept=".pdf,application/pdf">
		<input id="pdf_url" name="pdf_url" type="text" maxlength="500" value="<?php echo as_mem_t($sale['pdf_url']); ?>" class="form-control mt-2" placeholder="<?php echo __("o pegue la dirección de un PDF ya publicado"); ?>">
		<small class="form-text text-muted"><?php echo __("Si sube un archivo, reemplaza la dirección. Máximo 30 MB. Vacío = no aparece en el sitio."); ?></small>
		<?php if(as_mem_url($sale['pdf_url']) !== ''){ ?><small class="form-text"><a target="_blank" href="<?php echo as_mem_t(as_mem_url($sale['pdf_url'])); ?>"><?php echo __("Ver el PDF actual"); ?></a></small><?php } ?>
	</div>
</div>

<div class="form-group row">
	<label for="enlace" class="col-3"><?php echo __("Enlace de memorias (opcional)"); ?></label>
	<div class="col-7">
		<input id="enlace" name="enlace" type="text" maxlength="500" value="<?php echo as_mem_t($cont['enlace']); ?>" class="form-control" placeholder="https://...">
		<small class="form-text text-muted"><?php echo __("Para memorias publicadas en una página o carpeta en línea en vez de un PDF. Vacío = no aparece en el sitio."); ?></small>
	</div>
</div>

<div class="form-group row">
	<label class="col-3"><?php echo __("Conferencias, conferencistas y videos"); ?></label>
	<div class="col-7">
		<small class="form-text text-muted mb-2"><?php echo __("Un conferencista por línea. Seleccione el texto para ponerlo en negrilla o agregarle un enlace. Si el evento tiene varios días, use «Agregar día»: cada día sale en el sitio como su propio acordeón. Lo que quede vacío no se guarda ni se muestra."); ?></small>
		<div id="mem-dias"><?php foreach($dias as $i => $d) $pintarDia($i, $d); ?></div>
		<button type="button" class="btn btn-primary btn-sm" id="mem-agregar-dia"><i class="fas fa-calendar-plus"></i> <?php echo __("Agregar día"); ?></button>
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

<template id="mem-tpl-conf"><?php $pintarConf('__I__', '__J__', $confVacia); ?></template>
<template id="mem-tpl-dia"><?php $pintarDia('__I__', $diaVacio); ?></template>

<script type="application/javascript">
$(function(){
	// Índices que nunca se repiten: cada caja tiene un name único y su propio editor
	var sig = 1000;
	function crear(tpl, i){
		return $($.trim($(tpl).html().replace(/__I__/g, i).replace(/__J__/g, sig++)));
	}
	// Editor mínimo (negrilla y enlaces). Se monta sobre cada caja nueva, nunca se clona
	function editor(cont){
		cont.find("textarea.mem-rico").each(function(){
			CKEDITOR.replace(this, {
				toolbar: [["Bold", "Link", "Unlink", "RemoveFormat"]],
				allowedContent: "strong b em i br; a[!href,target]",
				enterMode: CKEDITOR.ENTER_BR,
				removePlugins: "elementspath",
				height: 90
			});
		});
	}
	// Desmonta los editores; al destruirlos, el texto escrito vuelve a su caja
	function desmontar(cont){
		cont.find("textarea.mem-rico").each(function(){
			var e = CKEDITOR.instances[this.name];
			if(e) e.destroy();
		});
	}
	function quitar(cont){
		desmontar(cont);
		cont.remove();
	}
	// Las flechas solo se ven si hay a dónde mover
	function flechas(){
		var d = $("#mem-dias .mem-dia");
		d.each(function(k){
			$(this).find(".mem-mover-dia[data-dir=subir]").toggle(k > 0);
			$(this).find(".mem-mover-dia[data-dir=bajar]").toggle(k < d.length - 1);
		});
	}
	function agregarConf(dia){
		var n = crear("#mem-tpl-conf", dia.data("i"));
		dia.find(".mem-confs").append(n);
		editor(n);
		return n;
	}
	function agregarDia(){
		var n = crear("#mem-tpl-dia", sig++);
		$("#mem-dias").append(n);
		editor(n);
		flechas();
		return n;
	}

	editor($("#mem-dias"));
	flechas();

	$("#mem-dias").on("click", ".mem-agregar", function(){
		agregarConf($(this).closest(".mem-dia")).find("input").trigger("focus");
	});
	$("#mem-dias").on("click", ".mem-quitar", function(){
		var dia = $(this).closest(".mem-dia");
		quitar($(this).closest(".mem-conf"));
		if(!dia.find(".mem-conf").length) agregarConf(dia);
	});
	$("#mem-agregar-dia").on("click", function(){
		// Al pasar a varios días, el primero también necesita nombre
		$("#mem-dias .mem-dia-nombre").each(function(k){ if($.trim(this.value) === "") this.value = "Día " + (k + 1); });
		var n = agregarDia();
		n.find(".mem-dia-nombre").val("Día " + $("#mem-dias .mem-dia").length).trigger("focus");
	});
	// El iframe del editor se pierde al mover su caja: se desmonta antes y se monta después
	$("#mem-dias").on("click", ".mem-mover-dia", function(){
		var subir = $(this).data("dir") === "subir", dia = $(this).closest(".mem-dia");
		var otro = subir ? dia.prev(".mem-dia") : dia.next(".mem-dia");
		if(!otro.length) return;
		desmontar(dia);
		if(subir) dia.insertBefore(otro); else dia.insertAfter(otro);
		editor(dia);
		flechas();
	});
	$("#mem-dias").on("click", ".mem-quitar-dia", function(){
		if(!confirm("<?php echo __("¿Quitar este día con sus conferencias y videos?"); ?>")) return;
		quitar($(this).closest(".mem-dia"));
		if(!$("#mem-dias .mem-dia").length) agregarDia();
		flechas();
	});
});
</script>

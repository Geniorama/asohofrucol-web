
<h4><?php echo __("Nuevo Evento"); ?></h4>

<form id="eventos-agregando" name="eventos-agregando" class="form-horizontal" method="post" action="<?php echo PATO; ?>eventos/agregando/" enctype="multipart/form-data">

<div class="row"><div class="col-12">&nbsp;</div></div>

<div class="row">
	<div class="col-12">


<div class="form-group row">
<label for="titulo" class="col-2"><?php echo __("Titulo"); ?></label>
<div class="col-7"><input id="titulo" name="titulo" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Titulo"); ?>" /></div>
</div>


<div class="form-group row">
<label for="subtitulo" class="col-2"><?php echo __("Subtitulo"); ?></label>
<div class="col-7"><input id="subtitulo" name="subtitulo" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Subtitulo"); ?>" /></div>
</div>
<div class="form-group row">
<label for="subtitulo" class="col-2"><?php echo __("Lugar"); ?></label>
<div class="col-7"><input id="lugar" name="lugar" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el lugar"); ?>" /></div>
</div>
<div class="form-group row">
<label for="subtitulo" class="col-2"><?php echo __("Rango Fechas Evento"); ?></label>
<div class="col-7"><input id="fecha1" name="fecha1" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba Rango Fechas Evento"); ?>" /></div>
</div>
<div class="form-group row">
<label for="subtitulo" class="col-2"><?php echo __("Hora"); ?></label>
<div class="col-7"><input id="hora" name="hora" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la hora"); ?>" /></div>
</div>


<div class="form-group row">
<label for="img" class="col-3"><?php echo __("Img"); ?></label>
<div class="col-9"><input type="file" id="img" name="img" accept="image/*" /></div>
</div>
<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Etiqueta alt img"); ?></label>
				<div class="col-7"><input id="alt1" name="alt1" type="text"  class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Etiqueta"); ?>" required /></div>
			</div>

<?php $asColorDefecto = "#6C60EA"; include("view/_color_encabezado.php"); ?>

<div class="form-group row">
<label for="texto" class="col-2"><?php echo __("Texto"); ?></label>
<div class="col-7"><textarea id="texto" name="texto" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Texto"); ?>"></textarea></div>
</div>


<div class="form-group row">
<label for="fecha" class="col-2"><?php echo __("Fecha"); ?></label>
<div class="col-7"><input id="fecha" name="fecha" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Fecha"); ?>" /></div>
</div>


<div class="form-group row">
<label for="etiqueta" class="col-2"><?php echo __("Etiqueta"); ?></label>
<div class="col-7"><input id="etiqueta" name="etiqueta" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Etiqueta"); ?>" /></div>
</div>
<div class="form-group row">
<label for="etiqueta" class="col-2"><?php echo __("Autor"); ?></label>
<div class="col-7"><input id="autor" name="autor" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba El autor"); ?>" /></div>
</div>



<div class="form-group row">
<label for="estado" class="col-2"><?php echo __("Estado"); ?></label>
<div class="col-7"><select name="estado" id="estado" class="custom-select">
			<option value="1" selected="selected"><?php echo __("Activo"); ?></option>
			<option value="0"><?php echo __("Inactivo"); ?></option>
		</select></div>
</div>


<div class="form-group row">
	<div class="col-2"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO.MODULO; ?>"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
	<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2" data-loading-text="Verificando..."><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
</div>

	</div>
</div>

</form>

<script type="application/javascript">
var pavem=0;
$(function(){
	
	$("#fecha").datepicker(dateconf);

	$("#eventos-agregando").submit(function(){
		var err=0;$(".has-error").removeClass("has-error");$(".popover").hide();$("[type=submit]").button("loading");

		if(err==0){return true;}else{$("[type=submit]").button("reset");return false;}
	});
});
</script>
<h4><?php echo __("Editar Evento"); ?></h4>

<form id="eventos-editando" name="eventos-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>eventos/editando/<?php echo $this->valor[0]; ?>/" enctype="multipart/form-data">

<div class="row"><div class="col-12">&nbsp;</div></div>

<div class="row">
	<div class="col-12">


<div class="form-group row">
<label for="titulo" class="col-3"><?php echo __("Titulo"); ?></label>
<div class="col-7"><input id="titulo" name="titulo" type="text" value="<?php echo $sale->fields["titulo"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Titulo"); ?>" /></div>
</div>


<div class="form-group row">
<label for="subtitulo" class="col-3"><?php echo __("Subtitulo"); ?></label>
<div class="col-7"><input id="subtitulo" name="subtitulo" type="text" value="<?php echo $sale->fields["subtitulo"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Subtitulo"); ?>" /></div>
</div>
<div class="form-group row">
<label for="subtitulo" class="col-3"><?php echo __("Lugar"); ?></label>
<div class="col-7"><input id="lugar" name="lugar" type="text" value="<?php echo $sale->fields["lugar"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el lugar"); ?>" /></div>
</div>
<div class="form-group row">
<label for="subtitulo" class="col-3"><?php echo __("Rango Fechas Evento"); ?></label>
<div class="col-7"><input id="fecha1" name="fecha1" type="text" class="form-control" value="<?php echo $sale->fields["fecha1"]; ?>" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba Rango Fechas Evento"); ?>" /></div>
</div>
<div class="form-group row">
<label for="subtitulo" class="col-3"><?php echo __("Hora"); ?></label>
<div class="col-7"><input id="hora" name="hora" type="text" class="form-control" value="<?php echo $sale->fields["hora"]; ?>" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la hora"); ?>" /></div>
</div>

<div class="form-group row">
<label for="img" class="col-3"><?php echo __("Img"); ?></label>
<div class="col-6"><input type="file" id="img" name="img" accept="image/*" /></div>
<div class="col-3"><?php if(isset($sale->fields["img"]) && !empty($sale->fields["img"])){ ?><img src="<?php echo $sale->fields["img"]; ?>" class="img-fluid" /><?php }else{echo "No hay imagen";} ?></div>
</div>
<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Etiqueta alt img"); ?></label>
				<div class="col-7"><input id="alt1" name="alt1" type="text" value="<?php echo $sale->fields["alt1"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Etiqueta"); ?>" required /></div>
			</div>

<?php $asColorDefecto = "#6C60EA"; include("view/_color_encabezado.php"); ?>

<div class="form-group row">
<label for="texto" class="col-3"><?php echo __("Texto"); ?></label>
<div class="col-7"><textarea id="texto" name="texto" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Texto"); ?>"><?php echo $sale->fields["texto"]; ?></textarea></div>
</div>


<div class="form-group row">
<label for="fecha" class="col-3"><?php echo __("Fecha"); ?></label>
<div class="col-7"><input id="fecha" name="fecha" type="text" value="<?php echo $sale->fields["fecha"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Fecha"); ?>" /></div>
</div>


<div class="form-group row">
<label for="etiqueta" class="col-3"><?php echo __("Etiqueta"); ?></label>
<div class="col-7"><input id="etiqueta" name="etiqueta" type="text" class="form-control" value="<?php echo $sale->fields["etiqueta"]; ?>" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Etiqueta"); ?>" /></div>
</div>
<div class="form-group row">
<label for="etiqueta" class="col-3"><?php echo __("Autor"); ?></label>
<div class="col-7"><input id="autor" name="autor" type="text" class="form-control" value="<?php echo $sale->fields["autor"]; ?>" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba El autor"); ?>" /></div>
</div>



<div class="form-group row">
<label for="estado" class="col-3"><?php echo __("Estado"); ?></label>
<div class="col-7"><select name="estado" id="estado" class="custom-select">
			<option value="1"<?php if($sale->fields["estado"]) { ?> selected="selected"<?php } ?>><?php echo __("Activo"); ?></option>
			<option value="0"<?php if(!$sale->fields["estado"]){ ?> selected="selected"<?php } ?>><?php echo __("Inactivo"); ?></option>
		</select></div>
</div>


<div class="form-group row">
	<div class="col-3"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO.MODULO; ?>"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
	<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2" data-loading-text="Verificando..."><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
</div>

	</div>
</div>

</form>

<script type="application/javascript">
var pavem=0;
$(function(){
	
	$("#fecha").datepicker(dateconf);

	$("#eventos-editando").submit(function(){
		var err=0;$(".has-error").removeClass("has-error");$(".popover").hide();$("[type=submit]").button("loading");


		if(err==0){return true;}else{$("[type=submit]").button("reset");return false;}
	});
});
</script>
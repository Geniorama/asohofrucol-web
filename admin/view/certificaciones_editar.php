<h4><?php echo __("Editar Certificacion"); ?></h4>

<form id="certificaciones-editando" name="certificaciones-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>certificaciones/editando/<?php echo $this->valor[0]; ?>/" enctype="multipart/form-data">

<div class="row"><div class="col-12">&nbsp;</div></div>

<div class="row">
	<div class="col-12">


<div class="form-group row">
<label for="titulo" class="col-3"><?php echo __("Titulo"); ?></label>
<div class="col-7"><input id="titulo" name="titulo" type="text" value="<?php echo $sale->fields["titulo"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Titulo"); ?>" required /></div>
</div>

<div class="form-group row">
<label for="img" class="col-3"><?php echo __("Imagen Certificado"); ?></label>
<div class="col-6"><input type="file" id="img" name="img" accept="image/*" /></div>
<div class="col-3"><?php if(isset($sale->fields["img"]) && !empty($sale->fields["img"])){ ?><img src="<?php echo $sale->fields["img"]; ?>" class="img-fluid" /><?php }else{echo "No hay imagen";} ?></div>
</div>
<div class="form-group row">
<label for="img" class="col-3"><?php echo __("Imagen Certificado Logo"); ?></label>
<div class="col-6"><input type="file" id="imghome" name="imghome" accept="image/*" /></div>
<div class="col-3"><?php if(isset($sale->fields["imghome"]) && !empty($sale->fields["imghome"])){ ?><img src="<?php echo $sale->fields["imghome"]; ?>" class="img-fluid" /><?php }else{echo "No hay imagen";} ?></div>
</div>
<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Etiqueta Img alt"); ?></label>
				<div class="col-7"><input id="alt1" name="alt1" type="text" value="<?php echo $sale->fields["alt1"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Etiqueta"); ?>" required /></div>
			</div>
<div class="form-group row">
<label for="titulo" class="col-3"><?php echo __("Orden"); ?></label>
<div class="col-7"><input id="orden" name="orden" type="number" value="<?php echo $sale->fields["orden"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Orden"); ?>" required /></div>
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
	
	$("#certificaciones-editando").submit(function(){
		var err=0;$(".has-error").removeClass("has-error");$(".popover").hide();$("[type=submit]").button("loading");


		if($("#titulo").val()==""){
			if(err==0)$("#titulo").focus();err++;$("#titulo").addClass("has-error").popover("show").parent("div").addClass("has-error");}


		if(err==0){return true;}else{$("[type=submit]").button("reset");return false;}
	});
});
</script>
<h4><?php echo __("Editar Estadistica"); ?></h4>

<form id="estadisticas-editando" name="estadisticas-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>estadisticas/editando/<?php echo $this->valor[0]; ?>/" enctype="multipart/form-data">

<div class="row"><div class="col-12">&nbsp;</div></div>

<div class="row">
	<div class="col-12">


<div class="form-group row">
<label for="ano" class="col-3"><?php echo __("Año"); ?></label>
<div class="col-7"><input id="ano" name="ano" type="text" value="<?php echo $sale->fields["ano"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Año"); ?>" required /></div>
</div>


<div class="form-group row">
<label for="areasembrada" class="col-3"><?php echo __("Area sembrada"); ?></label>
<div class="col-7"><input id="areasembrada" name="areasembrada" type="text" value="<?php echo $sale->fields["areasembrada"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Area sembrada"); ?>" /></div>
</div>


<div class="form-group row">
<label for="produccion" class="col-3"><?php echo __("Producción"); ?></label>
<div class="col-7"><input id="produccion" name="produccion" type="text" value="<?php echo $sale->fields["produccion"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Producción"); ?>" /></div>
</div>


<div class="form-group row">
<label for="valor_produccion" class="col-3"><?php echo __("Valor producción"); ?></label>
<div class="col-7"><input id="valor_produccion" name="valor_produccion" type="text" value="<?php echo $sale->fields["valor_produccion"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Valor producción"); ?>" /></div>
</div>


<div class="form-group row">
<label for="exportaciones" class="col-3"><?php echo __("Exportaciónes"); ?></label>
<div class="col-7"><input id="exportaciones" name="exportaciones" type="text" value="<?php echo $sale->fields["exportaciones"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Exportaciónes"); ?>" /></div>
</div>


<div class="form-group row">
<label for="importaciones" class="col-3"><?php echo __("Importaciónes"); ?></label>
<div class="col-7"><input id="importaciones" name="importaciones" type="text" value="<?php echo $sale->fields["importaciones"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Importaciónes"); ?>" /></div>
</div>


<div class="form-group row">
<label for="empleosdirectos" class="col-3"><?php echo __("Empleos directos"); ?></label>
<div class="col-7"><input id="empleosdirectos" name="empleosdirectos" type="text" value="<?php echo $sale->fields["empleosdirectos"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Empleos directos"); ?>" /></div>
</div>


<div class="form-group row">
<label for="empleosindirectos" class="col-3"><?php echo __("Empleos indirectos"); ?></label>
<div class="col-7"><input id="empleosindirectos" name="empleosindirectos" type="text" value="<?php echo $sale->fields["empleosindirectos"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Empleos indirectos"); ?>" /></div>
</div>


<div class="form-group row">
<label for="fuentes" class="col-3"><?php echo __("Fuentes"); ?></label>
<div class="col-7"><textarea id="fuentes" name="fuentes" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Fuentes"); ?>"><?php echo $sale->fields["fuentes"]; ?></textarea></div>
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
	
	$("#estadisticas-editando").submit(function(){
		var err=0;$(".has-error").removeClass("has-error");$(".popover").hide();$("[type=submit]").button("loading");


		if($("#ano").val()==""){
			if(err==0)$("#ano").focus();err++;$("#ano").addClass("has-error").popover("show").parent("div").addClass("has-error");}

		if(err==0){return true;}else{$("[type=submit]").button("reset");return false;}
	});
});
</script>
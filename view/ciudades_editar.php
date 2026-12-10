
<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6"><h1><?php echo __("Editar Ciudad"); ?></h1></div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?php echo PATO; ?>">Home</a></li>
					<li class="breadcrumb-item"><a href="<?php echo PATO.MODULO."/"; ?>">ciudades</a></li>
					<li class="breadcrumb-item active">Editar Ciudad</li>
				</ol>
			</div>
		</div>
	</div>
</section>

<div class="container-fluid">

<div class="row justify-content-center">
	<div class="col-9">
		<form id="ciudades-editando" name="ciudades-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>ciudades/editando/" enctype="multipart/form-data">


<div class="form-group row">
<label for="departamento_id" class="col-3"><?php echo __("Departamento"); ?></label>
<div class="col-9"><select name="departamento_id" id="departamento_id" class="custom-select" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor seleccione el Departamento"); ?>" required>
		<option value="0"<?php if(!$sale->fields["departamento_id"]){ ?> selected="selected"<?php } ?>><?php echo __("Seleccione Departamento"); ?></option><?php
if(!$departamentos->EOF){
	while(!$departamentos->EOF){ ?>
    	<option value="<?php echo $departamentos->fields["id"]; ?>"<?php if($departamentos->fields["id"]==$sale->fields["departamento_id"]){ ?> selected="selected"<?php } ?>><?php echo $departamentos->fields["departamento"]; ?></option><?php
		$departamentos->MoveNext();
	}
	$departamentos->Move(0);
} ?></select></div>
</div>

<div class="form-group row">
<label for="ciudad" class="col-3"><?php echo __("Ciudad"); ?></label>
<div class="col-9"><input id="ciudad" name="ciudad" type="text" value="<?php echo $sale->fields["ciudad"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Ciudad"); ?>" required /></div>
</div>

<div class="form-group row">
<label for="codigo" class="col-3"><?php echo __("Código"); ?></label>
<div class="col-9"><input id="codigo" name="codigo" type="text" value="<?php echo $sale->fields["codigo"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Código"); ?>" required /></div>
</div>

<div class="form-group row">
<label for="estado" class="col-3"><?php echo __("Estado"); ?></label>
<div class="col-9"><select name="estado" id="estado" class="custom-select" required>
			<option value="1"<?php if($sale->fields["estado"]) { ?> selected="selected"<?php } ?>><?php echo __("Activo"); ?></option>
			<option value="0"<?php if(!$sale->fields["estado"]){ ?> selected="selected"<?php } ?>><?php echo __("Inactivo"); ?></option>
		</select></div>
</div>

<div class="form-group row">
	<div class="col-12"><button type="submit" class="btn btn-primary btn-block" data-loading-text="Verificando..." style="margin-top:10px;"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
</div>

		</form>
	</div>
</div>

</div>
<script>
var pavem=0;
$(function(){
	
	$("#ciudades-editando").submit(function(){
		var err=0;$(".is-invalid").removeClass("is-invalid");$(".popover").hide();$("[type=submit]").button("loading");



		if($("#departamento_id").val()==0){
			if(err==0)$("#departamento_id").focus();err++;$("#departamento_id").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");}

		if($("#ciudad").val()==""){
			if(err==0)$("#ciudad").focus();err++;$("#ciudad").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");}

		if($("#codigo").val()==""){
			if(err==0)$("#codigo").focus();err++;$("#codigo").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");}

		if($("#estado").val()==""){
			if(err==0)$("#estado").focus();err++;$("#estado").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");}

		if(err==0){return true;}else{$("[type=submit]").button("reset");return false;}
	});
});
</script>
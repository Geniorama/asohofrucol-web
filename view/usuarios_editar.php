
<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6"><h1><?php echo __("Editar Usuario"); ?></h1></div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?php echo PATO; ?>">Home</a></li>
					<li class="breadcrumb-item"><a href="<?php echo PATO.MODULO."/"; ?>">usuarios</a></li>
					<li class="breadcrumb-item active">Editar Usuario</li>
				</ol>
			</div>
		</div>
	</div>
</section>

<div class="container-fluid">

<div class="row justify-content-center">
	<div class="col-9">
		<form id="usuarios-editando" name="usuarios-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>usuarios/editando/" enctype="multipart/form-data">


<div class="form-group row">
<label for="email" class="col-3"><?php echo __("Email"); ?></label>
<div class="col-9"><input id="email" name="email" type="text" value="<?php echo $sale->fields["email"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Email"); ?>" required /></div>
</div>

<div class="form-group row">
<label for="clave" class="col-3"><?php echo __("Clave"); ?></label>
<div class="col-9"><input id="clave" name="clave" type="text" value="<?php echo $sale->fields["clave"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Clave"); ?>" required /></div>
</div>

<div class="form-group row">
<label for="nombre" class="col-3"><?php echo __("Nombre"); ?></label>
<div class="col-9"><input id="nombre" name="nombre" type="text" value="<?php echo $sale->fields["nombre"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Nombre"); ?>" required /></div>
</div>

<div class="form-group row">
<label for="apellidos" class="col-3"><?php echo __("Apellidos"); ?></label>
<div class="col-9"><input id="apellidos" name="apellidos" type="text" value="<?php echo $sale->fields["apellidos"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Apellidos"); ?>" required /></div>
</div>

<div class="form-group row">
<label for="tipo_documento" class="col-3"><?php echo __("Tipo documento"); ?></label>
<div class="col-9"><select name="tipo_documento" id="tipo_documento" class="custom-select" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor seleccione el Tipo documento"); ?>">
		<option value="0"<?php if(!$sale->fields["tipo_documento"]){ ?> selected="selected"<?php } ?>><?php echo __("Seleccione Tipo documento"); ?></option>
		<option value="1"<?php if($sale->fields["tipo_documento"]==1){ ?> selected="selected"<?php } ?>><?php echo __("Cedula de Ciudadania"); ?></option>
		<option value="2"<?php if($sale->fields["tipo_documento"]==2){ ?> selected="selected"<?php } ?>><?php echo __("Cedula de Extrangeria"); ?></option>
		<option value="3"<?php if($sale->fields["tipo_documento"]==3){ ?> selected="selected"<?php } ?>><?php echo __("Targeta de Identidad"); ?></option>
		<option value="4"<?php if($sale->fields["tipo_documento"]==4){ ?> selected="selected"<?php } ?>><?php echo __("Pasaporte"); ?></option>
				</select></div>
</div>

<div class="form-group row">
<label for="documento" class="col-3"><?php echo __("Documento"); ?></label>
<div class="col-9"><input id="documento" name="documento" type="text" value="<?php echo $sale->fields["documento"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Documento"); ?>" required /></div>
</div>

<div class="form-group row">
<label for="celular" class="col-3"><?php echo __("Celular"); ?></label>
<div class="col-9"><input id="celular" name="celular" type="text" value="<?php echo $sale->fields["celular"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Celular"); ?>" required /></div>
</div>

<div class="form-group row">
<label for="direccion" class="col-3"><?php echo __("Dirección"); ?></label>
<div class="col-9"><input id="direccion" name="direccion" type="text" value="<?php echo $sale->fields["direccion"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Dirección"); ?>" /></div>
</div>

<div class="form-group row">
<label for="ciudad_id" class="col-3"><?php echo __("Ciudad"); ?></label>
<div class="col-9"><input id="ciudad_id" name="ciudad_id" type="text" value="<?php echo $sale->fields["ciudad_id"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Ciudad"); ?>" onKeyPress="return notxt(event)" /></div>
</div>

<div class="form-group row">
<label for="sexo" class="col-3"><?php echo __("Sexo"); ?></label>
<div class="col-9"><select name="sexo" id="sexo" class="custom-select">
			<option value="1"<?php if($sale->fields["sexo"]==1) { ?> selected="selected"<?php } ?>><?php echo __("Hombre"); ?></option>
			<option value="2"<?php if($sale->fields["sexo"]==2) { ?> selected="selected"<?php } ?>><?php echo __("Mujer"); ?></option>
		</select></div>
</div>

<div class="form-group row">
<label for="nacimiento" class="col-3"><?php echo __("Nacimiento"); ?></label>
<div class="col-9"><input id="nacimiento" name="nacimiento" type="text" value="<?php echo $sale->fields["nacimiento"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Nacimiento"); ?>" /></div>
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
	
	$("#nacimiento").datepicker(dateconf);

	$("#usuarios-editando").submit(function(){
		var err=0;$(".is-invalid").removeClass("is-invalid");$(".popover").hide();$("[type=submit]").button("loading");


		if($("#email").val()=="" || !valmail($("#email").val())){
			if(err==0)$("#email").focus();err++;$("#email").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");}

		if($("#clave").val()==""){
			if(err==0)$("#clave").focus();err++;$("#clave").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");}

		if($("#nombre").val()==""){
			if(err==0)$("#nombre").focus();err++;$("#nombre").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");}

		if($("#apellidos").val()==""){
			if(err==0)$("#apellidos").focus();err++;$("#apellidos").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");}

		if($("#documento").val()==""){
			if(err==0)$("#documento").focus();err++;$("#documento").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");}

		if($("#celular").val()==""){
			if(err==0)$("#celular").focus();err++;$("#celular").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");}

		if($("#estado").val()==""){
			if(err==0)$("#estado").focus();err++;$("#estado").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");}

		if(err==0){return true;}else{$("[type=submit]").button("reset");return false;}
	});
});
</script>
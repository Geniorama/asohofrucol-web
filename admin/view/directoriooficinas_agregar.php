
<h4><?php echo __("Directorio Oficinas"); ?></h4>

<form id="bannershome-agregando" name="bannershome-agregando" class="form-horizontal" method="post" action="<?php echo PATO; ?>directoriooficinas/agregando/" enctype="multipart/form-data">

<div class="row"><div class="col-12">&nbsp;</div></div>

<div class="row">
	<div class="col-12">
<div class="form-group row">
<label for="img" class="col-3"><?php echo __("Departamento"); ?></label>
<div class="col-9"><select name="departamento_id" id="departamento_id" class="custom-select select2">
<?php
	while(!$departamentos->EOF){ 
 ?>
			<option value="<?php echo $departamentos->fields["id"]; ?>"><?php echo $departamentos->fields["departamento"] ?></option>
	<?php $departamentos->MoveNext();  } ?>
    	</select></div>
</div>

<div class="form-group row">
<label for="titulo" class="col-3"><?php echo __("Nombre"); ?></label>
<div class="col-7"><input id="nombre" name="nombre"  type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Nombre"); ?>" required /></div>
</div>




<div class="form-group row">
<label for="img" class="col-3"><?php echo __("Direccion"); ?></label>
<div class="col-7"><input id="direccion"  name="direccion" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Direccion"); ?>" required /></div>

</div>

<div class="form-group row">
<label for="titulo" class="col-3"><?php echo __("Celular"); ?></label>
<div class="col-7"><input id="celular"  name="celular" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Email"); ?>" required /></div>
</div>
<div class="form-group row">
<label for="titulo" class="col-3"><?php echo __("Email"); ?></label>
<div class="col-7"><input id="email"  name="email" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Email"); ?>" required /></div>
</div>

<div class="form-group row">
<label for="estado" class="col-3"><?php echo __("Estado"); ?></label>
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
</div

</form>

<script type="application/javascript">
var pavem=0;
$(function(){
	
	$("#bannershome-agregando").submit(function(){
		var err=0;$(".has-error").removeClass("has-error");$(".popover").hide();$("[type=submit]").button("loading");

		if(err==0){return true;}else{$("[type=submit]").button("reset");return false;}
	});
});
</script>
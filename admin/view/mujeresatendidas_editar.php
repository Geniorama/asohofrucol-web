<div class="container-fluid">

<h4><?php echo __("Editar Mujeres Atendidas"); ?></h4>

<form id="bannershome-editando" name="bannershome-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>mujeresatendidas/editando/<?php echo $this->valor[0]; ?>/" enctype="multipart/form-data">

<div class="row"><div class="col-12">&nbsp;</div></div>

<div class="row justify-content-center">
	<div class="col-11">

<div class="form-group row">
	<label for="img" class="col-3"><?php echo __("Departamento"); ?></label>
	<div class="col-9">
		<select name="departamento_id" id="departamento_id" class="custom-select">
			<?php while(!$departamentos->EOF){ ?>
			<option value="<?php echo $departamentos->fields["id"]; ?>" <?php if($sale->fields["departamento_id"]==$departamentos->fields["id"]){ ?> selected <?php } ?>><?php echo $departamentos->fields["departamento"] ?></option>
			<?php $departamentos->MoveNext();  } ?>
		</select>
	</div>
</div>

<div class="form-group row">
	<label for="titulo" class="col-3"><?php echo __("Cantidad"); ?></label>
	<div class="col-7">
		<input id="nombre" name="nombre" value="<?php echo $sale->fields["nombre"]; ?>" type="text" class="form-control" onKeyPress="return notxt(event)" required />
	</div>
</div>

<div class="form-group row">
	<div class="col-2">
		<a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO.MODULO; ?>"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a>
	</div>
	<div class="col-5">
		<button type="submit" class="btn btn-primary btn-block mt-2" data-loading-text="Verificando..."><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button>
	</div>
</div>

	</div>
</div>

</form>
</div>

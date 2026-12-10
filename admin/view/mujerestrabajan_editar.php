<div class="container-fluid">

<h4><?php echo __("Editar Mujeres que trabajan"); ?></h4>

<form id="bannershome-editando" name="bannershome-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>mujerestrabajan/editando/<?php echo $this->valor[0]; ?>/" enctype="multipart/form-data">

<div class="row"><div class="col-12">&nbsp;</div></div>

<div class="row justify-content-center">
	<div class="col-11">

<div class="form-group row">
	<label for="titulo" class="col-3"><?php echo __("Item"); ?></label>
	<div class="col-7"><?php echo $sale->fields["nombre"]; ?></div>
</div>

<div class="form-group row">
	<label for="valor" class="col-3"><?php echo __("Valor"); ?></label>
	<div class="col-7">
		<input id="nombre" name="valor" value="<?php echo $sale->fields["valor"]; ?>" type="text" class="form-control" onKeyPress="return notxt(event)" required />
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

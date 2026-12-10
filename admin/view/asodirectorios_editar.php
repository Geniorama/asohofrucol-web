<h4><?php echo __("DIRECTORIO ASOHOFRUCOL EDITAR"); ?></h4>

<form id="bannershome-editando" name="bannershome-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>asodirectorios/editando/<?php echo $this->valor[0]; ?>/" enctype="multipart/form-data">

	<div class="row">
		<div class="col-12">&nbsp;</div>
	</div>

	<div class="row">
		<div class="col-12">
			<div class="form-group row">
				<label for="img" class="col-3"><?php echo __("Dependencia"); ?></label>
				<div class="col-7"><input id="dependencia" name="dependencia" value="<?php echo $sale->fields["dependencia"]; ?>" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Dependencia"); ?>" required /></div>

			</div>

			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Nombre"); ?></label>
				<div class="col-7"><input id="nombre" name="nombre" value="<?php echo $sale->fields["nombre"]; ?>" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Nombre"); ?>" required /></div>
			</div>

			<div class="form-group row">
				<label for="img" class="col-3"><?php echo __("ciudad"); ?></label>
				<div class="col-7"><input id="ciudad" value="<?php echo $sale->fields["ciudad"]; ?>" name="ciudad" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Ciudad"); ?>" required /></div>

			</div>
			<div class="form-group row">
				<label for="img" class="col-3"><?php echo __("Direccion"); ?></label>
				<div class="col-7"><input id="direccion" value="<?php echo $sale->fields["direccion"]; ?>" name="direccion" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Direccion"); ?>" required /></div>

			</div>

			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Telefono"); ?></label>
				<div class="col-7"><input id="telefono" value="<?php echo $sale->fields["telefono"]; ?>" name="telefono" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Telefono"); ?>" required /></div>
			</div>

			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Email"); ?></label>
				<div class="col-7"><input id="email" value="<?php echo $sale->fields["email"]; ?>" name="email" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Email"); ?>" required /></div>
			</div>
			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Extension"); ?></label>
				<div class="col-7"><input id="extension" value="<?php echo $sale->fields["extension"]; ?>" name="extension" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la extension"); ?>" required /></div>
			</div>

			<div class="form-group row">
				<label for="texto1en" class="col-3"><?php echo __("Cargo"); ?></label>
				<div class="col-7"><input id="cargo" value="<?php echo $sale->fields["cargo"]; ?>" name="cargo" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el cargo"); ?>" required /></div>
			</div>

			<div class="form-group row">
				<label for="texto1en" class="col-3"><?php echo __("Orden"); ?></label>
				<div class="col-7"><input id="orden" value="<?php echo $sale->fields["orden"]; ?>" name="orden" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Orden"); ?>" required /></div>
			</div>

			<div class="form-group row">
				<label for="estado" class="col-3"><?php echo __("Estado"); ?></label>
				<div class="col-7"><select name="estado" id="estado" class="custom-select">
						<option value="1" <?php if ($sale->fields["estado"]) { ?> selected="selected" <?php } ?>><?php echo __("Activo"); ?></option>
						<option value="0" <?php if (!$sale->fields["estado"]) { ?> selected="selected" <?php } ?>><?php echo __("Inactivo"); ?></option>
					</select></div>
			</div>

			<div class="form-group row">
				<div class="col-2"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO.MODULO; ?>"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
				<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2" data-loading-text="Verificando..."><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
			</div>

		</div>
	</div>
</form>
<script>
	$('.select2').select2();
</script>
<script>
	< script type = "application/javascript" >
		var pavem = 0;
	$(function() {

		$("#bannershome-editando").submit(function() {
			var err = 0;
			$(".has-error").removeClass("has-error");
			$(".popover").hide();
			$("[type=submit]").button("loading");


			if (err == 0) {
				return true;
			} else {
				$("[type=submit]").button("reset");
				return false;
			}
		});
	});
</script>
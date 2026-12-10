<h4><?php echo __("Nuevo Slider"); ?></h4>

<form id="bannershome-agregando" name="bannershome-agregando" class="form-horizontal" method="post" action="<?php echo PATO; ?>sliders/agregando/" enctype="multipart/form-data">

	<div class="row">
		<div class="col-12">&nbsp;</div>
	</div>

	<div class="row">
		<div class="col-12">


			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Titulo"); ?></label>
				<div class="col-7"><input id="nombre" name="nombre" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Titulo"); ?>" required /></div>
			</div>



			<div class="form-group row">
				<label for="img" class="col-3"><?php echo __("Img"); ?></label>
				<div class="col-9"><input type="file" id="img" name="img" accept="image/*" /></div>
			</div>
			<div class="form-group row">
				<label for="img" class="col-3"><?php echo __("Img Mobil"); ?></label>
				<div class="col-9"><input type="file" id="imgm" name="imgm" accept="image/*" /></div>
			</div>
			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Etiqueta"); ?></label>
				<div class="col-7"><input id="alt1" name="alt1" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Etiqueta"); ?>" required /></div>
			</div>
			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Descripción"); ?></label>
				<div class="col-7"><input id="descripcion" name="descripcion" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Descripción"); ?>" required /></div>
			</div>
			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Vinculo"); ?></label>
				<div class="col-7"><input id="vinculo" name="vinculo" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba El Vinculo"); ?>" required /></div>
			</div>
			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Orden"); ?></label>
				<div class="col-7"><input id="orden" name="orden" type="number" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Orden"); ?>" required /></div>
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
	</div>

</form>

<script type="application/javascript">
	var pavem = 0;
	$(function() {

		$("#bannershome-agregando").submit(function() {
			var err = 0;
			$(".has-error").removeClass("has-error");
			$(".popover").hide();
			$("[type=submit]").button("loading");

			if ($("#titulo").val() == "") {
				if (err == 0) $("#titulo").focus();
				err++;
				$("#titulo").addClass("has-error").popover("show").parent("div").addClass("has-error");
			}

			if ($("#img").val() == "") {
				if (err == 0) $("#img").focus();
				err++;
				$("#img").addClass("has-error").popover("show").parent("div").addClass("has-error");
			}


			if (err == 0) {
				return true;
			} else {
				$("[type=submit]").button("reset");
				return false;
			}
		});
	});
</script>
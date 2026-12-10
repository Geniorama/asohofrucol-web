<h4><?php echo __("Editar Miembro"); ?></h4>

<form id="bannershome-editando" name="bannershome-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>juntadirectivanacionals/editando/<?php echo $this->valor[0]; ?>/" enctype="multipart/form-data">

	<div class="row">
		<div class="col-12">&nbsp;</div>
	</div>

	<div class="row">
		<div class="col-12">


			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Nombre"); ?></label>
				<div class="col-7"><input id="nombre" name="nombre" value="<?php echo $sale->fields["nombre"]; ?>" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Nombre"); ?>" required /></div>
			</div>



			<div class="form-group row">
				<label for="img" class="col-3"><?php echo __("Miembro"); ?></label>
				<div class="col-9"><select name="miembro" id="miembro" class="custom-select">
						<option value="1" <?php if ($sale->fields["miembro"] == 1) { ?> selected <?php } ?>><?php echo __("ASOHOFRUCOL"); ?></option>
						<option value="2" <?php if ($sale->fields["miembro"] == 2) { ?> selected <?php } ?>><?php echo __("F.N.F.H"); ?></option>
					</select></div>
			</div>
			<div class="form-group row">
				<label for="img" class="col-3"><?php echo __("Tipo de Miembro"); ?></label>
				<div class="col-7"><input id="tipo_miembro" value="<?php echo $sale->fields["tipo_miembro"]; ?>" name="tipo_miembro" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Tipo de Miembro"); ?>" /></div>

			</div>

			<div class="form-group row">
				<label for="img" class="col-3"><?php echo __("Tipo de Persona"); ?></label>
				<div class="col-9"><select name="persona_tipo" id="persona_tipo" class="custom-select">
						<option value="1" <?php if ($sale->fields["persona_tipo"] == 1) { ?> selected <?php } ?>><?php echo __("Persona Natural"); ?></option>
						<option value="2" <?php if ($sale->fields["persona_tipo"] == 2) { ?> selected <?php } ?>><?php echo __("Persona Jurídica"); ?></option>
					</select></div>
			</div>
			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Departamento"); ?></label>
				<div class="col-7"><input id="departamento" value="<?php echo $sale->fields["departamento"]; ?>" name="departamento" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Departamento"); ?>" required /></div>
			</div>
			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Ciudad"); ?></label>
				<div class="col-7"><input id="ciudad" value="<?php echo $sale->fields["ciudad"]; ?>" name="ciudad" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Ciudad"); ?>" /></div>
			</div>
			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Email"); ?></label>
				<div class="col-7"><input id="email" value="<?php echo $sale->fields["email"]; ?>" name="email" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Email"); ?>" required /></div>
			</div>
			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Cargo"); ?></label>
				<div class="col-7"><input id="cargo" value="<?php echo $sale->fields["cargo"]; ?>" name="cargo" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Cargo"); ?>" /></div>
			</div>
			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Orden"); ?></label>
				<div class="col-7"><input id="orden" name="orden" type="number" value="<?php echo $sale->fields["orden"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Orden"); ?>" required /></div>
			</div>
			<div class="form-group row">
				<label for="estado" class="col-3"><?php echo __("Estado"); ?></label>
				<div class="col-7"><select name="estado" id="estado" class="custom-select">
						<option value="1" <?php if ($sale->fields["estado"]) { ?> selected="selected" <?php } ?>><?php echo __("Activo"); ?></option>
						<option value="0" <?php if (!$sale->fields["estado"]) { ?> selected="selected" <?php } ?>><?php echo __("Inactivo"); ?></option>
					</select></div>
			</div>
			<div class="form-group row">
				<label for="estado" class="col-3"><?php echo __("Seccion"); ?></label>
				<div class="col-7"><select name="seccion" id="seccion" class="custom-select">
						<option value="2" <?php if ($sale->fields["seccion"] == 2) { ?> selected="selected" <?php } ?>><?php echo __("Quienes Somos"); ?></option>
						<option value="5" <?php if ($sale->fields["seccion"] == 5) { ?> selected="selected" <?php } ?>><?php echo __("FNFH"); ?></option>
					</select></div>
			</div>

			<div class="form-group row">
				<div class="col-2"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO.MODULO; ?>"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
				<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2" data-loading-text="Verificando..."><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
			</div>

		</div>
	</div </form>

	<script type="application/javascript">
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
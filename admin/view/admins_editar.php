<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1><?php echo __("Editar Administrador"); ?></h1>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?php echo PATO; ?>">Home</a></li>
					<li class="breadcrumb-item"><a href="<?php echo PATO . MODULO . '/'; ?>">Administradores</a></li>
					<li class="breadcrumb-item active">Editar Administrador</li>
				</ol>
			</div>
		</div>
	</div>
</section>

<div class="container-fluid">

	<div class="row justify-content-center">
		<div class="col-9">
			<form id="admins-editando" name="admins-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>admins/editando/<?php echo $this->valor[0]; ?>/" enctype="multipart/form-data">

				<div class="form-group row">
					<label for="nombre" class="col-3"><?php echo __("Nombre"); ?></label>
					<div class="col-9"><input id="nombre" name="nombre" type="text" value="<?php echo $sale->fields["nombre"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Nombre"); ?>" required /></div>
				</div>

				<div class="form-group row">
					<label for="email" class="col-3"><?php echo __("Email"); ?></label>
					<div class="col-9"><input id="email" name="email" type="text" value="<?php echo $sale->fields["email"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Email"); ?>" required /></div>
				</div>

				<div class="form-group row">
					<label for="usuario" class="col-3"><?php echo __("Usuario"); ?></label>
					<div class="col-9"><input id="usuario" name="usuario" type="text" value="<?php echo $sale->fields["usuario"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Usuario"); ?>" required /></div>
				</div>

				<div class="form-group row">
					<label for="clave" class="col-3"><?php echo __("Clave"); ?></label>
					<div class="col-9"><input id="clave" name="clave" type="text" value="<?php echo $sale->fields["clave"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Clave"); ?>" required /></div>
				</div>
				<div class="form-group row">
					<label for="clave" class="col-3"><?php echo __("Perfiles"); ?></label>
					<div class="col-9">
						<select name="perfil_id" id="perfil_id" class="form-control">
							<option value="100" <?php if ($sale->fields["perfil_id"] == 100) {
													echo "selected";
												} ?>>Super Administrador</option>
							<?php while (!$perfiles->EOF) { ?>
								<option value="<?php echo $perfiles->fields["id"]; ?>" <?php if ($sale->fields["perfil_id"] == $perfiles->fields["id"]) {
																							echo "selected";
																						} ?>><?php echo $perfiles->fields["nombre"]; ?></option>

							<?php $perfiles->MoveNext();
							} ?>

						</select>
					</div>
				</div>

				<div class="form-group row">
					<label for="estado" class="col-3"><?php echo __("Estado"); ?></label>
					<div class="col-9"><select name="estado" id="estado" class="form-control" required>
							<option value="1" <?php if ($sale->fields["estado"]) { ?> selected="selected" <?php } ?>><?php echo __("Activo"); ?></option>
							<option value="0" <?php if (!$sale->fields["estado"]) { ?> selected="selected" <?php } ?>><?php echo __("Inactivo"); ?></option>
						</select></div>
				</div>

				<div class="form-group row">
					<div class="col-12"><button type="submit" class="btn btn-primary btn-block" data-loading-text="Verificando..." style="margin-top:10px;"><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
				</div>

			</form>
		</div>
	</div>

</div>
<script language="javascript" type="application/javascript">
	var pavem = 0;
	$(function() {
		$("#admins-editando").submit(function() {
			var err = 0;
			$(".is-invalid").removeClass("is-invalid");
			$(".popover").hide();
			$("[type=submit]").button("loading");
			if ($("#nombre").val() == "") {
				if (err == 0) $("#nombre").focus();
				err++;
				$("#nombre").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");
			}
			if ($("#email").val() == "" || !valmail($("#email").val())) {
				if (err == 0) $("#email").focus();
				err++;
				$("#email").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");
			}
			if ($("#usuario").val() == "") {
				if (err == 0) $("#usuario").focus();
				err++;
				$("#usuario").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");
			}
			if ($("#clave").val() == "") {
				if (err == 0) $("#clave").focus();
				err++;
				$("#clave").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");
			}
			if ($("#estado").val() == "") {
				if (err == 0) $("#estado").focus();
				err++;
				$("#estado").addClass("is-invalid").popover("show").parent("div").addClass("is-invalid");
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
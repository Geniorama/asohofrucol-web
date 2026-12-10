<h4><?php echo __("Nueva Archivo Leyes"); ?></h4>

<form id="bannershome-agregando" name="bannershome-agregando" class="form-horizontal" method="post" action="<?php echo PATO; ?>contractuals/agregando/" enctype="multipart/form-data">

	<div class="row">
		<div class="col-12">&nbsp;</div>
	</div>

	<div class="row">
		<div class="col-12">
			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Categoria"); ?></label>
				<div class="col-7"><select name="categoria" id="categoria" class="custom-select">
						<option value="1"><?php echo __("INFORMACIÓN GENERAL"); ?></option>
						<option value="2"><?php echo __("PRESUPUESTO GENERAL"); ?></option>
						<option value="3"><?php echo __("DIRECTORIO ASOHOFRUCOL"); ?></option>
						<option value="4"><?php echo __("MARCO LEGAL"); ?></option>
						<option value="5"><?php echo __("RESULTADO DE AUDITORIAS"); ?></option>
						<option value="6"><?php echo __("CONTRATACIÓN Y COMPRAS"); ?></option>
						<option value="7"><?php echo __("DESCRIPCIÓN DE PROCEDIMIENTOS  Y CRITERIOS  PARA TOMA DE DECISIONES"); ?></option>
						<option value="8"><?php echo __("MECANISMOS DE PARTICIPACIÓN"); ?></option>
						<option value="9"><?php echo __("PETICIONES, QUEJAS Y RECLAMOS"); ?></option>
						<option value="10"><?php echo __("INFORMES DE GESTIÓN"); ?></option>
						<option value="11"><?php echo __("GESTIÓN DOCUMENTAL"); ?></option>
						<!--<option value="13"><?php echo __("INFORMACIÓN CONTRACTUAL"); ?></option>-->
						<option value="12"><?php echo __("OTROS"); ?></option>
						<option value="14"><?php echo __("ACTAS FNFH"); ?></option>
					</select></div>
			</div>

			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Titulo"); ?></label>
				<div class="col-7"><input id="titulo" name="titulo" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Titulo"); ?>" required /></div>
			</div>


			<div class="form-group row">
				<label for="archivo" class="col-3"><?php echo __("Archivo"); ?></label>
				<div class="col-9"><input type="file" id="archivo" name="archivo" accept=".pdf,.doc,.docx,xls,xlsx" /></div>
			</div>

			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Vinculo"); ?></label>
				<div class="col-7"><input id="vinculo" name="vinculo" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Vinculo"); ?>" /></div>
			</div>
			<div class="form-group row">
				<label for="estado" class="col-3"><?php echo __("Estado"); ?></label>
				<div class="col-7"><select name="estado" id="estado" class="custom-select">
						<option value="1"><?php echo __("Activo"); ?></option>
						<option value="0"><?php echo __("Inactivo"); ?></option>
					</select></div>
			</div>



			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Orden"); ?></label>
				<div class="col-7"><input id="orden" name="orden" type="number" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Orden"); ?>" required /></div>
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




			if (err == 0) {
				return true;
			} else {
				$("[type=submit]").button("reset");
				return false;
			}
		});
	});
</script>
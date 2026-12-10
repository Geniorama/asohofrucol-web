<h4><?php echo __("Editar Formato de Solicitud"); ?></h4>

<form id="bannershome-editando" name="bannershome-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>formatos/editando/<?php echo $this->valor[0]; ?>/" enctype="multipart/form-data">

	<div class="row">
		<div class="col-12">&nbsp;</div>
	</div>

	<div class="row">
		<div class="col-12">


			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Titulo"); ?></label>
				<div class="col-7"><input id="titulo" name="titulo" type="text" value="<?php echo $sale->fields["titulo"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Titulo"); ?>" required /></div>
			</div>
			<div class="form-group row">
				<label for="estado" class="col-3"><?php echo __("Tipo"); ?></label>
				<div class="col-7"><select name="tipo" id="tipo" class="custom-select" onchange="validarmultiple()">
						<option value="1" <?php if ($sale->fields["tipo"]) { ?> selected="selected" <?php } ?>><?php echo __("General"); ?></option>
						<option value="0" <?php if (!$sale->fields["tipo"]) { ?> selected="selected" <?php } ?>><?php echo __("Multiples Archivos"); ?></option>
					</select></div>
			</div>



			<div class="form-group row" id="archivou" <?php if (!$sale->fields["tipo"]) { ?> style="display:none" <?php } ?>>
				<label for="archivo" class="col-3"><?php echo __("Archivo"); ?></label>
				<div class="col-6"><input type="file" id="archivo" name="archivo" accept=".pdf,.doc,.docx" /></div>
				<div class="col-3"><?php if (isset($sale->fields["archivo"]) && !empty($sale->fields["archivo"])) { ?><a href="<?php echo $sale->fields["archivo"]; ?>"><?php echo $sale->fields["archivo"]; ?></a><?php } else {
																																																					echo "No hay Archivo";
																																																				} ?></div>
			</div>

			<div id="multiplearchivo1" <?php if ($sale->fields["tipo"]) { ?> style="display:none" <?php } ?>>
				<div class="form-group row">
					<label for="archivo" class="col-3"><?php echo __("Archivo 1"); ?></label>
					<div class="col-9"><input type="file" id="archivo1" name="archivo1" accept=".pdf,.doc,.docx" /></div>
					<div class="col-3"><?php if (isset($sale->fields["archivo1"]) && !empty($sale->fields["archivo1"])) { ?><a href="<?php echo $sale->fields["archivo1"]; ?>"><?php echo $sale->fields["archivo1"]; ?></a><?php } else {
																																																							echo "No hay Archivo";
																																																						} ?></div>
				</div>
				<div class="form-group row">
					<label for="archivo" class="col-3"><?php echo __("Archivo 2"); ?></label>
					<div class="col-9"><input type="file" id="archivo2" name="archivo2" accept=".pdf,.doc,.docx" /></div>
					<div class="col-3"><?php if (isset($sale->fields["archivo2"]) && !empty($sale->fields["archivo2"])) { ?><a href="<?php echo $sale->fields["archivo2"]; ?>"><?php echo $sale->fields["archivo2"]; ?></a><?php } else {
																																																							echo "No hay Archivo";
																																																						} ?></div>
				</div>
				<div class="form-group row">
					<label for="archivo" class="col-3"><?php echo __("Archivo 3"); ?></label>
					<div class="col-9"><input type="file" id="archivo3" name="archivo3" accept=".pdf,.doc,.docx" /></div>
					<div class="col-3"><?php if (isset($sale->fields["archivo3"]) && !empty($sale->fields["archivo3"])) { ?><a href="<?php echo $sale->fields["archivo3"]; ?>"><?php echo $sale->fields["archivo3"]; ?></a><?php } else {
																																																							echo "No hay Archivo";
																																																						} ?></div>
				</div>
				<div class="form-group row">
					<label for="archivo" class="col-3"><?php echo __("Archivo 4"); ?></label>
					<div class="col-9"><input type="file" id="archivo4" name="archivo4" accept=".pdf,.doc,.docx" /></div>
					<div class="col-3"><?php if (isset($sale->fields["archivo4"]) && !empty($sale->fields["archivo4"])) { ?><a href="<?php echo $sale->fields["archivo4"]; ?>"><?php echo $sale->fields["archivo4"]; ?></a><?php } else {
																																																							echo "No hay Archivo";
																																																						} ?></div>
				</div>
				<div class="form-group row">
					<label for="archivo" class="col-3"><?php echo __("Archivo 5"); ?></label>
					<div class="col-9"><input type="file" id="archivo5" name="archivo5" accept=".pdf,.doc,.docx" /></div>
					<div class="col-3"><?php if (isset($sale->fields["archivo5"]) && !empty($sale->fields["archivo5"])) { ?><a href="<?php echo $sale->fields["archivo5"]; ?>"><?php echo $sale->fields["archivo5"]; ?></a><?php } else {
																																																							echo "No hay Archivo";
																																																						} ?></div>
				</div>
				<div class="form-group row">
					<label for="archivo" class="col-3"><?php echo __("Archivo 6"); ?></label>
					<div class="col-9"><input type="file" id="archivo6" name="archivo6" accept=".pdf,.doc,.docx" /></div>
					<div class="col-3"><?php if (isset($sale->fields["archivo6"]) && !empty($sale->fields["archivo6"])) { ?><a href="<?php echo $sale->fields["archivo6"]; ?>"><?php echo $sale->fields["archivo6"]; ?></a><?php } else {
																																																							echo "No hay Archivo";
																																																						} ?></div>
				</div>
				<div class="form-group row">
					<label for="archivo" class="col-3"><?php echo __("Archivo 7"); ?></label>
					<div class="col-9"><input type="file" id="archivo7" name="archivo7" accept=".pdf,.doc,.docx" /></div>
					<div class="col-3"><?php if (isset($sale->fields["archivo7"]) && !empty($sale->fields["archivo7"])) { ?><a href="<?php echo $sale->fields["archivo7"]; ?>"><?php echo $sale->fields["archivo7"]; ?></a><?php } else {
																																																							echo "No hay Archivo";
																																																						} ?></div>
				</div>
				<div class="form-group row">
					<label for="archivo" class="col-3"><?php echo __("Archivo 8"); ?></label>
					<div class="col-9"><input type="file" id="archivo8" name="archivo8" accept=".pdf,.doc,.docx" /></div>
					<div class="col-3"><?php if (isset($sale->fields["archivo8"]) && !empty($sale->fields["archivo8"])) { ?><a href="<?php echo $sale->fields["archivo8"]; ?>"><?php echo $sale->fields["archivo8"]; ?></a><?php } else {
																																																							echo "No hay Archivo";
																																																						} ?></div>
				</div>
				<div class="form-group row">
					<label for="archivo" class="col-3"><?php echo __("Archivo 9"); ?></label>
					<div class="col-9"><input type="file" id="archivo9" name="archivo9" accept=".pdf,.doc,.docx" /></div>
					<div class="col-3"><?php if (isset($sale->fields["archivo9"]) && !empty($sale->fields["archivo9"])) { ?><a href="<?php echo $sale->fields["archivo9"]; ?>"><?php echo $sale->fields["archivo9"]; ?></a><?php } else {
																																																							echo "No hay Archivo";
																																																						} ?></div>
				</div>
				<div class="form-group row">
					<label for="archivo" class="col-3"><?php echo __("Archivo 10"); ?></label>
					<div class="col-9"><input type="file" id="archivo10" name="archivo10" accept=".pdf,.doc,.docx" /></div>
					<div class="col-3"><?php if (isset($sale->fields["archivo10"]) && !empty($sale->fields["archivo10"])) { ?><a href="<?php echo $sale->fields["archivo10"]; ?>"><?php echo $sale->fields["archivo10"]; ?></a><?php } else {
																																																								echo "No hay Archivo";
																																																							} ?></div>
				</div>
			</div>
			<div class="form-group row">
				<label for="estado" class="col-3"><?php echo __("Estado"); ?></label>
				<div class="col-7"><select name="estado" id="estado" class="custom-select">
						<option value="1" <?php if ($sale->fields["estado"]) { ?> selected="selected" <?php } ?>><?php echo __("Activo"); ?></option>
						<option value="0" <?php if (!$sale->fields["estado"]) { ?> selected="selected" <?php } ?>><?php echo __("Inactivo"); ?></option>
					</select></div>
			</div>
			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Orden"); ?></label>
				<div class="col-7"><input id="orden" name="orden" type="number" value="<?php echo $sale->fields["orden"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Orden"); ?>" required /></div>
			</div>
			<div class="form-group row">
				<div class="col-3"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO.MODULO; ?>"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
				<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2" data-loading-text="Verificando..."><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
			</div>

		</div>
	</div>

</form>

<script type="application/javascript">
	function validarmultiple() {

		if ($("#tipo").val() == '0') {
			$("#multiplearchivo1").show();
			$("#archivou").hide();

		} else {
			$("#archivou").show();
			$("#multiplearchivo1").hide();

		}


	}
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
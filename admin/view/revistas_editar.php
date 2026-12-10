<h4><?php echo __("Editar Revista"); ?></h4>

<form id="revistas-editando" name="revistas-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>revistas/editando/<?php echo $this->valor[0]; ?>/" enctype="multipart/form-data">

	<div class="row">
		<div class="col-12">&nbsp;</div>
	</div>

	<div class="row">
		<div class="col-12">


			<div class="form-group row">
				<label for="titulo" class="col-2"><?php echo __("Titulo"); ?></label>
				<div class="col-7"><input id="titulo" name="titulo" type="text" value="<?php echo $sale->fields["titulo"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Titulo"); ?>" /></div>
			</div>
			<div class="form-group row">
				<label for="titulo" class="col-2"><?php echo __("Producto"); ?></label>
				<div class="col-7"><input id="producto" name="producto" type="text" value="<?php echo $sale->fields["producto"]; ?>" class="form-control" data-placement="right" /></div>
			</div>
			<div class="form-group row">
				<label for="titulo" class="col-2"><?php echo __("Periodo"); ?></label>
				<div class="col-7"><input id="periodo" name="periodo" type="text" value="<?php echo $sale->fields["periodo"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Titulo"); ?>" /></div>
			</div>

			<div class="form-group row">
				<label for="titulo" class="col-2"><?php echo __("Tema"); ?></label>
				<div class="col-7"><input id="tema" name="tema" type="text" value="<?php echo $sale->fields["tema"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Titulo"); ?>" /></div>
			</div>
			<div class="form-group row">
				<label for="texto" class="col-3"><?php echo __("Texto"); ?></label>
				<div class="col-7"><textarea id="texto" name="texto" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Texto"); ?>"><?php echo $sale->fields["texto"]; ?></textarea></div>
			</div>
			<div class="form-group row">
				<label for="titulo" class="col-2"><?php echo __("Edicion"); ?></label>
				<div class="col-7"><input id="edicion" name="edicion" type="text" value="<?php echo $sale->fields["edicion"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la edicion"); ?>" /></div>
			</div>

			<div class="form-group row">
				<label for="fecha" class="col-2"><?php echo __("Fecha"); ?></label>
				<div class="col-7"><input id="fecha" name="fecha" type="text" value="<?php echo $sale->fields["fecha"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Fecha"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="archivo" class="col-3"><?php echo __("Archivo"); ?></label>
				<div class="col-6"><input type="file" id="archivo" name="archivo" accept=".pdf,.doc,.docx" /></div>
				<div class="col-3"><?php if (isset($sale->fields["archivo"]) && !empty($sale->fields["archivo"])) { ?><a href="<?php echo $sale->fields["archivo"]; ?>"><?php echo $sale->fields["archivo"]; ?></a><?php } else {
																																																					echo "No hay Archivo";
																																																				} ?></div>
			</div>
			<div class="form-group row">
				<label for="img" class="col-3"><?php echo __("Imagen"); ?></label>
				<div class="col-6"><input type="file" id="img" name="img" accept="image/*" /></div>
				<div class="col-3"><?php if (isset($sale->fields["img"]) && !empty($sale->fields["img"])) { ?><img src="<?php echo $sale->fields["img"]; ?>" class="img-fluid" /><?php } else {
																																													echo "No hay imagen";
																																												} ?></div>
			</div>
			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Etiqueta alt Img"); ?></label>
				<div class="col-7"><input id="alt1" name="alt1" type="text" value="<?php echo $sale->fields["alt1"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Etiqueta"); ?>" required /></div>
			</div>

			<div class="form-group row">
				<label for="estado" class="col-2"><?php echo __("Estado"); ?></label>
				<div class="col-7"><select name="estado" id="estado" class="custom-select">
						<option value="1" <?php if ($sale->fields["estado"]) { ?> selected="selected" <?php } ?>><?php echo __("Activo"); ?></option>
						<option value="0" <?php if (!$sale->fields["estado"]) { ?> selected="selected" <?php } ?>><?php echo __("Inactivo"); ?></option>
					</select></div>
			</div>


			<div class="form-group row">
				<div class="col-3"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO.MODULO; ?>"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
				<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2" data-loading-text="Verificando..."><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
			</div>

		</div>
	</div>

</form>

<script type="application/javascript">
	var pavem = 0;
	$(function() {

		$("#fecha").datepicker(dateconf);

		$("#revistas-editando").submit(function() {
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
<h4><?php echo __("Editar Contenido"); ?></h4>

<form id="contenidos-editando" name="contenidos-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>contenidos/editando/<?php echo $this->valor[0]; ?>/" enctype="multipart/form-data">

	<div class="row">
		<div class="col-12">&nbsp;</div>
	</div>

	<div class="row">
		<div class="col-12">
			<?php if ($sale->fields["nuevocontenido"] == 1) { ?>
				<div class="form-group row">
					<label for="titulo" class="col-3"><?php echo __("Sección"); ?></label>
					<div class="col-7">
						<select name="seccion" id="seccion" class="custom-select">
<option value="-1" <?php if (!isset($sale->fields["seccion"]) || $sale->fields["seccion"] == -1) { ?> selected="selected" <?php } ?>><?php echo __("Seleccione Seccion"); ?></option>
<option value="1" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 1) { ?> selected="selected" <?php } ?>><?php echo __("Home"); ?></option>
<option value="2" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 2) { ?> selected="selected" <?php } ?>><?php echo __("Quienes Somos"); ?></option>
<option value="3" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 3) { ?> selected="selected" <?php } ?>><?php echo __("Proyectos"); ?></option>
<option value="4" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 4) { ?> selected="selected" <?php } ?>><?php echo __("PNFH"); ?></option>
<option value="5" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 5) { ?> selected="selected" <?php } ?>><?php echo __("FNFH"); ?></option>
<option value="6" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 6) { ?> selected="selected" <?php } ?>><?php echo __("Ley de Trasparencia"); ?></option>
<option value="7" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 7) { ?> selected="selected" <?php } ?>><?php echo __("Recaudo"); ?></option>
<option value="8" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 8) { ?> selected="selected" <?php } ?>><?php echo __("Noticias y Eventos"); ?></option>
<option value="9" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 9) { ?> selected="selected" <?php } ?>><?php echo __("Bibliotecas"); ?></option>
<option value="10" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 10) { ?> selected="selected" <?php } ?>><?php echo __("Contactenos"); ?></option>
<option value="11" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 11) { ?> selected="selected" <?php } ?>><?php echo __("Contabilidad"); ?></option>
<option value="12" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 12) { ?> selected="selected" <?php } ?>><?php echo __("Coma Sano"); ?></option>
<option value="13" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 13) { ?> selected="selected" <?php } ?>><?php echo __("Amigos Del Fondo"); ?></option>
<option value="14" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 14) { ?> selected="selected" <?php } ?>><?php echo __("Trabaje Con Nosotros"); ?></option>
<option value="20" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 20) { ?> selected="selected" <?php } ?>><?php echo __("Niños"); ?></option>
<option value="30" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 30) { ?> selected="selected" <?php } ?>><?php echo __("Mujeres"); ?></option>
<option value="40" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 40) { ?> selected="selected" <?php } ?>><?php echo __("Estadisticas del Sector"); ?></option>
<option value="50" <?php if (isset($sale->fields["seccion"]) && $sale->fields["seccion"] == 50) { ?> selected="selected" <?php } ?>><?php echo __("Somos Agricultura"); ?></option>
						</select>
					</div>
				</div>

			<?php } ?>

			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Titulo"); ?></label>
				<div class="col-7"><input id="titulo" name="titulo" type="text" value="<?php echo $sale->fields["titulo"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Titulo"); ?>" /></div>
			</div>

			<div class="form-group row">
				<label for="subtitulo" class="col-3"><?php echo __("Subtitulo"); ?></label>
				<div class="col-7"><input id="subtitulo" name="subtitulo" type="text" value="<?php echo $sale->fields["subtitulo"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Subtitulo"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="img" class="col-3"><?php echo __("Img"); ?></label>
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
				<label for="texto1" class="col-2"><?php echo __("Contenido 1"); ?></label>
				<div class="col-7"><textarea id="texto1" name="texto1" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Texto1"); ?>"><?php echo $sale->fields["texto1"]; ?></textarea></div>
			</div>


			<div class="form-group row">
				<label for="texto2" class="col-2"><?php echo __("Contenido 2"); ?></label>
				<div class="col-7"><textarea id="texto2" name="texto2" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Texto2"); ?>"><?php echo $sale->fields["texto2"]; ?></textarea></div>
			</div>


			<div class="form-group row">
				<label for="texto1en" class="col-2"><?php echo __("Contenido 1 En Ingles"); ?></label>
				<div class="col-7"><textarea id="texto1en" name="texto1en" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Texto1en"); ?>"><?php echo $sale->fields["texto1en"]; ?></textarea></div>
			</div>


			<div class="form-group row">
				<label for="texto2en" class="col-2"><?php echo __("Contenido 2 En Ingles"); ?></label>
				<div class="col-7"><textarea id="texto2en" name="texto2en" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Texto2en"); ?>"><?php echo $sale->fields["texto2en"]; ?></textarea></div>
			</div>


			<div class="form-group row">
				<label for="estado" class="col-3"><?php echo __("Estado"); ?></label>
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

		$("#contenidos-editando").submit(function() {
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
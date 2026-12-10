<h4><?php echo __("Nuevo Contenido"); ?></h4>

<form id="contenidos-agregando" name="contenidos-agregando" class="form-horizontal" method="post" action="<?php echo PATO; ?>contenidos/agregando/" enctype="multipart/form-data">

	<div class="row">
		<div class="col-12">&nbsp;</div>
	</div>

	<div class="row">
		<div class="col-12">
			<div class="form-group row">
				<label for="titulo" class="col-2"><?php echo __("Sección"); ?></label>
				<div class="col-7">
					<select name="seccion" id="seccion" class="custom-select">
<option value="-1" <?php if (!isset($_POST["seccion"]) || $_POST["seccion"] == -1) { ?> selected="selected" <?php } ?>><?php echo __("Seleccione Seccion"); ?></option>
<?php if (in_array(1, $_SESSION['arrsecciones'])) { ?> <option value="1" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 1) { ?> selected="selected" <?php } ?>><?php echo __("Home"); ?></option> <?php } ?>
<?php if (in_array(2, $_SESSION['arrsecciones'])) { ?> <option value="2" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 2) { ?> selected="selected" <?php } ?>><?php echo __("Quienes Somos"); ?></option> <?php } ?>
<?php if (in_array(3, $_SESSION['arrsecciones'])) { ?> <option value="3" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 3) { ?> selected="selected" <?php } ?>><?php echo __("Proyectos"); ?></option> <?php } ?>
<?php if (in_array(4, $_SESSION['arrsecciones'])) { ?> <option value="4" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 4) { ?> selected="selected" <?php } ?>><?php echo __("PNFH"); ?></option> <?php } ?>
<?php if (in_array(5, $_SESSION['arrsecciones'])) { ?> <option value="5" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 5) { ?> selected="selected" <?php } ?>><?php echo __("FNFH"); ?></option> <?php } ?>
<?php if (in_array(6, $_SESSION['arrsecciones'])) { ?> <option value="6" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 6) { ?> selected="selected" <?php } ?>><?php echo __("Ley de Trasparencia"); ?></option> <?php } ?>
<?php if (in_array(7, $_SESSION['arrsecciones'])) { ?> <option value="7" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 7) { ?> selected="selected" <?php } ?>><?php echo __("Recaudo"); ?></option> <?php } ?>
<?php if (in_array(8, $_SESSION['arrsecciones'])) { ?> <option value="8" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 8) { ?> selected="selected" <?php } ?>><?php echo __("Noticias y Eventos"); ?></option> <?php } ?>
<?php if (in_array(9, $_SESSION['arrsecciones'])) { ?> <option value="9" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 9) { ?> selected="selected" <?php } ?>><?php echo __("Bibliotecas"); ?></option> <?php } ?>
<?php if (in_array(10, $_SESSION['arrsecciones'])) { ?> <option value="10" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 10) { ?> selected="selected" <?php } ?>><?php echo __("Contactenos"); ?></option> <?php } ?>
<?php if (in_array(11, $_SESSION['arrsecciones'])) { ?> <option value="11" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 11) { ?> selected="selected" <?php } ?>><?php echo __("Contabilidad"); ?></option> <?php } ?>
<?php if (in_array(12, $_SESSION['arrsecciones'])) { ?> <option value="12" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 12) { ?> selected="selected" <?php } ?>><?php echo __("Coma Sano"); ?></option> <?php } ?>
<?php if (in_array(13, $_SESSION['arrsecciones'])) { ?> <option value="13" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 13) { ?> selected="selected" <?php } ?>><?php echo __("Amigos Del Fondo"); ?></option> <?php } ?>
<?php if (in_array(14, $_SESSION['arrsecciones'])) { ?> <option value="14" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 14) { ?> selected="selected" <?php } ?>><?php echo __("Trabaje Con Nosotros"); ?></option> <?php } ?>
<?php if (in_array(20, $_SESSION['arrsecciones'])) { ?> <option value="20" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 20) { ?> selected="selected" <?php } ?>><?php echo __("Niños"); ?></option> <?php } ?>
<?php if (in_array(30, $_SESSION['arrsecciones'])) { ?> <option value="30" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 30) { ?> selected="selected" <?php } ?>><?php echo __("Mujeres"); ?></option> <?php } ?>
<?php if (in_array(40, $_SESSION['arrsecciones'])) { ?> <option value="40" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 40) { ?> selected="selected" <?php } ?>><?php echo __("Estadísticas Sector"); ?></option> <?php } ?>
<?php if (in_array(50, $_SESSION['arrsecciones'])) { ?> <option value="50" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 50) { ?> selected="selected" <?php } ?>><?php echo __("Somos Agricultura"); ?></option> <?php } ?>
					</select>
				</div>
			</div>

			<div class="form-group row">
				<label for="titulo" class="col-2"><?php echo __("Titulo"); ?></label>
				<div class="col-7"><input id="titulo" name="titulo" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Titulo"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="subtitulo" class="col-2"><?php echo __("Subtitulo"); ?></label>
				<div class="col-7"><input id="subtitulo" name="subtitulo" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Subtitulo"); ?>" /></div>
			</div>


			<div class="form-group row">
				<label for="img" class="col-3"><?php echo __("Img"); ?></label>
				<div class="col-9"><input type="file" id="img" name="img" accept="image/*" /></div>
			</div>
<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Etiqueta alt Img"); ?></label>
				<div class="col-7"><input id="alt1" name="alt1" type="text" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba la Etiqueta"); ?>" required /></div>
			</div>

			<div class="form-group row">
				<label for="texto1" class="col-2"><?php echo __("Contenido 1"); ?></label>
				<div class="col-7"><textarea id="texto1" name="texto1" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Texto1"); ?>"></textarea></div>
			</div>


			<div class="form-group row">
				<label for="texto2" class="col-2"><?php echo __("Contenido 2"); ?></label>
				<div class="col-7"><textarea id="texto2" name="texto2" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Texto2"); ?>"></textarea></div>
			</div>


			<div class="form-group row">
				<label for="texto1en" class="col-2"><?php echo __("Contenido 1 En Ingles"); ?></label>
				<div class="col-7"><textarea id="texto1en" name="texto1en" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Texto1en"); ?>"></textarea></div>
			</div>


			<div class="form-group row">
				<label for="texto2en" class="col-2"><?php echo __("Contenido 2 En Ingles"); ?></label>
				<div class="col-7"><textarea id="texto2en" name="texto2en" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Texto2en"); ?>"></textarea></div>
			</div>


			<div class="form-group row">
				<label for="estado" class="col-2"><?php echo __("Estado"); ?></label>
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
	<input type="hidden" value="1" name="nuevocontenido" id="nuevocontenido">
</form>

<script type="application/javascript">
	var pavem = 0;
	$(function() {

		$("#contenidos-agregando").submit(function() {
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
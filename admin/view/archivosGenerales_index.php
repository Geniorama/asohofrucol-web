<div>
	<h4><?php echo __("Archivos Generales"); ?> <span class="badge badge-primary"><?php if (isset($sale->_numOfRows)) {
																						echo $sale->_numOfRows;
																					} else {
																						echo "0";
																					} ?></span></h4>

	<nav class="navbar navbar-default" role="navigation">
		<div class="navbar-header">

			<form action="<?php echo PATO; ?>archivosGenerales/filtrar/" method="post" name="bannershome-filtrar" id="bannershome-filtrar" class="form-inline navbar-text">
				<div class="form-group">

					<input id="nombre" name="nombre" placeholder="<?php echo __("Titulo"); ?>" type="text" value="<?php if (isset($_POST["nombre"]) && $_POST["nombre"] != "") {
																														echo $_POST["nombre"];
																													} ?>" class="form-control" /><select name="estado" id="estado" class="custom-select">
						<option value="-1" <?php if (!isset($_POST["estado"]) || $_POST["estado"] == -1) { ?> selected="selected" <?php } ?>><?php echo __("Seleccione Estado"); ?></option>
						<option value="1" <?php if (isset($_POST["estado"]) && $_POST["estado"] == 1) { ?> selected="selected" <?php } ?>><?php echo __("Activo"); ?></option>
						<option value="0" <?php if (isset($_POST["estado"]) && $_POST["estado"] == 0) { ?> selected="selected" <?php } ?>><?php echo __("Inactivo"); ?></option>
					</select>
					<select name="seccion" id="seccion" class="custom-select">
						<option value="-1" <?php if (!isset($_POST["seccion"]) || $_POST["seccion"] == -1) { ?> selected="selected" <?php } ?>><?php echo __("Seleccione Seccion"); ?></option>
						<?php if ($_SESSION['JC_Perfil'] == 100 or $_SESSION['home'] == 1) { ?>
							<option value="1" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 1) { ?> selected="selected" <?php } ?>><?php echo __("Home"); ?></option>
						<?php } ?>
						<?php if ($_SESSION['JC_Perfil'] == 100 or $_SESSION['quienes'] == 1) { ?>
							<option value="2" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 2) { ?> selected="selected" <?php } ?>><?php echo __("Quienes Somos"); ?></option>
						<?php } ?>
						<?php if ($_SESSION['JC_Perfil'] == 100 or $_SESSION['proyectos'] == 1) { ?>
							<option value="3" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 3) { ?> selected="selected" <?php } ?>><?php echo __("Proyectos"); ?></option>
						<?php } ?>
						<?php if ($_SESSION['JC_Perfil'] == 100 or $_SESSION['pnfh'] == 1) { ?>
							<option value="4" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 4) { ?> selected="selected" <?php } ?>><?php echo __("PNFH"); ?></option>
						<?php } ?>
						<?php if ($_SESSION['JC_Perfil'] == 100 or $_SESSION['fnfh'] == 1) { ?>
							<option value="5" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 5) { ?> selected="selected" <?php } ?>><?php echo __("FNFH"); ?></option>
						<?php } ?>
						<?php if ($_SESSION['JC_Perfil'] == 100 or $_SESSION['leytrasparencia'] == 1) { ?>
							<option value="6" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 6) { ?> selected="selected" <?php } ?>><?php echo __("Ley de Trasparencia"); ?></option>
						<?php } ?>
						<?php if ($_SESSION['JC_Perfil'] == 100 or $_SESSION['recaudo'] == 1) { ?>
							<option value="7" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 7) { ?> selected="selected" <?php } ?>><?php echo __("Recaudo"); ?></option>
						<?php } ?>
						<?php if ($_SESSION['JC_Perfil'] == 100 or $_SESSION['noticias'] == 1) { ?>
							<option value="8" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 8) { ?> selected="selected" <?php } ?>><?php echo __("Noticias y Eventos"); ?></option>
						<?php } ?>
						<?php if ($_SESSION['JC_Perfil'] == 100 or $_SESSION['biblioteca'] == 1) { ?>
							<option value="9" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 9) { ?> selected="selected" <?php } ?>><?php echo __("Bibliotecas"); ?></option>
						<?php } ?>
						<?php if ($_SESSION['JC_Perfil'] == 100 or $_SESSION['contactenos'] == 1) { ?>
							<option value="10" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 10) { ?> selected="selected" <?php } ?>><?php echo __("Contactenos"); ?></option>
						<?php  } ?>
						<?php if ($_SESSION['JC_Perfil'] == 100 or $_SESSION['contabilidad'] == 1) { ?>
							<option value="11" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 11) { ?> selected="selected" <?php } ?>><?php echo __("Contabilidad"); ?></option>
						<?php } ?>
						<?php if ($_SESSION['JC_Perfil'] == 100 or $_SESSION['comasano'] == 1) { ?>
							<option value="12" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 12) { ?> selected="selected" <?php } ?>><?php echo __("Coma Sano"); ?></option>
						<?php } ?>
						<?php if ($_SESSION['JC_Perfil'] == 100 or $_SESSION['amigos'] == 1) { ?>
							<option value="13" <?php if (isset($_POST["seccion"]) && $_POST["seccion"] == 13) { ?> selected="selected" <?php } ?>><?php echo __("Amigos Del Fondo"); ?></option>
						<?php } ?>
					</select>
					<button type="submit" class="btn btn-primary form-control"><i class="fas fa-search"></i> <?php echo __("Buscar"); ?></button>
				</div>

			</form>

		</div>
	</nav>

	<?php if ($sale->EOF) { ?><div class="row">
			<div class="col-12" align="left"><?php
												if ($msg == 1) echo __("No hay archivosGenerales");
												if ($msg == 2) echo __("Para ver resultados por favor filtre primero");
												?></div>
		</div><?php } else { ?>
		<div class="table-responsive">
			<table border="0" id="tb_sale_bannershome" class="table table-bordered table-striped table-hover table-condensed">
				<thead>
					<tr class="hidden">
						<th align="left" valign="top"><?php echo __("Secci&oacute;n"); ?></th>
						<th align="left" valign="top"><?php echo __("Titulo"); ?></th>
						<th align="left" valign="top"><?php echo __("Estado"); ?></th>

						<th class="acciones" align="center" width="130"><?php echo __("Acciones"); ?></th>
					</tr>
				</thead>
				<tbody><?php
						$j = 1;
						$i = 0;
						while (!$sale->EOF) { ?>
						<tr id="trtr<?php echo $sale->fields["id"]; ?>" itemscope itemtype="">
							<td align="left" valign="top"><?php if ($sale->fields["seccion"] == 1) {
																echo "Home";
															}
															if ($sale->fields["seccion"] == 2) {
																echo "Quienes Somos";
															}
															if ($sale->fields["seccion"] == 3) {
																echo "Proyectos";
															}
															if ($sale->fields["seccion"] == 4) {
																echo "PNFH";
															}
															if ($sale->fields["seccion"] == 5) {
																echo "FNFH";
															}
															if ($sale->fields["seccion"] == 6) {
																echo "Ley de Trasparencia";
															}
															if ($sale->fields["seccion"] == 7) {
																echo "Recaudo";
															}
															if ($sale->fields["seccion"] == 8) {
																echo "Noticias y Eventos";
															}
															if ($sale->fields["seccion"] == 9) {
																echo "Bibliotecas";
															}
															if ($sale->fields["seccion"] == 10) {
																echo "Contactenos";
															}

															if ($sale->fields["seccion"] == 11) {
																echo "Contabilidad";
															}
															?></td>

							<td align="left" valign="top"><?php echo $sale->fields["nombre"]; ?></td>
							<td align="left" valign="top"><?php if ($sale->fields["estado"]) {
																echo __("Activo");
															} else {
																echo __("Inactivo");
															} ?></td>
							<td align="center" valign="top">
								<a href="<?php echo PATO; ?>archivosGenerales/editar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Editar"); ?>" class="btn btn-default"><i class="fas fa-edit"></i></a>
								<?php if ($sale->fields["seccion"] == NULL) { ?>
									<a href="JavaScript:;" onClick="eliminararchivosGenerales(<?php echo $sale->fields["id"]; ?>)" data-toggle="tooltip" title="<?php echo __("Eliminar"); ?>" class="btn btn-default"><i class="fas fa-trash"></i></a>


								<?php } ?>

							</td>
						</tr><?php if ($j == 1) {
									$j = 2;
								} else {
									$j = 1;
								}
								$sale->MoveNext();
								$i++;
							}
							$sale->Move(0); ?>
				</tbody>
			</table>
		</div>

		<!--
<div id="pager2" class="pager2 my-2 mx-0">
<form class="form-inline">
<div class="btn-group">
	<button type="button" class="btn btn-default first"><i class="fas fa-fast-backward"></i></button>
	<button type="button" class="btn btn-default prev"><i class="fas fa-backward"></i></button>
	<button type="button" class="btn btn-default"><span class="pagedisplay">&nbsp;</span></button>
	<button type="button" class="btn btn-default next"><i class="fas fa-forward"></i></button>
	<button type="button" class="btn btn-default last"><i class="fas fa-fast-forward"></i></button>
</div>
<div class="form-group" data-placement="right" data-toggle="tooltip" title="<?php echo __("Registros por pagina"); ?>"><select id="rpp" class="custom-select pagesize"><option value="10">10</option><option value="20">20</option><option value="50">50</option><option value="100">100</option>
</select></div>
</form>
</div> -->

		<script type="application/javascript">
			$(function() {
				$("#rpp").val(<?php echo RPP; ?>);
				$("#tb_sale_bannershome").tablesorter({
					headers: {
						1: {
							sorter: false
						}
					},
					widgets: ["zebra"]
				});
				$("#tb_sale_bannershome").tablesorterPager({
					container: $(".pager2"),
					ajaxUrl: null,
					output: "{startRow} <?php echo __("a"); ?> {endRow} <?php echo __("de un total de"); ?> {totalRows}",
					updateArrows: true,
					page: 0,
					size: <?php echo RPP; ?>,
					fixedHeight: false,
					removeRows: true,
					cssNext: ".next",
					cssPrev: ".prev",
					cssFirst: ".first",
					cssLast: ".last",
					cssPageDisplay: ".pagedisplay",
					cssPageSize: ".pagesize",
					cssDisabled: "disabled"
				});
			});

			function eliminararchivosGenerales(a) {
				confirma1('<?php echo iinterro() . __("Esta seguro de eliminar El Archivo?"); ?>', '<?php echo __("Si"); ?>', 'eliminandoarchivosGenerales', a)
			}

			function eliminandoarchivosGenerales(a) {
				window.location.href = "<?php echo PATO; ?>archivosGenerales/eliminar/" + a + "/";
			}
		</script><?php } ?>

	<form class="form-inline">

		<div class="form-group"><button type="button" class="btn btn-primary form-control" onClick="location.href='<?php echo PATO; ?>/archivosgenerales/agregar/';"><i class="fas fa-plus"></i>&nbsp;&nbsp;<?php echo __("Agregar"); ?></button></div>
		<div class="form-group"><button type="button" class="btn btn-primary form-control" onClick="location.href='<?php echo PATO; ?>';"><i class="fas fa-home"></i>&nbsp;&nbsp;<?php echo __("Inicio"); ?></button></div>

	</form>
</div>
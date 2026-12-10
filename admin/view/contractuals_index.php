<div>
	<h4><?php echo __("Archivos Leyes"); ?> <span class="badge badge-primary"><?php if (isset($sale->_numOfRows)) {
																							echo $sale->_numOfRows;
																						} else {
																							echo "0";
																						} ?></span></h4>

	<nav class="navbar navbar-default" role="navigation">
		<div class="navbar-header">

			<form action="<?php echo PATO; ?>contractuals/filtrar/" method="post" name="bannershome-filtrar" id="bannershome-filtrar" class="form-inline navbar-text">
				<div class="form-group">

					<input id="nombre" name="nombre" placeholder="<?php echo __("Titulo"); ?>" type="text" value="<?php if (isset($_POST["nombre"]) && $_POST["nombre"] != "") {
																														echo $_POST["nombre"];
																													} ?>" class="form-control" /><select name="estado" id="estado" class="custom-select">
						<option value="-1" <?php if (!isset($_POST["estado"]) || $_POST["estado"] == -1) { ?> selected="selected" <?php } ?>><?php echo __("Seleccione Estado"); ?></option>
						<option value="1" <?php if (isset($_POST["estado"]) && $_POST["estado"] == 1) { ?> selected="selected" <?php } ?>><?php echo __("Activo"); ?></option>
						<option value="0" <?php if (isset($_POST["estado"]) && $_POST["estado"] == 0) { ?> selected="selected" <?php } ?>><?php echo __("Inactivo"); ?></option>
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
						<th align="left" valign="top"><?php echo __("Categoria"); ?></th>
						<th align="left" valign="top"><?php echo __("Orden"); ?></th>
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
							<td align="left" valign="top"><?php if ($sale->fields["categoria"] == 1) {

																echo __("INFORMACIÓN GENERAL");
															}


															if ($sale->fields["categoria"] == 2) {

																echo __("PRESUPUESTO GENERAL");
															}
															if ($sale->fields["categoria"] == 3) {

																echo __("DIRECTORIO ASOHOFRUCOL");
															}
															if ($sale->fields["categoria"] == 4) {

																echo __("MARCO LEGAL");
															}
															if ($sale->fields["categoria"] == 5) {

																echo __("RESULTADO DE AUDITORIAS");
															}
															if ($sale->fields["categoria"] == 6) {

																echo __("CONTRATACIÓN Y COMPRAS");
															}
															if ($sale->fields["categoria"] == 7) {

																echo __("DESCRIPCIÓN DE PROCEDIMIENTOS  Y CRITERIOS  PARA TOMA DE DECISIONES");
															}
															if ($sale->fields["categoria"] == 8) {

																echo __("MECANISMOS DE PARTICIPACIÓN");
															}
															if ($sale->fields["categoria"] == 9) {

																echo __("PETICIONES, QUEJAS Y RECLAMOS");
															}
															if ($sale->fields["categoria"] == 10) {

																echo __("INFORMES DE GESTIÓN");
															}
															if ($sale->fields["categoria"] == 11) {

																echo __("GESTIÓN DOCUMENTAL");
															}
															if ($sale->fields["categoria"] == 12) {

																echo __("OTROS");
															}
															/*if ($sale->fields["categoria"] == 13) {

																echo __("INFORMACIÓN CONTRACTUAL");
															}*/
															if ($sale->fields["categoria"] == 14) {

																echo __("ACTAS FNFH");
															}



															?></td>
							<td align="left" valign="top"><?php echo $sale->fields["orden"]; ?></td>
							<td align="left" valign="top"><?php echo $sale->fields["titulo"]; ?></td>
							<td align="left" valign="top"><?php if ($sale->fields["estado"]) {
																echo __("Activo");
															} else {
																echo __("Inactivo");
															} ?></td>
							<td align="center" valign="top">
								<a href="<?php echo PATO; ?>contractuals/editar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Editar"); ?>" class="btn btn-default"><i class="fas fa-edit"></i></a>
								<a href="JavaScript:;" onClick="eliminarcontractuals(<?php echo $sale->fields["id"]; ?>)" data-toggle="tooltip" title="<?php echo __("Eliminar"); ?>" class="btn btn-default"><i class="fas fa-trash"></i></a>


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

			function eliminarcontractuals(a) {
				confirma1('<?php echo iinterro() . __("Esta seguro de eliminar La Ley O Decreto?"); ?>', '<?php echo __("Si"); ?>', 'eliminandocontractuals', a)
			}

			function eliminandocontractuals(a) {
				window.location.href = "<?php echo PATO; ?>contractuals/eliminar/" + a + "/";
			}
		</script><?php } ?>

	<form class="form-inline">

		<div class="form-group"><button type="button" class="btn btn-primary form-control" onClick="location.href='<?php echo PATO; ?>contractuals/agregar/';"><i class="fas fa-plus"></i>&nbsp;&nbsp;<?php echo __("Nuevo"); ?></button></div>

		<div class="form-group"><button type="button" class="btn btn-primary form-control" onClick="location.href='<?php echo PATO; ?>';"><i class="fas fa-home"></i>&nbsp;&nbsp;<?php echo __("Inicio"); ?></button></div>

	</form>
</div>
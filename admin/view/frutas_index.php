<div>
	<h4><?php echo __("Frutas y Hortalizas"); ?> <span class="badge badge-primary"><?php if (isset($sale->_numOfRows)) {
																						echo $sale->_numOfRows;
																					} else {
																						echo "0";
																					} ?></span></h4>

	<nav class="navbar navbar-default" role="navigation">
		<div class="navbar-header">

			<form action="<?php echo PATO; ?>frutas/filtrar/" method="post" name="frutas-filtrar" id="frutas-filtrar" class="form-inline navbar-text">
				<div class="form-group">

					<input id="titulo" name="titulo" placeholder="<?php echo __("Titulo"); ?>" type="text" value="<?php if (isset($_POST["titulo"]) && $_POST["titulo"] != "") {
																														echo $_POST["titulo"];
																													} ?>" class="form-control" />
					<button type="submit" class="btn btn-primary form-control"><i class="fas fa-search"></i> <?php echo __("Buscar"); ?></button>
				</div>

			</form>

		</div>
	</nav>

	<?php if ($sale->EOF) { ?><div class="row">
			<div class="col-12" align="left"><?php
												if ($msg == 1) echo __("No hay Frutas y Hortalizas");
												if ($msg == 2) echo __("Para ver resultados por favor filtre primero");
												?></div>
		</div><?php } else { ?>
		<div class="table-responsive">
			<table border="0" id="tb_sale_frutas" class="table table-bordered table-striped table-hover table-condensed">
				<thead>
					<tr class="hidden">
					<th align="left" valign="top"><?php echo __("Orden"); ?></th>
						<th align="left" valign="top"><?php echo __("Titulo"); ?></th>
						<th align="left" valign="top"><?php echo __("Tipo"); ?></th>
						<th align="left" valign="top"><?php echo __("Estado"); ?></th>
						<th class="acciones" align="center" width="130"><?php echo __("Acciones"); ?></th>
					</tr>
				</thead>
				<tbody><?php
						$j = 1;
						$i = 0;
						while (!$sale->EOF) { ?>
						<tr id="trtr<?php echo $sale->fields["id"]; ?>" itemscope itemtype="">
						<td align="left" valign="top"><?php echo $sale->fields["orden"]; ?></td>
							<td align="left" valign="top"><?php echo $sale->fields["titulo"]; ?></td>
							<td align="left" valign="top"><?php if ($sale->fields["tipo"]) {
																echo __("Frutas");
															} else {
																echo __("Hortalizas");
															} ?>
							<td align="left" valign="top"><?php if ($sale->fields["estado"]) {
																echo __("Activo");
															} else {
																echo __("Inactivo");
															} ?></td>
							<td align="center" valign="top">


								<a href="<?php echo PATO; ?>frutas/editar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Editar"); ?>" class="btn btn-default"><i class="fas fa-edit"></i></a>

								<a href="JavaScript:;" onClick="eliminarfrutas(<?php echo $sale->fields["id"]; ?>)" data-toggle="tooltip" title="<?php echo __("Eliminar"); ?>" class="btn btn-default"><i class="fas fa-trash"></i></a>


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




		<script type="application/javascript">
			$(function() {
				$("#rpp").val(<?php echo RPP; ?>);
				$("#tb_sale_frutas").tablesorter({
					headers: {
						1: {
							sorter: false
						}
					},
					widgets: ["zebra"]
				});
				$("#tb_sale_frutas").tablesorterPager({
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

			function eliminarfrutas(a) {
				confirma1('<?php echo iinterro() . __("Esta seguro de eliminar Certificacion?"); ?>', '<?php echo __("Si"); ?>', 'eliminandofrutas', a)
			}

			function eliminandofrutas(a) {
				window.location.href = "<?php echo PATO; ?>frutas/eliminar/" + a + "/";
			}
		</script><?php } ?>

	<form class="form-inline">

		<div class="form-group"><button type="button" class="btn btn-primary form-control" onClick="location.href='<?php echo PATO; ?>frutas/agregar/';"><i class="fas fa-plus"></i>&nbsp;&nbsp;<?php echo __("Nuevo"); ?></button></div>

		<div class="form-group"><button type="button" class="btn btn-primary form-control" onClick="location.href='<?php echo PATO; ?>';"><i class="fas fa-home"></i>&nbsp;&nbsp;<?php echo __("Inicio"); ?></button></div>

	</form>
</div>
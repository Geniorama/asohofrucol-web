<div>
	<h4><?php echo __("Contenidos"); ?> <span class="badge badge-primary"><?php if(isset($sale->_numOfRows)){echo $sale->_numOfRows;}else{echo "0";} ?></span></h4>

	<nav class="navbar navbar-default" role="navigation">
		<div class="navbar-header">

			<form action="<?php echo PATO; ?>contenidos/filtrar/" method="post" name="contenidos-filtrar" id="contenidos-filtrar" class="form-inline navbar-text">
				<div class="form-group">
					<input id="titulo" name="titulo" placeholder="<?php echo __("Titulo"); ?>" type="text" value="<?php if(isset($_POST["titulo"]) && $_POST["titulo"] != ""){echo $_POST["titulo"];} ?>" class="form-control" /><select name="estado" id="estado" class="custom-select">
						<option value="-1" <?php if(!isset($_POST["estado"]) || $_POST["estado"] == -1){ ?> selected="selected" <?php } ?>><?php echo __("Seleccione Estado"); ?></option>
						<option value="1" <?php if(isset($_POST["estado"]) && $_POST["estado"] == 1){ ?> selected="selected" <?php } ?>><?php echo __("Activo"); ?></option>
						<option value="0" <?php if(isset($_POST["estado"]) && $_POST["estado"] == 0){ ?> selected="selected" <?php } ?>><?php echo __("Inactivo"); ?></option>
					</select>
					<select name="seccion" id="seccion" class="custom-select">
<option value="-1" <?php if(!isset($_POST["seccion"]) || $_POST["seccion"] == -1){ ?> selected="selected" <?php } ?>><?php echo __("Seleccione Seccion"); ?></option>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['home'] == 1){ ?>
	<option value="1" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 1){ ?> selected="selected" <?php } ?>><?php echo __("Home"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['quienes'] == 1){ ?>
	<option value="2" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 2){ ?> selected="selected" <?php } ?>><?php echo __("Quienes Somos"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['proyectos'] == 1){ ?>
	<option value="3" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 3){ ?> selected="selected" <?php } ?>><?php echo __("Proyectos"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['pnfh'] == 1){ ?>
	<option value="4" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 4){ ?> selected="selected" <?php } ?>><?php echo __("PNFH"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['fnfh'] == 1){ ?>
	<option value="5" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 5){ ?> selected="selected" <?php } ?>><?php echo __("FNFH"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['leytrasparencia'] == 1){ ?>
	<option value="6" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 6){ ?> selected="selected" <?php } ?>><?php echo __("Ley de Trasparencia"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['recaudo'] == 1){ ?>
	<option value="7" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 7){ ?> selected="selected" <?php } ?>><?php echo __("Recaudo"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['noticias'] == 1){ ?>
	<option value="8" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 8){ ?> selected="selected" <?php } ?>><?php echo __("Noticias y Eventos"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['biblioteca'] == 1){ ?>
	<option value="9" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 9){ ?> selected="selected" <?php } ?>><?php echo __("Bibliotecas"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['contactenos'] == 1){ ?>
	<option value="10" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 10){ ?> selected="selected" <?php } ?>><?php echo __("Contactenos"); ?></option>
<?php  } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['contabilidad'] == 1){ ?>
	<option value="11" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 11){ ?> selected="selected" <?php } ?>><?php echo __("Contabilidad"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['comasano'] == 1){ ?>
	<option value="12" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 12){ ?> selected="selected" <?php } ?>><?php echo __("Coma Sano"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['amigos'] == 1){ ?>
	<option value="13" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 13){ ?> selected="selected" <?php } ?>><?php echo __("Amigos Del Fondo"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['trabaje'] == 1){ ?>
	<option value="14" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 14){ ?> selected="selected" <?php } ?>><?php echo __("Trabaje Con Nosotros"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['trabaje'] == 1){ ?>
	<option value="20" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 20){ ?> selected="selected" <?php } ?>><?php echo __("Niños"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 or $_SESSION['trabaje'] == 1){ ?>
	<option value="30" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 30){ ?> selected="selected" <?php } ?>><?php echo __("Mujeres"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 || $_SESSION['perfil_id'] == 7 || $_SESSION['proyectos'] == 1){ ?>
	<option value="40" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 40){ ?> selected="selected" <?php } ?>><?php echo __("Estadísticas del sector"); ?></option>
<?php } ?>
<?php if($_SESSION['JC_Perfil'] == 100 || $_SESSION['perfil_id'] == 7 || $_SESSION['proyectos'] == 1){ ?>
	<option value="50" <?php if(isset($_POST["seccion"]) && $_POST["seccion"] == 50){ ?> selected="selected" <?php } ?>><?php echo __("Somos Agricultura"); ?></option>
<?php } ?>
					</select>
					<button type="submit" class="btn btn-primary form-control"><i class="fas fa-search"></i> <?php echo __("Buscar"); ?></button>
				</div>

			</form>

		</div>
	</nav>

	<?php if($sale->EOF){ ?><div class="row">
			<div class="col-12" align="left"><?php
												if($msg == 1) echo __("No hay Contenidos");
												if($msg == 2) echo __("Para ver resultados por favor filtre primero");
												?></div>
		</div><?php }else{ ?>
		<div class="table-responsive">
			<table border="0" id="tb_sale_contenidos" class="table table-bordered table-striped table-hover table-condensed">
				<thead>
					<tr class="hidden">
						<th align="left" valign="top"><?php echo __("Secci&oacute;n"); ?></th>
						<th align="left" valign="top"><?php echo __("Titulo"); ?></th>
						<th align="left" valign="top"><?php echo __("Subtitulo"); ?></th>
						<th align="left" valign="top"><?php echo __("Estado"); ?></th>
						<th class="acciones" align="center" width="130"><?php echo __("Acciones"); ?></th>
					</tr>
				</thead>
				<tbody><?php
						$j = 1;
						$i = 0;
						while (!$sale->EOF){ ?>
						<tr id="trtr<?php echo $sale->fields["id"]; ?>" itemscope itemtype="">
							<td align="left" valign="top"><?php
if($sale->fields["seccion"] == 1){echo "Home";}
if($sale->fields["seccion"] == 2){echo "Quienes Somos";}
if($sale->fields["seccion"] == 3){echo "Proyectos";}
if($sale->fields["seccion"] == 4){echo "PNFH";}
if($sale->fields["seccion"] == 5){echo "FNFH";}
if($sale->fields["seccion"] == 6){echo "Ley de Trasparencia";}
if($sale->fields["seccion"] == 7){echo "Recaudo";}
if($sale->fields["seccion"] == 8){echo "Noticias y Eventos";}
if($sale->fields["seccion"] == 9){echo "Bibliotecas";}
if($sale->fields["seccion"] == 10){echo "Contactenos";}
if($sale->fields["seccion"] == 11){echo "Contabilidad";}
if($sale->fields["seccion"] == 12){echo "Coma Sano";}
if($sale->fields["seccion"] == 13){echo "Amigos del Fondo";}
if($sale->fields["seccion"] == 14){echo "Trabaje Con Nosotros";}
if($sale->fields["seccion"] == 20){echo "Niños";}
if($sale->fields["seccion"] == 30){echo "Mujeres";}
if($sale->fields["seccion"] == 40){echo "Estadísticas del sector";}
if($sale->fields["seccion"] == 50){echo "Somos Agricultura";}
															?></td>

							<td align="left" valign="top"><?php echo $sale->fields["titulo"]; ?></td>
							<td align="left" valign="top"><?php echo $sale->fields["subtitulo"]; ?></td>
							<td align="left" valign="top"><?php if($sale->fields["estado"]){echo __("Activo");}else{echo __("Inactivo");} ?></td>
							<td align="center" valign="top">
<a href="<?php echo PATO; ?>contenidos/editar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Editar"); ?>" class="btn btn-default"><i class="fas fa-edit"></i></a>
<?php if($sale->fields["estado"] == 1){ ?>
	<a href="<?php echo PATO; ?>contenidos/desactivar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Desactivar"); ?>" class="btn btn-default"><i class="fas fa-thumbs-o-down"></i></a>
<?php }else{ ?>
	<a href="<?php echo PATO; ?>contenidos/activar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Activar"); ?>" class="btn btn-default"><i class="fas fa-thumbs-o-up"></i></a>
<?php } ?>
<?php if($sale->fields["nuevocontenido"] == 1){ ?>
	<a href="JavaScript:;" onClick="eliminarcontenidos(<?php echo $sale->fields["id"]; ?>)" data-toggle="tooltip" title="<?php echo __("Eliminar"); ?>" class="btn btn-default"><i class="fas fa-trash"></i></a>
<?php } ?>
							</td>
						</tr><?php if($j == 1){
									$j = 2;
								}else{
									$j = 1;
								}
								$sale->MoveNext();
								$i++;
							}
							$sale->Move(0); ?>
				</tbody>
			</table>
		</div>


		<!--<div id="pager2" class="pager2 my-2 mx-0">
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
</div>-->

		<script type="application/javascript">
			$(function(){
				$("#rpp").val(<?php echo RPP; ?>);
				$("#tb_sale_contenidos").tablesorter({
					headers: {
						3: {
							sorter: false
						}
					},
					widgets: ["zebra"]
				});
				$("#tb_sale_contenidos").tablesorterPager({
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

			function eliminarcontenidos(a){
				confirma1('<?php echo iinterro() . __("Esta seguro de eliminar Contenido?"); ?>', '<?php echo __("Si"); ?>', 'eliminandocontenidos', a)
			}

			function eliminandocontenidos(a){
				window.location.href = "<?php echo PATO; ?>contenidos/eliminar/" + a + "/";
			}
		</script><?php } ?>

	<form class="form-inline">

		<div class="form-group"><button type="button" class="btn btn-primary form-control" onClick="location.href='<?php echo PATO; ?>contenidos/agregar/';"><i class="fas fa-plus"></i>&nbsp;&nbsp;<?php echo __("Nuevo"); ?></button></div>

		<div class="form-group"><button type="button" class="btn btn-primary form-control" onClick="location.href='<?php echo PATO; ?>';"><i class="fas fa-home"></i>&nbsp;&nbsp;<?php echo __("Inicio"); ?></button></div>

	</form>
</div>
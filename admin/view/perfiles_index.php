<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1><?php echo __("Perfiles"); ?> <span class="badge badge-primary"><?php if (isset($sale->_numOfRows)) {
																						echo $sale->_numOfRows;
																					} else {
																						echo "0";
																					} ?></span></h1>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?php echo PATO; ?>">Home</a></li>
					<li class="breadcrumb-item active">Perfiles</li>
				</ol>
			</div>
		</div>
	</div>
</section>

<div class="container-fluid">
	<div class="row">
		<div class="col-12"><a class="btn btn-primary" href="<?php echo PATO; ?>perfiles/agregar/"><i class="fas fa-plus"></i> Agregar nuevo</a></div>

	</div>


	<?php if ($sale->EOF) { ?>
		<div class="row">
			<div class="col-12" align="left"><?php
												if ($msg == 1) echo __("No hay Perfiles");
												if ($msg == 2) echo __("Para ver resultados por favor filtre primero");
												?></div>
		</div>
	<?php } else { ?>
		<table id="tb_sale_admins" class="table table-bordered table-striped">
			<thead>
				<tr>
					<th><?php echo __("Nombre"); ?></th>

					<th><?php echo __("Acciones"); ?></th>
				</tr>
			</thead>
			<tbody><?php
					$j = 1;
					$i = 0;
					while (!$sale->EOF) { ?>
					<tr id="trtr<?php echo $sale->fields["id"]; ?>">
						<td><?php echo $sale->fields["nombre"]; ?></td>
						<td>
							<a href="<?php echo PATO; ?>perfiles/editar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Editar"); ?>" class="btn btn-default"><i class="fas fa-edit"></i></a>
							<a href="JavaScript:;" onClick="eliminarperfil(<?php echo $sale->fields["id"]; ?>)" data-toggle="tooltip" title="<?php echo __("Eliminar"); ?>" class="btn btn-default"><i class="fas fa-trash"></i></a>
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
			<tfoot>
				<tr>
					<th><?php echo __("Nombre"); ?></th>

					<th><?php echo __("Acciones"); ?></th>
				</tr>
			</tfoot>
		</table>
	<?php } ?>

</div>
<script>
	$(function() {});

	function eliminarperfil(a) {
		confirma1('<?php echo iinterro() . __("Esta seguro de eliminar El Perfil?"); ?>', '<?php echo __("Si"); ?>', 'eliminandoperfiles', a)
	}

	function eliminandoperfiles(a) {
		window.location.href = "<?php echo PATO; ?>perfiles/eliminar/" + a + "/";
	}
</script>
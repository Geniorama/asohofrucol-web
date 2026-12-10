
<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6"><h1><?php echo __(""); ?> <span class="badge badge-primary"><?php if(isset($sale->_numOfRows)){echo $sale->_numOfRows;}else{echo "0";} ?></span></h1></div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?php echo PATO; ?>">Home</a></li>
					<li class="breadcrumb-item active"></li>
				</ol>
			</div>
		</div>
	</div>
</section>

<div class="container-fluid">

<div class="row">
	<div class="col-12"><a class="btn btn-primary" href="<?php echo PATO; ?>/agregar/"><i class="fas fa-plus"></i> Agregar nuevo</a></div>
	<div class="col-12">
		<form action="<?php echo PATO; ?>/filtrar/" method="post" name="-filtrar" id="-filtrar" class="form-inline navbar-text">
			<div class="form-group">
				<label for="nombre">Busqueda :</label>

				<button type="submit" class="btn btn-primary form-control"><i class="fas fa-search"></i> <?php echo __("Buscar"); ?></button>
			</div>
		</form>
	</div>
</div>

<?php if($sale->EOF){ ?>
	<div class="row">
		<div class="col-12" align="left"><?php
		if($msg==1)echo __("No hay ");
		if($msg==2)echo __("Para ver resultados por favor filtre primero");
		?></div>
	</div>
<?php }else{ ?>
	<table id="tb_sale_" class="table table-bordered table-striped">
		<thead>
			<tr>
				<th class="acciones"><?php echo __("Acciones"); ?></th>
			</tr>
		</thead>
		<tbody><?php
		$j=1;$i=0;
			while(!$sale->EOF){ ?>
			<tr id="trtr<?php echo $sale->fields["id"]; ?>" itemscope itemtype="">
<td align="center" valign="top">

<a href="<?php echo PATO; ?>/ver/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Ver"); ?>" class="btn btn-default"><i class="fas fa-eye"></i></a>

<a href="<?php echo PATO; ?>/editar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Editar"); ?>" class="btn btn-default"><i class="fas fa-edit"></i></a>

				</td>
			</tr><?php if($j==1){$j=2;}else{$j=1;}$sale->MoveNext();$i++;}$sale->Move(0); ?>
		</tbody>
		<tfoot>
			<tr>

				<th class="acciones"><?php echo __("Acciones"); ?></th>
			</tr>
		</tfoot>
	</table>
<?php } ?>

</div>
<script>
$(function(){});
function eliminar(a){confirma1('<?php echo iinterro().__("Esta seguro de eliminar ?"); ?>','<?php echo __("Si"); ?>','eliminando',a)}
function eliminando(a){window.location.href = "<?php echo PATO; ?>/eliminar/"+a+"/";}
</script>

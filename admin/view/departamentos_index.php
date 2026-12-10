
<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6"><h1><?php echo __("Departamentos"); ?> <span class="badge badge-primary"><?php if(isset($sale->_numOfRows)){echo $sale->_numOfRows;}else{echo "0";} ?></span></h1></div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?php echo PATO; ?>">Home</a></li>
					<li class="breadcrumb-item active">Departamentos</li>
				</ol>
			</div>
		</div>
	</div>
</section>

<div class="container-fluid">

<div class="row">
	<div class="col-12"><a class="btn btn-primary" href="<?php echo PATO; ?>departamentos/agregar/"><i class="fas fa-plus"></i> Agregar nuevo</a></div>
	<div class="col-12">
		<form action="<?php echo PATO; ?>departamentos/filtrar/" method="post" name="departamentos-filtrar" id="departamentos-filtrar" class="form-inline navbar-text">
			<div class="form-group">
				<label for="nombre">Busqueda :</label>
<input id="departamento" name="departamento" placeholder="<?php echo __("Departamento"); ?>" type="text" value="<?php if(isset($_POST["departamento"]) && $_POST["departamento"]!=""){echo $_POST["departamento"];} ?>" class="form-control" /><select name="estado" id="estado" class="custom-select">
	<option value="-1"<?php if(!isset($_POST["estado"]) || $_POST["estado"]==-1){ ?> selected="selected"<?php } ?>><?php echo __("Seleccione Estado"); ?></option>
	<option value="1"<?php if(isset($_POST["estado"]) && $_POST["estado"]==1){ ?> selected="selected"<?php } ?>><?php echo __("Activo"); ?></option>
	<option value="0"<?php if(isset($_POST["estado"]) && $_POST["estado"]==0){ ?> selected="selected"<?php } ?>><?php echo __("Inactivo"); ?></option>
</select>
				<button type="submit" class="btn btn-primary form-control"><i class="fas fa-search"></i> <?php echo __("Buscar"); ?></button>
			</div>
		</form>
	</div>
</div>

<?php if($sale->EOF){ ?>
	<div class="row">
		<div class="col-12" align="left"><?php
		if($msg==1)echo __("No hay Departamentos");
		if($msg==2)echo __("Para ver resultados por favor filtre primero");
		?></div>
	</div>
<?php }else{ ?>
	<table id="tb_sale_departamentos" class="table table-bordered table-striped">
		<thead>
			<tr>
<th><?php echo __("Departamento"); ?></th>
		<th><?php echo __("Estado"); ?></th>
						<th class="acciones"><?php echo __("Acciones"); ?></th>
			</tr>
		</thead>
		<tbody><?php
		$j=1;$i=0;
			while(!$sale->EOF){ ?>
			<tr id="trtr<?php echo $sale->fields["id"]; ?>" itemscope itemtype="">
				<td align="left" valign="top"><?php echo $sale->fields["departamento"]; ?></td>
						<td align="left" valign="top"><?php if($sale->fields["estado"]){echo __("Activo");}else{echo __("Inactivo");} ?></td>
		<td align="center" valign="top">

<a href="<?php echo PATO; ?>departamentos/ver/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Ver"); ?>" class="btn btn-default"><i class="fas fa-eye"></i></a>

<a href="<?php echo PATO; ?>departamentos/editar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Editar"); ?>" class="btn btn-default"><i class="fas fa-edit"></i></a>

<?php if($sale->fields["estado"]==1){ ?>
<a href="<?php echo PATO; ?>departamentos/desactivar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Desactivar"); ?>" class="btn btn-default"><i class="fas fa-thumbs-down"></i></a><?php
}else{
?><a href="<?php echo PATO; ?>departamentos/activar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Activar"); ?>" class="btn btn-default"><i class="fas fa-thumbs-up"></i></a><?php
} ?>

<a href="JavaScript:;" onClick="eliminardepartamentos(<?php echo $sale->fields["id"]; ?>)" data-toggle="tooltip" title="<?php echo __("Eliminar"); ?>" class="btn btn-default"><i class="fas fa-trash"></i></a>

				</td>
			</tr><?php if($j==1){$j=2;}else{$j=1;}$sale->MoveNext();$i++;}$sale->Move(0); ?>
		</tbody>
		<tfoot>
			<tr>
<th><?php echo __("Departamento"); ?></th>
		<th><?php echo __("Estado"); ?></th>
		
				<th class="acciones"><?php echo __("Acciones"); ?></th>
			</tr>
		</tfoot>
	</table>
<?php } ?>

</div>
<script>
$(function(){});
function eliminardepartamentos(a){confirma1('<?php echo iinterro().__("Esta seguro de eliminar Departamento?"); ?>','<?php echo __("Si"); ?>','eliminandodepartamentos',a)}
function eliminandodepartamentos(a){window.location.href = "<?php echo PATO; ?>departamentos/eliminar/"+a+"/";}
</script>

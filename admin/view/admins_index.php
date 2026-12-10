<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6"><h1><?php echo __("Administradores"); ?> <span class="badge badge-primary"><?php if(isset($sale->_numOfRows)){echo $sale->_numOfRows;}else{echo "0";} ?></span></h1></div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?php echo PATO; ?>">Home</a></li>
					<li class="breadcrumb-item active">Administradores</li>
				</ol>
			</div>
		</div>
	</div>
</section>

<div class="container-fluid">

<div class="row">
	<div class="col-12"><a class="btn btn-primary" href="<?php echo PATO; ?>admins/agregar/"><i class="fas fa-plus"></i> Agregar nuevo</a></div>
	<div class="col-12">
		<form action="<?php echo PATO; ?>admins/filtrar/" method="post" name="admins-filtrar" id="admins-filtrar" class="form-inline navbar-text">
			<div class="form-group">
				<label for="nombre">Busqueda :</label>
				<input id="nombre" name="nombre" placeholder="<?php echo __("Nombre"); ?>" type="text" value="<?php if(isset($_POST["nombre"]) && $_POST["nombre"]!=""){echo $_POST["nombre"];} ?>" class="form-control" />
				<input id="email" name="email" placeholder="<?php echo __("Email"); ?>" type="text" value="<?php if(isset($_POST["email"]) && $_POST["email"]!=""){echo $_POST["email"];} ?>" class="form-control" />
				<input id="usuario" name="usuario" placeholder="<?php echo __("Usuario"); ?>" type="text" value="<?php if(isset($_POST["usuario"]) && $_POST["usuario"]!=""){echo $_POST["usuario"];} ?>" class="form-control" />
				<select name="estado" id="estado" class="form-control">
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
		if($msg==1)echo __("No hay Admins");
		if($msg==2)echo __("Para ver resultados por favor filtre primero");
		?></div>
	</div>
<?php }else{ ?>
	<table id="tb_sale_admins" class="table table-bordered table-striped">
		<thead>
			<tr>
				<th><?php echo __("Nombre"); ?></th>
				<th><?php echo __("Email"); ?></th>
				<th><?php echo __("Usuario"); ?></th>
				<th><?php echo __("Estado"); ?></th>
				<th><?php echo __("Acciones"); ?></th>
			</tr>
		</thead>
		<tbody><?php
		$j=1;$i=0;
			while(!$sale->EOF){ ?>
			<tr id="trtr<?php echo $sale->fields["id"]; ?>">
				<td><?php echo $sale->fields["nombre"]; ?></td>
				<td><?php echo $sale->fields["email"]; ?></td>
				<td><?php echo $sale->fields["usuario"]; ?></td>
				<td><?php if($sale->fields["estado"]){echo __("Activo");}else{echo __("Inactivo");} ?></td>
				<td>
							<a href="<?php echo PATO; ?>admins/editar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Editar"); ?>" class="btn btn-default"><i class="fas fa-edit"></i></a>
					<?php if($sale->fields["estado"]==1){ ?>
					<a href="<?php echo PATO; ?>admins/desactivar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Desactivar"); ?>" class="btn btn-default"><i class="fas fa-thumbs-o-down"></i></a><?php
					}else{
					?><a href="<?php echo PATO; ?>admins/activar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Activar"); ?>" class="btn btn-default"><i class="fas fa-thumbs-o-up"></i></a><?php
					} ?>
					<a href="JavaScript:;" onClick="eliminaradmins(<?php echo $sale->fields["id"]; ?>)" data-toggle="tooltip" title="<?php echo __("Eliminar"); ?>" class="btn btn-default"><i class="fas fa-trash"></i></a>
				</td>
			</tr><?php if($j==1){$j=2;}else{$j=1;}$sale->MoveNext();$i++;}$sale->Move(0); ?>
		</tbody>
		<tfoot>
			<tr>
				<th><?php echo __("Nombre"); ?></th>
				<th><?php echo __("Email"); ?></th>
				<th><?php echo __("Usuario"); ?></th>
				<th><?php echo __("Estado"); ?></th>
				<th><?php echo __("Acciones"); ?></th>
			</tr>
		</tfoot>
	</table>
<?php } ?>

</div>
<script>
$(function(){});
function eliminaradmins(a){confirma1('<?php echo iinterro().__("Esta seguro de eliminar Administrador?"); ?>','<?php echo __("Si"); ?>','eliminandoadmins',a)}
function eliminandoadmins(a){window.location.href = "<?php echo PATO; ?>admins/eliminar/"+a+"/";}
</script>

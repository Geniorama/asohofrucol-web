
<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6"><h1><?php echo __("Usuarios"); ?> <span class="badge badge-primary"><?php if(isset($sale->_numOfRows)){echo $sale->_numOfRows;}else{echo "0";} ?></span></h1></div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?php echo PATO; ?>">Home</a></li>
					<li class="breadcrumb-item active">Usuarios</li>
				</ol>
			</div>
		</div>
	</div>
</section>

<div class="container-fluid">

<div class="row">
	<div class="col-12"><a class="btn btn-primary" href="<?php echo PATO; ?>usuarios/agregar/"><i class="fas fa-plus"></i> Agregar nuevo</a></div>
	<div class="col-12">
		<form action="<?php echo PATO; ?>usuarios/filtrar/" method="post" name="usuarios-filtrar" id="usuarios-filtrar" class="form-inline navbar-text">
			<div class="form-group">
				<label for="nombre">Busqueda :</label>
<input id="email" name="email" placeholder="<?php echo __("Email"); ?>" type="text" value="<?php if(isset($_POST["email"]) && $_POST["email"]!=""){echo $_POST["email"];} ?>" class="form-control" /><input id="nombre" name="nombre" placeholder="<?php echo __("Nombre"); ?>" type="text" value="<?php if(isset($_POST["nombre"]) && $_POST["nombre"]!=""){echo $_POST["nombre"];} ?>" class="form-control" /><input id="ciudad_id" name="ciudad_id" placeholder="<?php echo __("Ciudad"); ?>" type="text" value="<?php if(isset($_POST["ciudad_id"]) && $_POST["ciudad_id"]!=""){echo $_POST["ciudad_id"];} ?>" class="form-control" onKeyPress="return notxt(event)" /><select name="estado" id="estado" class="custom-select">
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
		if($msg==1)echo __("No hay Usuarios");
		if($msg==2)echo __("Para ver resultados por favor filtre primero");
		?></div>
	</div>
<?php }else{ ?>
	<table id="tb_sale_usuarios" class="table table-bordered table-striped">
		<thead>
			<tr>
<th><?php echo __("Email"); ?></th>
		<th><?php echo __("Nombre"); ?></th>
		<th><?php echo __("Apellidos"); ?></th>
		<th><?php echo __("Ciudad"); ?></th>
		<th><?php echo __("Estado"); ?></th>
						<th class="acciones"><?php echo __("Acciones"); ?></th>
			</tr>
		</thead>
		<tbody><?php
		$j=1;$i=0;
			while(!$sale->EOF){ ?>
			<tr id="trtr<?php echo $sale->fields["id"]; ?>" itemscope itemtype="">
				<td align="left" valign="top"><?php echo $sale->fields["email"]; ?></td>
						<td align="left" valign="top"><?php echo $sale->fields["nombre"]; ?></td>
						<td align="left" valign="top"><?php echo $sale->fields["apellidos"]; ?></td>
						<td align="left" valign="top"><?php echo $sale->fields["ciudad_id"]; ?></td>
						<td align="left" valign="top"><?php if($sale->fields["estado"]){echo __("Activo");}else{echo __("Inactivo");} ?></td>
		<td align="center" valign="top">

<a href="<?php echo PATO; ?>usuarios/ver/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Ver"); ?>" class="btn btn-default"><i class="fas fa-eye"></i></a>

<a href="<?php echo PATO; ?>usuarios/editar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Editar"); ?>" class="btn btn-default"><i class="fas fa-edit"></i></a>

<?php if($sale->fields["estado"]==1){ ?>
<a href="<?php echo PATO; ?>usuarios/desactivar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Desactivar"); ?>" class="btn btn-default"><i class="fas fa-thumbs-down"></i></a><?php
}else{
?><a href="<?php echo PATO; ?>usuarios/activar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Activar"); ?>" class="btn btn-default"><i class="fas fa-thumbs-up"></i></a><?php
} ?>

<a href="JavaScript:;" onClick="eliminarusuarios(<?php echo $sale->fields["id"]; ?>)" data-toggle="tooltip" title="<?php echo __("Eliminar"); ?>" class="btn btn-default"><i class="fas fa-trash"></i></a>

        </td>
	</tr><?php if($j==1){$j=2;}else{$j=1;}$sale->MoveNext();$i++;}$sale->Move(0); ?>
</tbody></table></div>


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
</div>

<script>
$(function(){
	$("#rpp").val(<?php echo RPP; ?>);
	$("#tb_sale_usuarios").tablesorter({headers: {5: {sorter: false}}, widgets: ["zebra"]});
	$("#tb_sale_usuarios").tablesorterPager({container:$(".pager2"),ajaxUrl:null,output:"{startRow} <?php echo __("a"); ?> {endRow} <?php echo __("de un total de"); ?> {totalRows}",updateArrows:true,page:0,size:<?php echo RPP; ?>,fixedHeight:false,removeRows:true,cssNext:".next",cssPrev:".prev",cssFirst:".first",cssLast:".last",cssPageDisplay:".pagedisplay",cssPageSize:".pagesize",cssDisabled:"disabled"});
});
function eliminarusuarios(a){
	confirma1('<?php echo iinterro().__("Esta seguro de eliminar Usuario?"); ?>','<?php echo __("Si"); ?>','eliminandousuarios',a)}
function eliminandousuarios(a){window.location.href = "<?php echo PATO; ?>usuarios/eliminar/"+a+"/";}
</script><?php } ?>

<form class="form-inline">

<div class="form-group"><button type="button" class="btn btn-primary form-control" onClick="location.href='<?php echo PATO; ?>usuarios/agregar/';"><i class="fas fa-plus"></i>&nbsp;&nbsp;<?php echo __("Nuevo"); ?></button></div>

<div class="form-group"><button type="button" class="btn btn-primary form-control" onClick="location.href='<?php echo PATO; ?>';"><i class="fas fa-home"></i>&nbsp;&nbsp;<?php echo __("Inicio"); ?></button></div>

</form>
</div>


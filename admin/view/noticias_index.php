<div class="container-fluid pt-3">

<h4><?php echo __("Noticias"); ?> <span class="badge badge-primary"><?php if(isset($sale->_numOfRows)){echo $sale->_numOfRows;}else{echo "0";} ?></span></h4>

<nav class="navbar navbar-default" role="navigation">
<div class="navbar-header">

<form action="<?php echo PATO; ?>noticias/filtrar/" method="post" name="noticias-filtrar" id="noticias-filtrar" class="form-inline navbar-text">
<div class="form-group">

<select name="admin_id" id="admin_id" class="custom-select">
	<option value="0"<?php if(isset($_POST["admin_id"]) && !$_POST["admin_id"]){ ?> selected="selected"<?php } ?>><?php echo __("Admin"); ?></option><optgroup label="Activos"><?php
if(!$admins->EOF){
	while(!$admins->EOF){if($admins->fields["estado"]){ ?>
   	<option value="<?php echo $admins->fields["id"]; ?>"<?php if(isset($_POST["admin_id"]) && $admins->fields["id"]==$_POST["admin_id"]){ ?> selected="selected"<?php } ?>><?php echo $admins->fields["nombre"]; ?></option><?php
		}$admins->MoveNext();
	}
	$admins->Move(0);
} ?>
</optgroup><optgroup label="Inactivos"><?php
if(!$admins->EOF){
	while(!$admins->EOF){if(!$admins->fields["estado"]){ ?>
   	<option value="<?php echo $admins->fields["id"]; ?>"<?php if(isset($_POST["admin_id"]) && $admins->fields["id"]==$_POST["admin_id"]){ ?> selected="selected"<?php } ?>><?php echo $admins->fields["nombre"]; ?></option><?php
		}$admins->MoveNext();
	}
	$admins->Move(0);
} ?>
</optgroup></select><select name="estado" id="estado" class="custom-select">
	<option value="-1"<?php if(!isset($_POST["estado"]) || $_POST["estado"]==-1){ ?> selected="selected"<?php } ?>><?php echo __("Seleccione Estado"); ?></option>
	<option value="1"<?php if(isset($_POST["estado"]) && $_POST["estado"]==1){ ?> selected="selected"<?php } ?>><?php echo __("Activo"); ?></option>
	<option value="0"<?php if(isset($_POST["estado"]) && $_POST["estado"]==0){ ?> selected="selected"<?php } ?>><?php echo __("Inactivo"); ?></option>
</select>
<button type="submit" class="btn btn-primary form-control"><i class="fas fa-search"></i> <?php echo __("Buscar"); ?></button>
</div>

</form>

</div>
</nav>

<?php if($sale->EOF){ ?><div class="row"><div class="col-12" align="left"><?php
if($msg==1)echo __("No hay Noticias");
if($msg==2)echo __("Para ver resultados por favor filtre primero");
?></div></div><?php }else{ ?>
<div class="table-responsive"><table border="0" id="tb_sale_noticias" class="table table-bordered table-striped table-hover table-condensed">
<thead>
	<tr class="hidden">
		<th align="left" valign="top"><?php echo __("Titulo"); ?></th>
		<th align="left" valign="top"><?php echo __("Subtitulo"); ?></th>
		<th align="left" valign="top"><?php echo __("Etiqueta"); ?></th>

		<th align="left" valign="top"><?php echo __("Fecha"); ?></th>
		<th align="left" valign="top"><?php echo __("Estado"); ?></th>
		<th class="acciones" align="center" width="130"><?php echo __("Acciones"); ?></th>
	</tr>
</thead>
<tbody><?php
$j=1;$i=0;
	while(!$sale->EOF){ ?>
	<tr id="trtr<?php echo $sale->fields["id"]; ?>" itemscope itemtype="">
		<td align="left" valign="top"><?php echo $sale->fields["titulo"]; ?></td>
		<td align="left" valign="top"><?php echo $sale->fields["subtitulo"]; ?></td>
		<td align="left" valign="top"><?php echo $sale->fields["etiqueta"]; ?></td>

		<td align="left" valign="top"><?php echo $sale->fields["fecha"]; ?></td>
		<td align="left" valign="top"><?php if($sale->fields["estado"]){echo __("Activo");}else{echo __("Inactivo");} ?></td>
		<td align="center" valign="top">


<a href="<?php echo PATO; ?>noticias/editar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Editar"); ?>" class="btn btn-default"><i class="fas fa-edit"></i></a>

<?php if($sale->fields["estado"]==1){ ?>
<a href="<?php echo PATO; ?>noticias/desactivar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Desactivar"); ?>" class="btn btn-default"><i class="fas fa-thumbs-o-down"></i></a><?php
}else{
?><a href="<?php echo PATO; ?>noticias/activar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Activar"); ?>" class="btn btn-default"><i class="fas fa-thumbs-o-up"></i></a><?php
} ?>

<a href="JavaScript:;" onClick="eliminarnoticias(<?php echo $sale->fields["id"]; ?>)" data-toggle="tooltip" title="<?php echo __("Eliminar"); ?>" class="btn btn-default"><i class="fas fa-trash"></i></a>

        </td>
	</tr><?php if($j==1){$j=2;}else{$j=1;}$sale->MoveNext();$i++;}$sale->Move(0); ?>
</tbody></table></div>


<script type="application/javascript">
$(function(){
	$("#rpp").val(<?php echo RPP; ?>);
	$("#tb_sale_noticias").tablesorter({headers: {6: {sorter: false}}, widgets: ["zebra"]});
	$("#tb_sale_noticias").tablesorterPager({container:$(".pager2"),ajaxUrl:null,output:"{startRow} <?php echo __("a"); ?> {endRow} <?php echo __("de un total de"); ?> {totalRows}",updateArrows:true,page:0,size:<?php echo RPP; ?>,fixedHeight:false,removeRows:true,cssNext:".next",cssPrev:".prev",cssFirst:".first",cssLast:".last",cssPageDisplay:".pagedisplay",cssPageSize:".pagesize",cssDisabled:"disabled"});
});
function eliminarnoticias(a){
	confirma1('<?php echo iinterro().__("Esta seguro de eliminar Noticia?"); ?>','<?php echo __("Si"); ?>','eliminandonoticias',a)}
function eliminandonoticias(a){window.location.href = "<?php echo PATO; ?>noticias/eliminar/"+a+"/";}
</script><?php } ?>

<form class="form-inline">

<div class="form-group"><button type="button" class="btn btn-primary form-control" onClick="location.href='<?php echo PATO; ?>noticias/agregar/';"><i class="fas fa-plus"></i>&nbsp;&nbsp;<?php echo __("Nuevo"); ?></button></div>

<div class="form-group"><button type="button" class="btn btn-primary form-control" onClick="location.href='<?php echo PATO; ?>';"><i class="fas fa-home"></i>&nbsp;&nbsp;<?php echo __("Inicio"); ?></button></div>

</form>
</div>


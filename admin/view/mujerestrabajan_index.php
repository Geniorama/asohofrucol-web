
<div class="container-fluid">

<h4 class="pt-4"><?php echo __("Mujeres que trabajan en Asohofrucol"); ?> <span class="badge badge-primary"><?php if(isset($sale->_numOfRows)){echo $sale->_numOfRows;}else{echo "0";} ?></span></h4>

<?php if($sale->EOF){ ?><div class="row"><div class="col-12" align="left"><?php
if($msg==1)echo __("No hay Miembros");
if($msg==2)echo __("Para ver resultados por favor filtre primero");
?></div></div><?php }else{ ?>
<div class="table-responsive">
	<table border="0" id="tb_sale_bannershome" class="table table-bordered table-striped table-hover table-condensed">
		<thead>
			<tr class="hidden">
				<th align="left" valign="top"><?php echo __("Item"); ?></th>
				<th align="left" valign="top"><?php echo __("Valor"); ?></th>
				<th class="acciones" align="center" width="130"><?php echo __("Acciones"); ?></th>
			</tr>
		</thead>
		<tbody><?php
		$j=1;$i=0;
			while(!$sale->EOF){ ?>
			<tr id="trtr<?php echo $sale->fields["id"]; ?>" itemscope itemtype="">
				<td align="left" valign="top"><?php echo $sale->fields["nombre"]; ?></td>
				<td align="left" valign="top"><?php echo $sale->fields["valor"]; ?></td>
				<td align="center" valign="top">
					<a href="<?php echo PATO; ?>mujerestrabajan/editar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Editar"); ?>" class="btn btn-default"><i class="fas fa-edit"></i></a>
				</td>
			</tr><?php if($j==1){$j=2;}else{$j=1;}$sale->MoveNext();$i++;}$sale->Move(0); ?>
		</tbody>
	</table>
</div>

<script type="application/javascript">
$(function(){
	$("#rpp").val(<?php echo RPP; ?>);
	$("#tb_sale_bannershome").tablesorter({headers: {1: {sorter: false}}, widgets: ["zebra"]});
	$("#tb_sale_bannershome").tablesorterPager({container:$(".pager2"),ajaxUrl:null,output:"{startRow} <?php echo __("a"); ?> {endRow} <?php echo __("de un total de"); ?> {totalRows}",updateArrows:true,page:0,size:<?php echo RPP; ?>,fixedHeight:false,removeRows:true,cssNext:".next",cssPrev:".prev",cssFirst:".first",cssLast:".last",cssPageDisplay:".pagedisplay",cssPageSize:".pagesize",cssDisabled:"disabled"});
});
</script><?php } ?>

<form class="form-inline">

	<div class="form-group"><button type="button" class="btn btn-primary form-control" onClick="location.href='<?php echo PATO; ?>';"><i class="fas fa-home"></i>&nbsp;&nbsp;<?php echo __("Inicio"); ?></button></div>

</form>
</div>


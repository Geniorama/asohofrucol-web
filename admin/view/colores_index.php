<div>
<h4><?php echo __("Colores del sitio"); ?></h4>
<p class="text-muted"><?php echo __("Cambie aquí los colores de los componentes. El cambio se ve de inmediato en el sitio."); ?></p>

<?php if($sale->EOF){ ?><div class="row"><div class="col-12" align="left"><?php echo __("No hay colores configurados. Ejecute el script sql/2026-12-colores-cms.sql."); ?></div></div><?php }else{ ?>
<div class="table-responsive"><table border="0" id="tb_sale_colores" class="table table-bordered table-striped table-hover table-condensed">
<thead>
	<tr>
		<th align="left" valign="top"><?php echo __("Componente"); ?></th>
		<th align="left" valign="top" width="180"><?php echo __("Color"); ?></th>
		<th class="acciones" align="center" width="90"><?php echo __("Acciones"); ?></th>
	</tr>
</thead>
<tbody><?php while(!$sale->EOF){ ?>
	<tr id="trtr<?php echo $sale->fields["id"]; ?>">
		<td align="left" valign="top"><?php echo htmlspecialchars($sale->fields["nombre"]); ?></td>
		<td align="left" valign="top">
			<span style="display:inline-block;width:22px;height:22px;border-radius:4px;vertical-align:middle;border:1px solid #ccc;background:<?php echo htmlspecialchars($sale->fields["valor"]); ?>"></span>
			<code class="ml-2"><?php echo htmlspecialchars($sale->fields["valor"]); ?></code>
		</td>
		<td align="center" valign="top">
			<a href="<?php echo PATO; ?>colores/editar/<?php echo $sale->fields["id"]; ?>/" data-toggle="tooltip" title="<?php echo __("Editar"); ?>" class="btn btn-default"><i class="fas fa-edit"></i></a>
		</td>
	</tr><?php $sale->MoveNext();} ?>
</tbody></table></div>
<?php } ?>
</div>

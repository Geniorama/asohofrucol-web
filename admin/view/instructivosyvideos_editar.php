<h4><?php echo __("Editar Instructivo y Video"); ?></h4>

<form id="contenidos-editando" name="contenidos-editando" class="form-horizontal" method="post" action="<?php echo PATO; ?>instructivosyvideos/editando/<?php echo $this->valor[0]; ?>/" enctype="multipart/form-data">

	<div class="row">
		<div class="col-12">&nbsp;</div>
	</div>

	<div class="row">
		<div class="col-12">


			<div class="form-group row">
				<label for="titulo" class="col-3"><?php echo __("Nombre"); ?></label>
				<div class="col-7"><input id="nombre" name="nombre" type="text" value="<?php echo $sale->fields["nombre"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Nombre"); ?>" /></div>
			</div>

				<div class="form-group row">
					<label for="clave" class="col-3"><?php echo __("Categoria"); ?></label>
					<div class="col-9">
						<select name="categoria" id="categoria" class="form-control">
			<option value="1" <?php if ($sale->fields["categoria"] == 1) {
																							echo "selected";
																						} ?>>Instructivo para consignación Cuota de Fomento Hortifrutícola</option>
																						
			<option value="2" <?php if ($sale->fields["categoria"] == 2) {
																							echo "selected";
																						} ?>>Instructivo para reporte de información Cuota de Fomento Hortifrutícola</option>																			
						</select>
					</div>
				</div>

						<div class="form-group row">
					<label for="clave" class="col-3"><?php echo __("Tipo"); ?></label>
					<div class="col-9">
						<select name="tipo" id="tipo" class="form-control" onchange="verin()">
			<option value="1" <?php if ($sale->fields["tipo"] == 1) {
																							echo "selected";
																						} ?>>Video</option>
																						
			<option value="2" <?php if ($sale->fields["tipo"] == 2) {
																							echo "selected";
																						} ?>>Vinculo</option>																			
						</select>
					</div>
				</div>


		    <div class="form-group row" id="link1">
				<label for="titulo" class="col-3"><?php echo __("Link"); ?></label>
				<div class="col-7"><input id="link" name="link" type="text" value="<?php echo $sale->fields["link"]; ?>" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Link"); ?>" /></div>
			</div>
			
          	<div class="form-group row" id="video1">
				<label for="texto1" class="col-2"><?php echo __("Video"); ?></label>
				<div class="col-7"><textarea id="video" name="video" class="form-control" data-placement="right" data-original-title="<?php echo __("Dato requerido"); ?>" data-content="<?php echo __("Por favor escriba el Texto1"); ?>"><?php echo $sale->fields["video"]; ?></textarea></div>
			</div>

			<div class="form-group row">
				<div class="col-3"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO.MODULO; ?>"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
				<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2" data-loading-text="Verificando..."><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
			</div>

		</div>
	</div>

</form>

<script type="application/javascript">
function verin(){
	
	if($("#tipo").val()==1){
		
		$("#video1").show();
		$("#link").hide();
	}
	
		if($("#tipo").val()==2){
		$("#video1").hide();
		$("#link").show();
	}
}
</script>
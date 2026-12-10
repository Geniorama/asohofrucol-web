<div class="container-fluid pt-3">

<h4><?php echo __("Nuevo Mujeres Rurales"); ?></h4>

<form id="mrurales-agregando" name="mrurales-agregando" class="form-horizontal" method="post" action="<?php echo PATO; ?>mrurales/agregando/" enctype="multipart/form-data">

	<div class="row">
		<div class="col-12">&nbsp;</div>
	</div>

	<div class="row">
		<div class="col-12">


			<div class="form-group row">
				<label for="titulo" class="col-2"><?php echo __("Titulo"); ?></label>
				<div class="col-7">
					<input id="titulo" name="titulo" type="text" class="form-control" required />
				</div>
			</div>

			<div class="form-group row">
				<label for="img" class="col-3"><?php echo __("Imagen"); ?></label>
				<div class="col-6"><input type="file" id="img" name="img" accept="image/*" /></div>
			</div>

			<div class="form-group row">
				<div class="col-2"><a class="btn btn-secondary btn-block mt-2" href="<?php echo PATO.MODULO; ?>"><i class="fas fa-chevron-left"></i>&nbsp;&nbsp;<?php echo __("Volver"); ?></a></div>
				<div class="col-5"><button type="submit" class="btn btn-primary btn-block mt-2" data-loading-text="Verificando..."><i class="fas fa-save"></i>&nbsp;&nbsp;<?php echo __("Guardar"); ?></button></div>
			</div>

		</div>
	</div>

</form>

</div>